<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ProductOrderController extends Controller
{
    public function index()
    {
        $data['orders'] = Order::where('type',1)->get();
        $data['title'] = __('main.orders');

        return view('admin.order.index', $data);
    }

    public function viewDetails($id)
    {
        $data['orders']            = Order::find($id);
        $data['orders']->load('orderDetails','user');
        $data['title']          = __('main.order_details');

        return view('admin.order.view', $data);
    }
}
