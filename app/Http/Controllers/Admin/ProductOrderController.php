<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatus;
use App\Models\Order;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use DB;
use Illuminate\Support\Facades\Mail;


class ProductOrderController extends Controller
{
    public function index()
    {
        $data['orders'] = Order::where('type',1)->latest()
        ->get();
      $data['title'] = 'All ' . __('main.orders');


        return view('admin.order.index', $data);
    }

    public function viewDetails($id)
    {
        $settings = Setting::first();
        $data['shipping_fee'] = $settings->default_shipping_cost;
        $data['orders']            = Order::find($id);
        $data['orders']->load('orderDetails','user');
        $data['title']          = __('main.order_details');

        return view('admin.order.view', $data);
    }

    public function  invoice($id)
    {
        $settings = Setting::first();
        $data['shipping_fee'] = $settings->default_shipping_cost;
        $data['orders']            = Order::find($id);
        $data['orders']->load('orderDetails','user');
        $data['title']          = __('main.invoice');
        $data['og_image']       = $settings->site_logo;
        $data['site_name']       = $settings->site_name;
        $data['address']       = $settings->address;
        $data['email']       = $settings->email;
        $data['phone']       = $settings->phone_no;
        $data['invoice_footer_text']       = $settings->invoice_footer_text;

        return view('admin.order.invoice', $data);
    }

    public function  update(Request $request, $id)
    {

            $order = Order::find($id);
            $order->status = $request->status;
            if($request->payment_status){
            $order->payment_status = $request->payment_status;
            }
            $order->save();

            $user = User::find($order->user_id);

            if($request->status == 5){
                $status = 'Confirmed';
            }elseif($request->status == 10){
                $status = 'Shipped';
            }elseif($request->status == 20){
                $status = 'Delivered';
            }

            $mailData = [
                'status' => $status,
                'order_id' => $order->order_number,
                
            ];
            
            Mail::to($user->email)->send(new OrderStatus($mailData));

        
        Toastr::success(__('main.status_update_sucsess'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->back();
    }
}
