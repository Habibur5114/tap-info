<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use DB;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;

class BlogCategoryController extends Controller
{
    public $user;
    protected $bcat;
    public function __construct(BlogCategory $bcat)
    {
        $this->bcat     = $bcat;

        $this->middleware(function ($request, $next) {
            $this->user = Auth::guard('admin')->user();
            return $next($request);
        });
    }

    public function index()
    {

        $data['title']  = __('main.blog_category');
        $data['rows']   = BlogCategory::orderBy('order_number', 'desc')->get();
        return view('admin.blog.category.index', compact('data'));
    }

    public function store(Request $request)
    {

        if (is_null($this->user) || !$this->user->can('admin.blog-category.store')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        DB::beginTransaction();
        try {
            $this->validate($request, [
                'name'  => 'required|max:100',
                // 'order_number'  => 'required',
                'status' => 'required'
            ]);

            $blog_category = new BlogCategory();

            $blog_category->name = $request->name;

            $blog_category->slug = Str::slug($request->name);
            $blog_category->order_number = $request->order_number ?? BlogCategory::max('order_number') + 1;
            $blog_category->status = $request->status;
            $blog_category->save();
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            Toastr::error(__('main.create_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.blog-category.index');
        }
        DB::commit();
        Toastr::success(__('main.cat_create_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.blog-category.index');
    }
    public function edit($id)
    {

        if (is_null($this->user) || !$this->user->can('admin.blog-category.edit')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $blog_category = BlogCategory::find($id);
        // dd($blog_category);
        $html = view('admin.blog.category.edit', compact('blog_category'))->render();
        return response()->json($html);
    }

    public function update(Request $request, $id)
    {
        if (is_null($this->user) || !$this->user->can('admin.blog-category.update')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        DB::beginTransaction();
        try {
            $this->validate($request, [
                'name'  => 'required|max:100',
                'order_number'  => 'required',
                'status' => 'required'
            ]);

            $blog_category = BlogCategory::find($id);

            $blog_category->name = $request->name;
            $blog_category->slug = Str::slug($request->name);
            $blog_category->order_number = $request->order_number;
            $blog_category->status = $request->status;
            $blog_category->save();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.update_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.blog-category.index');
        }
        DB::commit();
        Toastr::success(__('main.cat_update_sucsess'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.blog-category.index');
    }

    public function delete($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.blog-category.delete')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        DB::beginTransaction();
        try {
            $existstBlog = Blog::where('category_id', $id)->exists();
            // dd($usersUsingPlan);

            if ($existstBlog) {
                // If any user is using the plan, abort the deletion
                DB::rollback();
                Toastr::error(__('main.cat_exsites'), 'Error', ["positionClass" => "toast-top-right"]);
                return redirect()->route('admin.blog-category.index');
            }
            $blog_category = BlogCategory::find($id);
            $blog_category->delete();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(trans('main.delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.blog-category.index');
        }
        DB::commit();
        Toastr::success(trans('main.cat_delete'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.blog-category.index');
    }

}
