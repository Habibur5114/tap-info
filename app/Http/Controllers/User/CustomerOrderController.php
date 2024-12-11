<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        $data['orders'] = Order::where('user_id', auth()->user()->id)->where('type',1)->latest()->get();
        $data['title']          = __('main.orders');
        $data['og_title']       = 'Orders | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image']       = $settings->site_logo;
        $data['meta_keywords']  = $settings->seo_keywords;

        return view('user.order.index', $data);
    }

    public function viewDetails($id)
    {
        $settings = Setting::first();
        $data['orders']            = Order::find($id);
        $data['orders']->load('orderDetails');
        $data['shipping_fee'] = $settings->default_shipping_cost;
        $data['title']          = __('main.order_details');
        $data['og_title']       = 'Order Details | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image']       = $settings->site_logo;
        $data['meta_keywords']  = $settings->seo_keywords;

        return view('user.order.view', $data);
    }
    public function invoice($id)
    {
        $settings = Setting::first();
        $data['orders']            = Order::find($id);
        $data['orders']->load('orderDetails');
        $data['shipping_fee'] = $settings->default_shipping_cost;
        $data['title']          = __('main.invoice');
        $data['og_title']       = 'Invoice | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image']       = $settings->site_logo;
        $data['site_name']       = $settings->site_name;
        $data['address']       = $settings->address;
        $data['email']       = $settings->email;
        $data['phone']       = $settings->phone_no;
        $data['invoice_footer_text']       = $settings->invoice_footer_text;
        $data['meta_keywords']  = $settings->seo_keywords;

        return view('user.order.invoice', $data);
    }
}
