<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Partners;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class PartnerController extends Controller
{

    // protected $brand;
    // public function __construct(BrandRepositories $brand)
    // {
    //     $this->brand = $brand;
    // }

    public function index(){
        $title = "Partners List";
        $brands = Partners::orderBy('order_id')->get();
        // dd($brands);
        return view('admin.partner.index', compact('brands', 'title'));
    }
    public function create(){
        // if(!usercan('brand.create')){
        //     return abort(403);
        // }
        $title = "Create Partner";
        return view('admin.partner.create', compact('title'));

    }
    public function store(Request $request){

        $request->validate([
            'title' => 'required',
            'logo' => 'required',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        try{
            if ($request->hasFile('logo')) {
                $image = $request->file('logo');
                $base_name  = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name  = explode(' ', $base_name);
                $base_name  = implode('-', $base_name);
                $base_name  = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/partners';
                $image->move(public_path($file_path), $image_name);
                $imagePath  = $file_path . '/' . $image_name;
            }

            $partner            = new Partners();
            $partner->title     = $request->title;
            $partner->status    = $request->status;
            $partner->order_id  = $request->order_id ?? Partners::max('order_id') + 1;
            $partner->comment   = $request->comment ;
            $partner->logo      = $imagePath;
            $partner->save();


        }catch(\Throwable $th){
            // flashError();
            // dd($th);
            DB::rollBack();
            Toastr::error(('Something wrong please try again.'), 'Error', ["positionClass" => "toast-top-center"]);
            return back();
        }
        DB::commit();
        Toastr::success(trans('Partner created successfully !'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.partner.index');
    }


    public function edit($id)
    {
        $title = "Partner Edit";
        $brand = Partners::find($id);
        return view('admin.partner.edit', compact('brand', 'title'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'status' => 'required',
        ]);
        DB::beginTransaction();
        $partner = Partners::find($id);
        try {
            if ($request->hasFile('logo')) {
                // Delete the old image if it exists
                if (file_exists(public_path($partner->logo))) {
                    File::delete(public_path($partner->logo));
                }
                $image = $request->file('logo');
                $base_name  = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name  = explode(' ', $base_name);
                $base_name  = implode('-', $base_name);
                $base_name  = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension  = $image->getClientOriginalExtension();
                $file_path  = 'uploads/partners';
                $image->move(public_path($file_path), $image_name);
                $imagePath  = $file_path . '/' . $image_name;
                $partner->logo      = $imagePath;
            }
            $partner->title     = $request->title;
            $partner->status    = $request->status;
            $partner->order_id  = $request->order_id;
            $partner->comment   = $request->comment ;

            $partner->save();

        } catch (\Throwable $th) {
            DB::rollBack();
            // dd($th);
            Toastr::error(('Something wrong please try again.'), 'Error', ["positionClass" => "toast-top-center"]);
            return back();
        }
        DB::commit();
        Toastr::success(trans('Partner Updated successfully !'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.partner.index');
    }
    public function destroy($id)
    {
        $partner = Partners::findOrFail($id);
        DB::beginTransaction();
        try {

            // Check if the logo exists and delete it
            if ($partner->logo && file_exists(public_path($partner->logo))) {
                File::delete(public_path($partner->logo));
            }
            // Delete the partner record from the database
            $partner->delete();
        } catch (\Throwable $th) {
            DB::rollBack();
            // dd($th);
            Toastr::error(('Something wrong please try again.'), 'Error', ["positionClass" => "toast-top-center"]);
            return back();
        }
        DB::commit();
        Toastr::success(trans('Partner Deleted successfully !'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.partner.index');
    }
    public function show(Brand $brand){
        $brand->loadCount('ads');
        $ads = $brand->ads;

        return view('brand::show', compact('brand','ads'));
    }
}




