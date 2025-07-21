<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Plan;
use App\Models\Admin;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\BusinessCard;
use Illuminate\Http\Request;
use App\Models\BusinessField;
use App\Mail\SendEmailInvoice;
use App\Actions\User\UpdateUser;
use App\Actions\User\CreateUser;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    // All Users
    public function index(Request $request)
    {


        $data['title'] = 'main.Admin List';
        $data['rows'] = Admin::orderBy('name','asc')->latest()->where('id','!=','1')->get();
        $data['roles'] = Role::latest()->get();
        return view('admin.users.index', $data);
    }


    public function create(Request $request)
    {
        // $settings = Setting::where('status', 1)->first();
        $config = DB::table('config')->get();
        $roles = Role::latest()->get();
        return view('admin.users.create', compact('config', 'roles'));
    }


    public function store(Admin $user, StoreUserRequest $request)
    {

        DB::beginTransaction();
        try {
        CreateUser::create($request);
        Toastr::success(trans('Admin created Successfully!'), 'Success', ["positionClass" => "toast-top-right"]);
        } catch (\Throwable $th) {
        
        Toastr::error(trans('An unexpected error occured while creating an Admin'), 'Error', ["positionClass" => "toast-top-right"]);
        DB::rollBack();
        return back();
        }

        DB::commit();
        return redirect()->route('admin.admins.index');
    }

    public function edit($id)
    {
        $user = Admin::find($id);

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => Role::latest()->get()
        ]);
    }

    public function passwordEdit($id)
    {
        $user = Admin::find($id);

        return view('admin.users.password', [
            'user' => $user,
        ]);
    }

    public function passwordUpdate($id, Request $request)
    {
        // if (is_null($this->user) || !$this->user->can('admin.edit')) {
        //     abort(403, 'Sorry !! You are Unauthorized to update users.');
        // }
        $this->validate($request, [

            'password'          => 'required|min:6',
            'confirm_password'  => 'required|same:password',
        ]);

        DB::beginTransaction();
        try {
            $user = Admin::find($id);

            if ($request->password) {
                $user->password = bcrypt($request->password);
            }
            $user->save();
            Toastr::success(trans('Admin password updated Successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        } catch (\Throwable $th) {
            // dd($th);
            Toastr::error(trans('An unexpected error occured while updating an Admin password'), 'Error', ["positionClass" => "toast-top-right"]);
            DB::rollBack();
            return back();
        }

        DB::commit();
        return redirect()->route('admin.admins.index');
    }

    public function update($id, UpdateUserRequest $request)
    {
        // if (is_null($this->user) || !$this->user->can('admin.edit')) {
        //     abort(403, 'Sorry !! You are Unauthorized to update users.');
        // }

        DB::beginTransaction();
        try {
            $user = Admin::find($id);
            UpdateUser::update($request, $user);
            Toastr::success(trans('Admin updated Successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        } catch (\Throwable $th) {
            // dd($th);
            Toastr::error(trans('An unexpected error occured while updating an Admin'), 'Error', ["positionClass" => "toast-top-right"]);
            DB::rollBack();
            return back();
        }

        DB::commit();
        return redirect()->route('admin.admins.index');
    }





}
