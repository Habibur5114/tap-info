<?php


namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Plan;
use App\Models\PlanFeature;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    public  function index(){
        $data['title'] = __('main.plan');
        $data['plan'] = Plan::orderBy('order_number','asc')->get();
        return view('admin.plan.index', $data);
    }
    public  function create(){
        $data['title'] = __('main.create_plan');
        $data['currency'] = Currency::get();
        return view('admin.plan.create', $data);
    }

    public  function store(Request $request){
        $request->validate([
            'name' => 'required',

            'no_of_vcards' => 'required',
            'currency_id' => 'required',
            'price' => 'required',
            'frequency' => 'required',
            'day' => 'required',
         
        ]
    
    );

        DB::beginTransaction();
        try {
            $plan                   = new Plan();
            $plan->name	            = $request->name;
            $plan->no_of_vcards	    = $request->no_of_vcards;
            $plan->price	        = $request->price;
            $plan->status	        = $request->status ?? 1;
            $plan->frequency        = $request->frequency;
            $plan->day	            = $request->day;
            $plan->digital_wallet   = $request->digital_wallet ?? 0;
            $plan->self_branding    = $request->self_branding ?? 0;
            $plan->analytics        = $request->analytics ?? 0;
            $plan->order_number     = $request->order_number ?? plan::max('order_number') + 1;
            $plan->save();

            if ($request->has('feature_name')) {
                $featureNames = $request->input('feature_name');
              

                foreach ($featureNames as $index => $featureName) {
                    $feature = new PlanFeature();
                    $feature->plan_id = $plan->id;
                    $feature->feature_name = $featureName;       
                    $feature->save();
                }
            }

        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            Toastr::error(('An unexpected error occured while create plan'), 'Error', ["positionClass" => "toast-top-center"]);
            return back();
        }
        DB::commit();
        Toastr::success(trans('Plan has been created successfully !'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.plan.index');
    }

    public  function edit($id){
        $data['title'] = __('main.edit_plan');
        $data['row'] = Plan::find($id);
        $data['features'] = PlanFeature::where('plan_id', $id)->get();
        $data['currency'] = Currency::get();
        return view('admin.plan.edit', $data);
    }

    public  function update($id, Request $request){
        $request->validate([
            'name' => 'required',

            'no_of_vcards' => 'required',
            'price' => 'required',
            'frequency' => 'required',
            'day' => 'required',
   
        ]
    );

        DB::beginTransaction();
        try {
            $plan                   = Plan::find($id);
            $plan->name	            = $request->name;
     
            $plan->no_of_vcards	    = $request->no_of_vcards;
          
            $plan->price	        = $request->price;
            $plan->frequency        = $request->frequency;
            $plan->day	            = $request->day;
            $plan->status	        = $request->status;
            $plan->digital_wallet   = $request->digital_wallet;
            $plan->self_branding    = $request->self_branding;
            $plan->analytics        = $request->analytics;
            $plan->order_number     = $request->order_number;

            $plan->save();

            PlanFeature::where('plan_id', $id)->delete();

            if ($request->has('feature_name')) {
                $featureNames = $request->input('feature_name');
              

                foreach ($featureNames as $index => $featureName) {
                    $feature = new PlanFeature();
                    $feature->plan_id = $plan->id;
                    $feature->feature_name = $featureName;
                 
                    $feature->save();
                }
            }

        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(('An unexpected error occured while updating plan'), 'Error', ["positionClass" => "toast-top-center"]);
            return back();
        }
        DB::commit();
        Toastr::success(trans('Plan has been updated successfully !'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.plan.index');
    }

    public function delete($id){
        Plan::find($id)->delete();
        Toastr::success(trans('Plan Deleted Successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->back();
    }
}
