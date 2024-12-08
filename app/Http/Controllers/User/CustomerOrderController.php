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
        $orders = 
        $settings = Setting::first();
        $data['orders']            = Order::where('user_id', auth()->user()->id)->get();
        $data['title']          = __('main.orders');
        $data['og_title']       = 'Orders | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image']       = $settings->site_logo;
        $data['meta_keywords']  = $settings->seo_keywords;

        return view('user.order.index', $data);
    }
}
