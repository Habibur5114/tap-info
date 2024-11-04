<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class CustomerReviewController extends Controller
{
    public function index()
    {


        $data['title']  = __('main.customer_reviews');
        $data['testimonials'] = Review::orderBy('order_id')->get();
        return view('admin.customer_review.index', $data);
    }

    public function create()
    {
        $data['title']  = __('messages.testimonial.testimonial_create');
        return view('admin.customer_review.create', $data);
    }

    public function store(Request $request)
    {
        // if (is_null($this->user) || !$this->user->can('admin.testimonial.store')) {
        //     abort(403, 'Sorry !! You are Unauthorized.');
        // }

        $this->validate($request, [
            'name' => 'required',
            'designation' => 'required',
            'details' => 'required',
            'details_de' => 'required',
        ]);

        try {

            $testimonial = new Review();

            $testimonial->name = $request->name;
            $testimonial->designation = $request->designation;
            $testimonial->details = $request->details;
            $testimonial->details_de = $request->details_de;
            $testimonial->order_id = $request->order_id ?? Review::max('order_id') + 1;
            $testimonial->status = $request->status;
            $testimonial->created_by = auth('admin')->id();

            if ($request->hasFile('image')) {

                // Upload and save the new image
                $image = $request->file('image');
                $base_name  = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name  = explode(' ', $base_name);
                $base_name  = implode('-', $base_name);
                $base_name  = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/testimonial';
                $image->move(public_path($file_path), $image_name);
                $testimonial->image  = $file_path . '/' . $image_name;

            }


            $testimonial->save();
        } catch (\Exception $e) {
            Toastr::error(__('messages.testimonial.create_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer-review.index');
        }
        Toastr::success(__('messages.testimonial.create_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.customer-review.index');
    }

    public function edit($id)
    {
        // if (is_null($this->user) || !$this->user->can('admin.testimonial.edit')) {
        //     abort(403, 'Sorry !! You are Unauthorized.');
        // }
        $title = __('messages.testimonial.testimonial_edit');
        $testimonial = Review::find($id);
        return view('admin.customer_review.edit', compact('testimonial','title'));
    }

    public function update(Request $request, $id)
    {
        // if (is_null($this->user) || !$this->user->can('admin.testimonial.update')) {
        //     abort(403, 'Sorry !! You are Unauthorized.');
        // }

        $this->validate($request, [
            'name' => 'required',
            'designation' => 'required',
            'details' => 'required',
            'details_de' => 'required',
        ]);


        try {
            $testimonial = Review::find($id);
            $testimonial->name = $request->name;
            $testimonial->details = $request->details;
            $testimonial->designation = $request->designation;
            $testimonial->details_de = $request->details_de;
            $testimonial->order_id = $request->order_id ?? Review::max('order_id') + 1;
            $testimonial->status = $request->status;
            $testimonial->created_by = auth('admin')->id();

            if ($request->hasFile('image')) {

                // Delete the existing image file if it exists
                if (File::exists(public_path($testimonial->image))) {
                    File::delete(public_path($testimonial->image));
                }

                // Upload and save the new image
                $image = $request->file('image');
                $base_name  = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name  = explode(' ', $base_name);
                $base_name  = implode('-', $base_name);
                $base_name  = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/testimonial';
                $image->move(public_path($file_path), $image_name);
                $testimonial->image  = $file_path . '/' . $image_name;

            }


            $testimonial->save();
        } catch (\Exception $e) {
            Toastr::error(__('messages.testimonial.uppdate_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer-review.index');
        }
        Toastr::success(__('messages.testimonial.update_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.customer-review.index');
    }

    public function delete($id)
    {
        // if (is_null($this->user) || !$this->user->can('admin.testimonial.delete')) {
        //     abort(403, 'Sorry !! You are Unauthorized.');
        // }


        try {
            $testimonial = Review::find($id);
            // Delete the associated image file if it exists
            if (File::exists(public_path($testimonial->image))) {
                File::delete(public_path($testimonial->image));
            }
            $testimonial->delete();
        } catch (\Exception $e) {
            Toastr::error(__('messages.testimonial.delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer-review.index');
        }
        Toastr::success(__('messages.testimonial.delete_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.customer-review.index');
    }

    public function view($id)
    {
        // if (is_null($this->user) || !$this->user->can('admin.testimonial.view')) {
        //     abort(403, 'Sorry !! You are Unauthorized.');
        // }


        $data['title']  = 'Testimonial View';
        $data['testimonial'] = Review::find($id);
        return view('admin.customer_review.view', $data);
    }
}
