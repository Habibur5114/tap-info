<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use Illuminate\Support\Str;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;

use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Symfony\Component\Console\Input\Input;

class BlogPostController extends Controller
{
    public $user;
    protected $blog;
    public function __construct(Blog $blog)
    {
        $this->blog     = $blog;
        $this->middleware(function ($request, $next) {
            $this->user = Auth::guard('admin')->user();
            return $next($request);
        });
    }

    public function index()
    {

        if (is_null($this->user) || !$this->user->can('admin.blog-post.index')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $data['title']  = 'Blog Post';
        $data['rows']   =  Blog::with('category')->orderBy('id', 'desc')->get();

        return view('admin.blog.post.index', compact('data'));
    }

    public function create()
    {

        if (is_null($this->user) || !$this->user->can('admin.blog-post.create')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $data['title']  = __('main.blog_post_create');
        $data['bog_category']   = BlogCategory::where('status', '1')->orderBy('id', 'desc')->get();
        $data['help_center']   = DB::table('help_centers')->where('status', '1')->orderBy('id', 'desc')->get();

        return view('admin.blog.post.create', compact('data'));
    }

    public function store(Request $request)
    {
        if (is_null($this->user) || !$this->user->can('admin.blog-post.store')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        DB::beginTransaction();
        $this->validate($request, [
            'title'             => 'required|max:150',
            'tags'              => 'required',
            'category_id'       => 'required',
            'status'            => 'required',
            'details'           => 'required',
            'image'             => 'required',
            'short_description' => 'required|max:160',
            'meta_title'        =>'required|max:60',
            'meta_keyword'      =>'required',
            'meta_description'  =>'required|max:160'

        ]);
        try {

            // if ($request->hasFile('image')) {
            //     $image = Image::make($request->file('image'));

            //     $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
            //     $destinationPath = public_path('uploads/blog/');
            //     $image->save($destinationPath . $imageName);

            //     $destinationPathThumbnail = public_path('uploads/blog/');
            //     if ($request->file('thumbnail')) {
            //         uploadImage($request->thumbnail, 'uploads/blog/', 250, 200);
            //     }
            //     if ($request->file('banner_image')) {
            //         uploadImage($request->banner_image, 'uploads/blog/', 850, 400);
            //     }
            //     $image->save($destinationPathThumbnail . $imageName);
            // }
            if ($request->hasFile('image')) {

                // Upload and save the new image
                $image = $request->file('image');
                $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/blog';
                $image->move(public_path($file_path), $imageName);
                $imagePath  = $file_path . '/' . $imageName;

            }
            $cat = BlogCategory::find($request->category_id);

            $blog_post                    = new Blog();
            $blog_post->user_id           = Auth::id();
            $blog_post->title             = $request->title;
            $blog_post->slug              = Str::slug($request->title);
            $blog_post->category_id       = $request->category_id;
            $blog_post->cat_slug          = $cat->slug;
            $blog_post->image             = $imagePath;
            $blog_post->status            = $request->status;
            $blog_post->tags              = json_encode($request->tags, true);
            $blog_post->description       = $request->details;
            $blog_post->short_description = $request->short_description;
            $blog_post->is_feature_post   = $request->has('is_feature_post') ? 1 : 0;
            $blog_post->meta_title        = $request->meta_title;
            $blog_post->meta_keyword      = $request->meta_keyword;
            $blog_post->meta_description  = $request->meta_description;
            if($request->is_help_center_post == 1){
                $blog_post->help_center_id = $request->help_center_id;
            }
   
            

            $blog_post->save();
        } catch (\Exception $e) {
            DB::rollback();
            dd($e);
            Toastr::error(__('main.create_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.blog-post.create');
        }
        DB::commit();
        Toastr::success(__('main.blog_create_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.blog-post.index');
    }

    public function edit($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.blog-post.edit')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $data['title'] = __('main.blog_edit');
        $data['row'] = Blog::find($id);
        $data['bog_category'] = BlogCategory::orderBy('id', 'desc')->get();
        $data['help_center']   = DB::table('help_centers')->where('status', '1')->orderBy('id', 'desc')->get();
        return view('admin.blog.post.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {

        if (is_null($this->user) || !$this->user->can('admin.blog-post.update')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $this->validate($request, [
            'title'         => 'required|max:150',
            'tags'          => 'required',
            'category_id'   => 'required',
            'status'        => 'required',
            'details'       => 'nullable',
            'image'         => 'nullable',
            'short_description' => 'required|max:160',
            'meta_title'        =>'nullable|max:60',
            'meta_keywords'     =>'nullable',
            'meta_description'  =>'nullable|max:160'
        ]);
        // dd($request->all());

        DB::beginTransaction();
        try {

            $cat = BlogCategory::find($request->category_id);

            $blog_post                    =  Blog::find($id);
            $blog_post->user_id           = Auth::id();
            $blog_post->title             = $request->title;
            $blog_post->slug              = Str::slug($request->title);
            $blog_post->category_id       = $request->category_id;
            $blog_post->cat_slug          = $cat->slug;
            $blog_post->status            = $request->status;
            $blog_post->tags              = json_encode($request->tags, true);
            $blog_post->description       = $request->details;
            $blog_post->short_description = $request->short_description;
            $blog_post->is_feature_post   = $request->has('is_feature_post') ? 1 : 0;
            $blog_post->meta_title        = $request->meta_title;
            $blog_post->meta_keyword      = $request->meta_keyword;
            $blog_post->meta_description  = $request->meta_description;

            if($request->is_help_center_post == 1){
                $blog_post->help_center_id = $request->help_center_id;
            }else{
                $blog_post->help_center_id = NULL;
            }
   

            if ($request->hasFile('image')) {
                // Delete the existing image file if it exists
                if (File::exists(public_path($blog_post->image))) {
                    File::delete(public_path($blog_post->image));
                }
                // Upload and save the new image
                $image = $request->file('image');
                $base_name  = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name  = explode(' ', $base_name);
                $base_name  = implode('-', $base_name);
                $base_name  = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/blog';
                $image->move(public_path($file_path), $image_name);
                $blog_post->image  = $file_path . '/' . $image_name;
            }

            // if ($request->hasFile('image')) {
            //     $image = Image::make($request->file('image'));

            //     $imageName = time() . '-' . $request->file('image')->getClientOriginalName();
            //     $destinationPath = public_path('uploads/blog/');
            //     $image->save($destinationPath . $imageName);

            //     $destinationPathThumbnail = public_path('uploads/blog/');
            //     if ($request->file('thumbnail')) {
            //         uploadImage($request->thumbnail, 'uploads/blog/', 250, 200);
            //     }
            //     if ($request->file('banner_image')) {
            //         uploadImage($request->banner_image, 'uploads/blog/', 850, 400);
            //     }
            //     $image->save($destinationPathThumbnail . $imageName);
            //     $blog_post->image = $imageName;
            // }
            $blog_post->save();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.update_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->back();
        }
        DB::commit();
        Toastr::success(__('main.blog_update_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.blog-post.index');
    }

    public function view($id)
    {

        if (is_null($this->user) || !$this->user->can('admin.blog-post.view')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }


        $data['title'] = __('main.blog_view');
        $data['row'] = Blog::find($id);
        $data['bog_category'] = BlogCategory::orderBy('id', 'desc')->get();

        return view('admin.blog.post.view', compact('data'));
    }

    public function delete($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.blog-post.delete')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }


        DB::beginTransaction();
        try {
            $blog_post = Blog::find($id);
            if (File::exists('assets/images/blog/' . $blog_post->image)) {
                File::delete('assets/images/blog/' . $blog_post->image);
            }
            $blog_post->delete();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.blog-post.index');
        }
        DB::commit();
        Toastr::success(__('main.blog_delete'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.blog-post.index');
    }
}
