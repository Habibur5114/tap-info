<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\Products;
use Illuminate\Support\Facades\File;
use Brian2694\Toastr\Facades\Toastr;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{

    public $user;
    protected $products;
    public function __construct(Products $products)
    {
        $this->products     = $products;
        $this->middleware(function ($request, $next) {
            $this->user = Auth::guard('admin')->user();
            return $next($request);
        });
    }

    public function index()
    {

        $data['title'] = __('main.products');
        $data['products'] = Products::with('category')->orderBy('order_id','asc')->get();
        return view('admin.product.index', $data);
    }

    public function create()
    {
        $data['title'] = __('main.create_product');
        $data['categories'] = ProductCategory::orderBy('order_number', 'asc')->get();
        return view('admin.product.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:1024',
            // 'code' => 'required',
            'product_cat_id' => 'required',
            'price' => 'required|numeric|min:0',
            'order_id' => 'nullable',
            'status' => 'required',
            'description' => 'nullable|string',
        ]);

        try {
            $slug = Str::slug($request->name);
            $existingSlug = Products::where('slug', $slug)->exists();
            if ($existingSlug) {
                $slug = $slug . '-' . time();
            }
            $cat = ProductCategory::find($request->product_cat_id);

            $product                  = new Products();
            $product->name            = $request->name;
            $product->slug            = $slug;
            $maxCode = Products::max('code') ?? '1000';
            $product->code            = $maxCode + 1;
            $product->price           = $request->price;
            $product->product_cat_id  = $request->product_cat_id;
            $product->product_cat_slug  = $cat->slug;
            $product->order_id        = $request->order_id  ?? Products::max('order_id') + 1;
            $product->status          = $request->status;
            $product->description     = $request->description;
            $product->save();

        } catch (\Throwable $th) {
            // dd($th);
            //throw $th;
            Toastr::error(('main.product_create_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return back();
        }
        Toastr::success(__('main.product_created_successfully'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.product.index');
    }

    public function edit($id)
    {
        $data['title'] = __('main.product_edit');
        $data['product'] = Products::find($id);
        $data['categories'] = ProductCategory::orderBy('order_number', 'asc')->get();
        return view('admin.product.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:1024',
            'price' => 'required',
            'order_id' => 'nullable',
            'status' => 'required',
            'description' => 'nullable',
        ]);
        $product = Products::findOrFail($id);

        try {

            // if ($product->name !== $request->name) {
            //     $slug = Str::slug($request->name);  
      
            //     $existingSlug = Products::where('slug', $slug)->where('id', '!=', $id)->exists();
            //     if ($existingSlug) {
            //         $slug = $slug . '-' . time(); 
            //     }    
            //     $product->slug = $slug;
            // }

            $cat = ProductCategory::find($request->product_cat_id);

            $product->name            = $request->name;
            $product->product_cat_id  = $request->product_cat_id;
            $product->product_cat_slug  = $cat->slug;
            $product->price           = $request->price;
            $product->order_id        = $request->order_id;
            $product->status          = $request->status;
            $product->description     = $request->description;
            $product->save();

        } catch (\Throwable $th) {
            //throw $th;
            Toastr::error(('main.product_update_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return back();
        }
        Toastr::success(__('main.product_updated_successfully'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.product.index');
    }

    public function delete($id)
    {
        

        try {
            $product = Products::find($id);
            if ($product->colors()->count() > 0) {
                // DB::rollback();
                Toastr::error(__('main.product_has_colors'), 'Error', ["positionClass" => "toast-top-right"]);
                return redirect()->route('admin.product.index');
            }
            $product->delete();

        } catch (\Exception $e) {
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->route('admin.product.index');
        }
        Toastr::success(__('main.product_delete_success'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.product.index');
    }
}
