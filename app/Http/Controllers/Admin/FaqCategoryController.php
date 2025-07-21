<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqCategory;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class FaqCategoryController extends Controller
{
    protected $faq;
    public $user;

    public function __construct(Faq $faq)
    {
        $this->faq     = $faq;
        $this->middleware(function ($request, $next) {
            $this->user = Auth::guard('admin')->user();
            return $next($request);
        });
    }


    public function index()
    {

        $data['title'] = __('main.faq_category');
        $data['categoris'] = FaqCategory::orderBy('order_number')->get();
        return view('admin.faq_category.index', compact('data'));
    }
    public function store(Request $request)
    {


        $this->validate($request, [
            'name'  => 'required|max:100',
            'status' => 'required'
        ]);
        DB::beginTransaction();
        try {

            $category = new FaqCategory();
            $category->name = $request->name;
            $category->slug = Str::slug($request->name);
            $category->order_number = $request->order_number ?? FaqCategory::max('order_number') + 1;
            $category->status = $request->status;
            $category->save();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.create_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.faq-category.index');
        }
        DB::commit();
        Toastr::success(__('main.faq_cat_create'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.faq-category.index');
    }

    public function edit($id)
    {
        $category = FaqCategory::find($id);
        // dd($blog_category);
        $html = view('admin.faq_category.edit', compact('category'))->render();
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

            $category = FaqCategory::find($id);

            $category->name = $request->name;
            $category->slug = Str::slug($request->name);
            $category->order_number = $request->order_number;
            $category->status = $request->status;
            $category->save();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.update_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->back();
        }
        DB::commit();
        Toastr::success(__('main.faq_cat_update'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.faq-category.index');
    }

    public function delete($id)
    {

        try {
            $existstcategory = Faq::where('category_id', $id)->exists();
            // dd($usersUsingPlan);

            if ($existstcategory) {
                Toastr::error(__('main.faq_category_exits_msg'), 'Error', ["positionClass" => "toast-top-right"]);
                return redirect()->route('admin.faq-category.index');
            }
            $blog_category = FaqCategory::find($id);
            $blog_category->delete();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.faq-category.index');
        }
        Toastr::success(__('main.back_cat_delete'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.faq-category.index');
    }
}
