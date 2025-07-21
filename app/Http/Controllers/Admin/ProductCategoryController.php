<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use DB;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public $user;
    protected $category;
    public function __construct(ProductCategory $category)
    {
        $this->category     = $category;
        $this->middleware(function ($request, $next) {
            $this->user = Auth::guard('admin')->user();
            return $next($request);
        });
    }

    public function index()
    {
        if (is_null($this->user) || !$this->user->can('admin.category.index')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $data['title'] = __('main.products_category');
        $data['categories'] = ProductCategory::orderBy('order_number', 'desc')->get();
        return view('admin.product_category.index', $data);
    }
    public function create()
    {
        if (is_null($this->user) || !$this->user->can('admin.category.create')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $data['title'] = __('main.create_product_category');
        return view('admin.product_category.create', $data);
    }

    public function store(Request $request)
    {
        if (is_null($this->user) || !$this->user->can('admin.category.create')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }


        $request->validate([
            'name' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        try {

            $slug = Str::slug($request->name);
            $existingSlug = ProductCategory::where('slug', $slug)->exists();
            if ($existingSlug) {
                $slug = $slug . '-' . time();
            }
            if ($request->hasFile('image')) {

                // Upload and save the new image
                $image = $request->file('image');
                $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/product/category';
                $image->move(public_path($file_path), $imageName);
                $imagePath  = $file_path . '/' . $imageName;

            }

            $productCategory = new ProductCategory();
            $productCategory->name = $request->name;
            $productCategory->slug = $slug;
            $productCategory->icon = $request->icon;
            $productCategory->order_number = $request->order_number ?? ProductCategory::max('order_number') + 1;
            $productCategory->status = $request->status;
            $productCategory->is_show_brand = $request->is_show_brand;
            $productCategory->image = $imagePath;
            $productCategory->save();

        } catch (\Throwable $th) {
            //throw $th;
            Toastr::error(__('main.create_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return back();
        }
        Toastr::success(__('main.prd_cat_create_success'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.product-category.index');
    }

    public function edit($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.category.edit')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $data['title'] = __('main.product_category_edit');
        $data['category'] = ProductCategory::find($id);
        return view('admin.product_category.edit', $data);
    }

    public function update(Request $request, $id)
    {

        if (is_null($this->user) || !$this->user->can('admin.category.edit')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        // dd($request->all());
        try {

            $data = ProductCategory::find($id);

            if ($request->hasFile('image')) {
                // Delete the existing image file if it exists
                if (File::exists(public_path($data->image))) {
                    File::delete(public_path($data->image));
                }
                // Upload and save the new image
                $image = $request->file('image');
                $base_name  = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name  = explode(' ', $base_name);
                $base_name  = implode('-', $base_name);
                $base_name  = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/product/category';
                $image->move(public_path($file_path), $image_name);
                $data->image  = $file_path . '/' . $image_name;
            }


            $data->name = $request->name;
            $data->icon = $request->icon;
            $data->order_number = $request->order_number;
            $data->status = $request->status;
            $data->is_show_brand = $request->is_show_brand;
            $data->save();


        } catch (\Throwable $th) {
            // dd($th);
            //throw $th;
            Toastr::error(__('main.update_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return back();
        }
        Toastr::success(__('main.prd_cat_update_success'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.product-category.index');
    }

    public function delete($id)
    {
       
        DB::beginTransaction();

        try {
            $productCategory = ProductCategory::find($id);
            if ($productCategory->products()->count() > 0) {
             
                Toastr::error(__('main.product_category_has_products'), 'Error', ["positionClass" => "toast-top-right"]);                
                
                return redirect()->route('admin.product-category.index');
            }
         
            $productCategory->delete();

        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->route('admin.product-category.index');
        }

        if (File::exists( public_path($productCategory->image))) {
            File::delete( public_path($productCategory->image));
        }
        DB::commit();
        Toastr::success(__('main.product_category_delete'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.product-category.index');



    }
}
