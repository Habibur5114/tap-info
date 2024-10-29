<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BackgroundCategory;
use App\Models\BackgroundImages;
use DB;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class BackgroundCategoryController extends Controller
{
    public function index()
    {
        $data['title'] = __('main.background_category');
        $data['categoris'] = BackgroundCategory::orderBy('order_number')->get();
        return view('admin.background.background_category.index', compact('data'));
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'name'  => 'required|max:100',
            'status' => 'required'
        ]);
        DB::beginTransaction();
        try {

            $category = new BackgroundCategory();
            $category->name = $request->name;
            $category->slug = Str::slug($request->name);
            $category->order_number = $request->order_number ?? BackgroundCategory::max('order_number') + 1;
            $category->status = $request->status;
            $category->save();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(trans('Background Category not Created !'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.background-category.index');
        }
        DB::commit();
        Toastr::success(trans('Background Category Added Successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.background-category.index');
    }

    public function edit($id)
    {
        $category = BackgroundCategory::find($id);
        // dd($blog_category);
        $html = view('admin.background.background_category.edit', compact('category'))->render();
        return response()->json($html);
    }
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $this->validate($request, [
                'name'  => 'required|max:100',
                'order_number'  => 'required',
                'status' => 'required'
            ]);

            $category = BackgroundCategory::find($id);

            $category->name = $request->name;
            $category->slug = Str::slug($request->name);
            $category->order_number = $request->order_number;
            $category->status = $request->status;
            $category->save();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(trans('Category not Updated !'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.background-category.edit');
        }
        DB::commit();
        Toastr::success(trans('Category Updated Successfully !'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.background-category.index');
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $existstcategory = BackgroundImages::where('category_id', $id)->exists();
            // dd($usersUsingPlan);

            if ($existstcategory) {
                DB::rollback();
                Toastr::error(__('You cannot delete this category because there are existing Background image associated with it.'), 'Error', ["positionClass" => "toast-top-right"]);
                return redirect()->route('admin.background-category.index');
            }
            $blog_category = BackgroundCategory::find($id);
            $blog_category->delete();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(trans('Category not Deleted !'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.background-category.index');
        }
        DB::commit();
        Toastr::success(trans('Category Deleted Successfully !'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.background-category.index');
    }
}
