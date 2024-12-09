<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;

class ProductOrderController extends Controller
{
    public function index()
    {
        $data['orders'] = Order::where('type',1)->latest()
        ->get();
        $data['title'] = __('main.orders');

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

        return view('admin.order.invoice', $data);
    }
}
