<?php


namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Plan;
use App\Models\PlanFeature;
use App\Models\User;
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
            Toastr::error(__('main.plan_create_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return back();
        }
        DB::commit();
        Toastr::success(__('main.plan_create_success'), 'Success', ["positionClass" => "toast-top-right"]);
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
            Toastr::error(__('main.plan_update_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return back();
        }
        DB::commit();
        Toastr::success(__('main.plan_update_success'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.plan.index');
    }

    public  function view($id){
        $data['title'] = __('main.view_plan');
        $data['row'] = Plan::find($id);
        $data['features'] = PlanFeature::where('plan_id', $id)->get();
        $data['currency'] = Currency::get();
        return view('admin.plan.view', $data);
    }

    public function delete($id){
        DB::beginTransaction();
        try {

            // Check if any user is using this plan
            $usersUsingPlan = User::where('current_pan_id', $id)->exists();
            // dd($usersUsingPlan);
            if ($usersUsingPlan) {
                // If any user is using the plan, abort the deletion
                DB::rollback();
                Toastr::error(__('main.plan_already_exists'), 'Error', ["positionClass" => "toast-top-right"]);
                return redirect()->route('admin.plan.index');
            }
            $plan = Plan::find($id);
            $plan->features()->delete();
            $plan->delete();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.plan_delete_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->route('admin.plan.index');
        }
        DB::commit();
        Toastr::success(__('main.plan_delete_success'), 'success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('admin.plan.index');





        // Plan::find($id)->delete();
        // Toastr::success(trans('Plan Deleted Successfully!'), 'Success', ["positionClass" => "toast-top-right"]);
        // return redirect()->back();
    }
}
