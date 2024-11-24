<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Products;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $data['title'] = __('main.products');
        $data['products'] = Products::get();
        return view('admin.product.index', $data);
    }

    public function create()
    {
        $data['title'] = __('main.create_product');
        return view('admin.product.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required',
            'price' => 'required|numeric|min:0',
            'order_id' => 'nullable',
            'status' => 'required',
            'description' => 'nullable|string',
        ]);

        try {
            $product              = new Products();
            $product->name        = $request->name;
            $product->code        = $request->code;
            $product->price       = $request->price;
            $product->order_id    = $request->order_id  ?? Products::max('order_id') + 1;
            $product->status      = $request->status;
            $product->description = $request->description;
            $product->save();

        } catch (\Throwable $th) {
            dd($th);
            //throw $th;
            Toastr::error(('main.product_create_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return back();
        }
        Toastr::success(__('main.product_created_successfully'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.product.index');
    }

    public function edit($id)
    {
        $data['title'] = __('main.product_edit');
        $data['product'] = Products::find($id);
        return view('admin.product.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required|string|max:50|unique:products,code,' . $id,
            'price' => 'required',
            'order_id' => 'nullable',
            'status' => 'required',
            'description' => 'nullable',
        ]);
        $product = Products::findOrFail($id);

        try {

            $product->name        = $request->name;
            $product->code        = $request->code;
            $product->price       = $request->price;
            $product->order_id    = $request->order_id;
            $product->status      = $request->status;
            $product->description = $request->description;
            $product->save();

        } catch (\Throwable $th) {
            //throw $th;
            Toastr::error(('main.product_update_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return back();
        }
        Toastr::success(__('main.product_updated_successfully'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.product.index');
    }
}
