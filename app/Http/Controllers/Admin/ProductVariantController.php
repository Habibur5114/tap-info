<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductColors;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    public function index($id)
    {
        $data['title'] = __('main.product_variant');
        $data['productColors'] = ProductColors::where('product_id', $id)->orderBy('order_id')->get();
        return view('admin.product_variant.index', $data);
    }
}
