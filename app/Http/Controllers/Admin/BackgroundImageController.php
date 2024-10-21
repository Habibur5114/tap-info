<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BackgroundCategory;
use App\Models\BackgroundImages;
use Illuminate\Support\Str;
use DB;
use Illuminate\Support\Facades\File;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class BackgroundImageController extends Controller
{
    public function index()
    {
        $data['title'] = __('main.background_image');
        $data['backgroundimages'] = BackgroundImages::orderBy('id', 'desc')->get();
        return view('admin.background.background_image.index', compact('data'));
    }
    public function create()
    {
        $data['title'] = __('main.add_image');
        $data['categories'] = BackgroundCategory::where('status', '1')->get();
        return view('admin.background.background_image.create', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp',
        ]);

        DB::beginTransaction();
        try {

            $backgroundImage = new BackgroundImages();
            $backgroundImage->category_id = $request->category_id;
            $backgroundImage->status = $request->status;
            if ($request->hasFile('image')) {
                // Upload and save the new image
                $image = $request->file('image');
                $base_name  = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name  = explode(' ', $base_name);
                $base_name  = implode('-', $base_name);
                $base_name  = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/background_images';
                $image->move(public_path($file_path), $image_name);
                $backgroundImage->image  = $file_path . '/' . $image_name;
            }
            $backgroundImage->save();
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollback();
            Toastr::error(trans('Background Image not Created !'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.background-image.index');
        }
        DB::commit();
        Toastr::success(trans('Background Image Added Successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.background-image.index');
    }

    public function edit($id)
    {
        $data['title'] = __('main.edit_image');
        $data['backgroundImage'] = BackgroundImages::find($id);
        $data['categories'] = BackgroundCategory::where('status', '1')->get();
        return view('admin.background.background_image.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
        ]);

        DB::beginTransaction();
        try {
            // Find the background image by ID
            $backgroundImage = BackgroundImages::findOrFail($id);
            $backgroundImage->category_id = $request->category_id;
            $backgroundImage->status = $request->status;

            if ($request->hasFile('image')) {
                // Delete the old image if exists
                if (File::exists(public_path($backgroundImage->imag))) {
                    File::delete(public_path($backgroundImage->imag));
                }


                // Upload and save the new image
                $image = $request->file('image');
                $base_name  = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name  = explode(' ', $base_name);
                $base_name  = implode('-', $base_name);
                $base_name  = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/background_images';
                $image->move(public_path($file_path), $image_name);
                $backgroundImage->image  = $file_path . '/' . $image_name;
            }
            $backgroundImage->save();
        } catch (\Throwable $th) {
            // Rollback in case of error
            DB::rollback();
            Toastr::error(trans('Background Image not Updated!'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.background-image.index');
        }

        DB::commit();
        Toastr::success(trans('Background Image Updated Successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.background-image.index');
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            // Find the background image by ID
            $backgroundImage = BackgroundImages::findOrFail($id);
            // Delete the image file from the server if it exists
            if (File::exists(public_path($backgroundImage->image))) {
                File::delete(public_path($backgroundImage->image));
            }
            // Delete the database record
            $backgroundImage->delete();
        } catch (\Throwable $th) {
            // Rollback in case of error
            DB::rollback();
            Toastr::error(trans('Background Image not Deleted!'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->back();
        }

        DB::commit();
        Toastr::success(trans('Background Image Deleted Successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->back();
    }
}
