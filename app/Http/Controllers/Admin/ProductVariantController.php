<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    public function index($id)
    {
        $data['title'] = __('main.product_variant');
        $data['product_id'] = Products::find($id);
        
        return view('admin.product_variant.index', $data);
    }
}
