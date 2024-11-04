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
        $data['title']  = __('main.review_create');
        return view('admin.customer_review.create', $data);
    }

    public function store(Request $request)
    {
        // if (is_null($this->user) || !$this->user->can('admin.testimonial.store')) {
        //     abort(403, 'Sorry !! You are Unauthorized.');
        // }

        $this->validate($request, [
            'platform' => 'required',
            'body' => 'required',
        ]);

        try {

            $testimonial = new Review();
            $testimonial->platform  = $request->platform;
            $testimonial->body      = $request->body;
            $testimonial->order_id  = $request->order_id ?? Review::max('order_id') + 1;
            $testimonial->status    = $request->status;
            $testimonial->save();
        } catch (\Exception $e) {
            Toastr::error(__('main.create_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer-review.index');
        }
        Toastr::success(__('main.review_create_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.customer-review.index');
    }

    public function edit($id)
    {
        // if (is_null($this->user) || !$this->user->can('admin.testimonial.edit')) {
        //     abort(403, 'Sorry !! You are Unauthorized.');
        // }
        $title = __('main.review_edit');
        $testimonial = Review::find($id);
        return view('admin.customer_review.edit', compact('testimonial','title'));
    }

    public function update(Request $request, $id)
    {
        // if (is_null($this->user) || !$this->user->can('admin.testimonial.update')) {
        //     abort(403, 'Sorry !! You are Unauthorized.');
        // }

        $this->validate($request, [
            'platform' => 'required',
            'body' => 'required',
        ]);


        try {
            $testimonial            = Review::find($id);
            $testimonial->platform  = $request->platform;
            $testimonial->body      = $request->body;
            $testimonial->order_id  = $request->order_id;
            $testimonial->status    = $request->status;
            $testimonial->save();
        } catch (\Exception $e) {
            Toastr::error(__('main.update_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer-review.index');
        }
        Toastr::success(__('main.review_update_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.customer-review.index');
    }

    public function delete($id)
    {
        try {
            $testimonial = Review::find($id);
            $testimonial->delete();
        } catch (\Exception $e) {
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer-review.index');
        }
        Toastr::success(__('main.review_delete_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.customer-review.index');
    }

    public function view($id)
    {
        $data['title']  = __('main.review_view');
        $data['testimonial'] = Review::find($id);
        return view('admin.customer_review.view', $data);
    }
}
