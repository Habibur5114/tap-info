<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    public function index()
    {
        $title = "Slider List";
        $sliders = Slider::orderBy('order_id')->get();
        return view('admin.slider.index', compact('sliders', 'title'));
    }

    public function create()
    {
        $title = "Create Slider";
        $slider = Slider::orderBy('order_id')->get();
        return view('admin.slider.create', compact('slider', 'title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'required|file|mimes:mp4,mov,ogg,qt|max:51200',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
            'status' => 'required|integer',
        ]);

        DB::beginTransaction();

        try {
            if ($request->hasFile('video')) {
                $video = $request->file('video');
                $videoName = Str::slug(pathinfo($video->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $video->getClientOriginalExtension();
                $file_path  = 'uploads/slider/video';
                $video->move(public_path($file_path), $videoName);
                $videoPath = $file_path . '/' . $videoName;
            }
            // Handle the thumbnail file upload if present
            if ($request->hasFile('thumbnail')) {
                $thumbnail = $request->file('thumbnail');
                $thumbnailName = Str::slug(pathinfo($thumbnail->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $thumbnail->getClientOriginalExtension();
                $file_path  = 'uploads/slider/thumbnail';
                $thumbnail->move(public_path($file_path), $thumbnailName);
                $thumbnailPath = $file_path . '/' . $thumbnailName;
            }
            // Create a new slider record
            $slider = new Slider();
            $slider->title = $request->title;
            $slider->video = $videoPath;
            $slider->thumbnail = $thumbnailPath;
            $slider->status = $request->status;
            $slider->order_id = $request->order_id ?? Slider::max('order_id') + 1;
            $slider->save();

        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            Toastr::error(('Something wrong please try again.'), 'Error', ["positionClass" => "toast-top-center"]);
            return back();
        }
        DB::commit();
        Toastr::success(trans('Slider created successfully !'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.slider.index');
    }

    public function Edit($id)
    {
        $title = "Edit Slider";
        $slider = Slider::find($id);
        return view('admin.slider.edit', compact('slider', 'title'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'nullable|file|mimes:mp4,mov,ogg,qt|max:51200',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
            'status' => 'required|integer',
        ]);

        DB::beginTransaction();
        $slider = Slider::findOrFail($id);

        try {
            // Handle video file upload and deletion of old video if a new one is uploaded
            if ($request->hasFile('video')) {
                if ($slider->video && file_exists(public_path($slider->video))) {
                    File::delete(public_path($slider->video));
                }

                $video = $request->file('video');
                $videoName = Str::slug(pathinfo($video->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $video->getClientOriginalExtension();
                $file_path  = 'uploads/slider/video';
                $video->move(public_path($file_path), $videoName);
                $slider->video = $file_path . '/' . $videoName;
            }

            // Handle thumbnail file upload and deletion of old thumbnail if a new one is uploaded
            if ($request->hasFile('thumbnail')) {
                if ($slider->thumbnail && file_exists(public_path($slider->thumbnail))) {
                    File::delete(public_path($slider->thumbnail));
                }
                $thumbnail = $request->file('thumbnail');
                $thumbnailName = Str::slug(pathinfo($thumbnail->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $thumbnail->getClientOriginalExtension();
                $file_path  = 'uploads/slider/thumbnail';
                $thumbnail->move(public_path($file_path), $thumbnailName);
                $slider->thumbnail = $file_path . '/' . $thumbnailName;
            }

            // Update the other fields
            $slider->title = $request->title;
            $slider->status = $request->status;
            $slider->order_id = $request->order_id;
            $slider->save();

        } catch (\Throwable $th) {
            DB::rollBack();
            Toastr::error(('Something went wrong, please try again.'), 'Error', ["positionClass" => "toast-top-center"]);
            return back();
        }
        DB::commit();
        Toastr::success(trans('Slider updated successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.slider.index');
    }

    public function delete($id)
    {
        DB::beginTransaction();
        $slider = Slider::findOrFail($id);
        try {
            // Delete video file if it exists
            if ($slider->video && file_exists(public_path($slider->video))) {
                File::delete(public_path($slider->video));
            }
            // Delete thumbnail file if it exists
            if ($slider->thumbnail && file_exists(public_path($slider->thumbnail))) {
                File::delete(public_path($slider->thumbnail));
            }
            $slider->delete();

        } catch (\Throwable $th) {
            DB::rollBack();
            Toastr::error(('Something went wrong, please try again.'), 'Error', ["positionClass" => "toast-top-center"]);
            return back();
        }
        DB::commit();
        Toastr::success(trans('Slider deleted successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.slider.index');
    }
}
