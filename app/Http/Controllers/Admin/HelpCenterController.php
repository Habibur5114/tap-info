<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HelpCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class HelpCenterController extends Controller
{
    public $user;
    protected $helpCenter;
    public function __construct(HelpCenter $helpCenter)
    {
        $this->blog = $helpCenter;
        $this->middleware(function ($request, $next) {
            $this->user = Auth::guard('admin')->user();
            return $next($request);
        });
    }

    public function index()
    {



        $data['title'] = __('main.help_center');
        $data['rows'] = HelpCenter::orderBy('order_id', 'asc')->get();

        return view('admin.blog.help_center.index', compact('data'));
    }

    public function create()
    {


        $data['title'] = __('main.help_center_create');
        return view('admin.blog.help_center.create', compact('data'));
    }

    public function store(Request $request)
    {


        DB::beginTransaction();
        $this->validate($request, [
            'logo' => 'required',
            'title' => 'required|max:150',
            'order_id' => 'required',
            'status' => 'required',
            'short_description' => 'required|max:160',
        ]);
        try {


            // Generate unique slug
            $slug = Str::slug($request->title);
            $count = HelpCenter::where('slug', $slug)->count();
            if ($count > 0) {
                $slug = $slug . '-' . ($count + 1);
            }

            $help_center = new HelpCenter();
            $help_center->title = $request->title;
            $help_center->slug = $slug;
            $help_center->order_id = $request->order_id;
            $help_center->status = $request->status;
            $help_center->short_description = $request->short_description;

            if ($request->hasFile('logo')) {

                // Upload and save the new logo
                $logo = $request->file('logo');
                $imageName = time() . '-' . $request->file('logo')->getClientOriginalName();
                $extension = $logo->getClientOriginalExtension();
                $file_path = 'uploads/help_center';
                $logo->move(public_path($file_path), $imageName);
                $imagePath = $file_path . '/' . $imageName;

                $help_center->logo = $imagePath;

            }

            if ($request->hasFile('banner_image')) {

                // Upload and save the new logo
                $banner_image = $request->file('banner_image');
                $imageName = time() . '-' . $request->file('banner_image')->getClientOriginalName();
                $extension = $banner_image->getClientOriginalExtension();
                $file_path = 'uploads/help_center';
                $banner_image->move(public_path($file_path), $imageName);
                $bannerImagePath = $file_path . '/' . $imageName;

                $help_center->banner_image = $bannerImagePath;

            }

            $help_center->save();
        } catch (\Exception $e) {
            DB::rollback();
            dd($e);
            Toastr::error(__('main.create_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.help-center.create');
        }
        DB::commit();
        Toastr::success(__('main.help_center_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.help-center.index');
    }

    public function edit($id)
    {


        $data['title'] = __('main.help_center_edit');
        $data['row'] = HelpCenter::find($id);
        return view('admin.blog.help_center.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {


        $this->validate($request, [
            'logo' => 'nullable',
            'title' => 'required|max:150',
            'order_id' => 'required',
            'status' => 'required',
            'short_description' => 'required|max:160',
        ]);

        DB::beginTransaction();
        try {


            $help_center = HelpCenter::find($id);

            // Generate unique slug only if name has changed
            if ($help_center->title != $request->title) {
                $slug = Str::slug($request->title);
                $count = HelpCenter::where('slug', $slug)->where('id', '!=', $help_center->id)->count();
                if ($count > 0) {
                    $slug = $slug . '-' . ($count + 1);
                }
                $help_center->slug = $slug;
            }

            $help_center->title = $request->title;
            $help_center->order_id = $request->order_id;
            $help_center->status = $request->status;
            $help_center->short_description = $request->short_description;

            if ($request->hasFile('logo')) {

                if (File::exists(public_path($help_center->logo))) {
                    File::delete(public_path($help_center->logo));
                }

                // Upload and save the new logo
                $logo = $request->file('logo');
                $imageName = time() . '-' . $request->file('logo')->getClientOriginalName();
                $extension = $logo->getClientOriginalExtension();
                $file_path = 'uploads/help_center';
                $logo->move(public_path($file_path), $imageName);
                $imagePath = $file_path . '/' . $imageName;
                $help_center->logo = $imagePath;

            }

            if ($request->hasFile('banner_image')) {

                if (File::exists(public_path($help_center->banner_image))) {
                    File::delete(public_path($help_center->banner_image));
                }

                // Upload and save the new banner_image
                $banner_image = $request->file('banner_image');
                $imageName = time() . '-' . $request->file('banner_image')->getClientOriginalName();
                $extension = $banner_image->getClientOriginalExtension();
                $file_path = 'uploads/help_center';
                $banner_image->move(public_path($file_path), $imageName);
                $bannerImagePath = $file_path . '/' . $imageName;
                $help_center->banner_image = $bannerImagePath;

            }

            $help_center->save();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.update_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->back();
        }
        DB::commit();
        Toastr::success(__('main.help_center_update_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.help-center.index');
    }


    public function delete($id)
    {



        DB::beginTransaction();
        try {
            $help_center = HelpCenter::find($id);
            if (File::exists($help_center->logo)) {
                File::delete($help_center->logo);
            }
            if (File::exists($help_center->banner_image)) {
                File::delete($help_center->banner_image);
            }
            $help_center->delete();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.help-center.index');
        }
        DB::commit();
        Toastr::success(__('main.help_center_delete'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.help-center.index');
    }
}
