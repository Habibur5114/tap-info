<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductColors;
use App\Models\Products;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    public function index($p_id )
    {
        $data['title'] = __('main.product_variant');
        $data['productColors'] = ProductColors::where('product_id', $p_id)->orderBy('order_id','asc')->get();
        $data['product_id'] = $p_id;
        $data['product'] = Products::findOrFail($p_id);
        return view('admin.product_variant.index', $data);
    }

    public function create($product_id)
    {
        $data['product'] = Products::find($product_id);
        $data['title'] = __('main.add_product_variant');
        return view('admin.product_variant.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'extra_price' => 'required',
            'stock_qty' => 'required',
            'color_code' => 'required',
            'image' => 'required',
        ]);

        try {

            if ($request->hasFile('image')) {

                // Upload and save the new image
                $image = $request->file('image');
                $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/product';
                $image->move(public_path($file_path), $imageName);
                $imagePath  = $file_path . '/' . $imageName;

            }

            $variant                   = new ProductColors();
            $variant->product_id       = $request->product_id;
            $variant->name             = $request->name;
            $variant->extra_price      = $request->extra_price;
            $variant->stock_qty        = $request->stock_qty;
            $variant->color_code       = $request->color_code;
            $variant->status           = $request->status;
            $variant->order_id         = $request->order_id ?? ProductColors::max('order_id') + 1;
            $variant->image            = $imagePath;
            $variant->save();

        } catch (\Throwable $th) {
            //throw $th;
            Toastr::error(('main.create_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return back();
        }
        Toastr::success(__('main.variant_create_success'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.product-variant.index', $request->product_id);
    }

  public function edit($id)
{
    $data['title'] = __('main.edit_product_variant');
    $data['variant'] = ProductColors::findOrFail($id); 
    $data['product'] = Products::findOrFail($data['variant']->product_id);

    return view('admin.product_variant.edit', $data);
}


    public function update(Request $request, $id)
    {

        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'name' => 'required',
            'extra_price' => 'required',
            'stock_qty' => 'required',
            'color_code' => 'required',
        ]);

        try {
            $variant                   = ProductColors::find($id);
            $variant->name             = $request->name;;
            $variant->extra_price      = $request->extra_price;
            $variant->stock_qty        = $request->stock_qty;
            $variant->color_code       = $request->color_code;
            $variant->status           = $request->status;
            $variant->order_id         = $request->order_id;

            if ($request->hasFile('image')) {
                // Delete the existing image file if it exists
                if (File::exists(public_path($variant->image))) {
                    File::delete(public_path($variant->image));
                }
                // Upload and save the new image
                $image = $request->file('image');
                $base_name  = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name  = explode(' ', $base_name);
                $base_name  = implode('-', $base_name);
                $base_name  = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/product';
                $image->move(public_path($file_path), $image_name);
                $variant->image  = $file_path . '/' . $image_name;
            }
            $variant->save();

        } catch (\Throwable $th) {
            //throw $th;
            Toastr::error(__('main.update_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return back();
        }
        Toastr::success(__('main.variant_update_success'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.product-variant.index' ,$variant->product_id);
    }

    public function delete($id)
    {
        try {
            $variant = ProductColors::find($id);
            if (File::exists( $variant->image)) {
                File::delete( $variant->image);
            }
            $variant->delete();

        } catch (\Exception $e) {
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->route('admin.product-variant.index' ,$variant->product_id);
        }
        Toastr::success(__('main.variant_delete'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.product-variant.index' ,$variant->product_id);
    }
}
