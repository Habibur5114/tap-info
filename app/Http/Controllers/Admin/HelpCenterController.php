<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HelpCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;

class HelpCenterController extends Controller
{
    public $user;
    protected $helpCenter;
    public function __construct(HelpCenter $helpCenter)
    {
        $this->blog     = $helpCenter;
        $this->middleware(function ($request, $next) {
            $this->user = Auth::guard('admin')->user();
            return $next($request);
        });
    }

    public function index()
    {

        if (is_null($this->user) || !$this->user->can('admin.help-center.view')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $data['title']  = 'Help Center';
        $data['rows']   =  HelpCenter::orderBy('order_id', 'asc')->get();

        return view('admin.blog.help_center.index', compact('data'));
    }

    public function create()
    {

        if (is_null($this->user) || !$this->user->can('admin.help-center.create')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $data['title']  = __('main.help_center_create');
        return view('admin.blog.help_center.create', compact('data'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        if (is_null($this->user) || !$this->user->can('admin.help-center.store')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        DB::beginTransaction();
        $this->validate($request, [
            'logo'             => 'required',
            'title'             => 'required|max:150',
            'order_id'       => 'required',
            'status'            => 'required',
            'short_description' => 'required|max:160',
        ]);
        try {

            

            $help_center                    = new HelpCenter();
            $help_center->title             = $request->title;
            $help_center->order_id       = $request->order_id;
            $help_center->status            = $request->status;
            $help_center->short_description = $request->short_description;

            if ($request->hasFile('logo')) {

                // Upload and save the new logo
                $logo = $request->file('logo');
                $imageName = time() . '-' . $request->file('logo')->getClientOriginalName();
                $extension  = $logo->getClientOriginalExtension();
                $file_path  = 'uploads/help_center';
                $logo->move(public_path($file_path), $imageName);
                $imagePath  = $file_path . '/' . $imageName;

                $help_center->logo             = $imagePath;

            }

            $help_center->save();
        } catch (\Exception $e) {
            DB::rollback();
            dd($e);
            Toastr::error(__('main.create_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.help-center.create');
        }
        DB::commit();
        Toastr::success(__('main.help_center__success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.help-center.index');
    }

    public function edit($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.help-center.edit')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $data['title'] = __('main.help_center_edit');
        $data['row'] = HelpCenter::find($id);
        return view('admin.blog.help_center.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        if (is_null($this->user) || !$this->user->can('admin.help-center.update')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $this->validate($request, [
            'logo'             => 'nullable',
            'title'             => 'required|max:150',
            'order_id'       => 'required',
            'status'            => 'required',
            'short_description' => 'required|max:160',
        ]);

        DB::beginTransaction();
        try {

            
            $help_center                    =  HelpCenter::find($id);
            $help_center->title             = $request->title;
            $help_center->order_id       = $request->order_id;
            $help_center->status            = $request->status;
            $help_center->short_description = $request->short_description;

            if ($request->hasFile('logo')) {

                if (File::exists(public_path($help_center->logo))) {
                    File::delete(public_path($help_center->logo));
                }

                // Upload and save the new logo
                $logo = $request->file('logo');
                $imageName = time() . '-' . $request->file('logo')->getClientOriginalName();
                $extension  = $logo->getClientOriginalExtension();
                $file_path  = 'uploads/help_center';
                $logo->move(public_path($file_path), $imageName);
                $imagePath  = $file_path . '/' . $imageName;
                $help_center->logo             = $imagePath;

            }

            $help_center->save();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.update_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->back();
        }
        DB::commit();
        Toastr::success(__('main.blog_update_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.help-center.index');
    }


    public function delete($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.help-center.delete')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }


        DB::beginTransaction();
        try {
            $help_center = HelpCenter::find($id);
            if (File::exists($help_center->logo)) {
                File::delete($help_center->logo);
            }
            $help_center->delete();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.help-center.index');
        }
        DB::commit();
        Toastr::success(__('main.blog_delete'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.help-center.index');
    }
}
