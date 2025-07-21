<?php


namespace App\Http\Controllers\Admin;

use App\Mail\PlanPurchaseMail;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserContacts;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Plan;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Mail;

class CustomerController extends Controller
{

    protected $customer;
    public $user;

    public function __construct(User $customer)
    {
        $this->customer = $customer;
        $this->middleware(function ($request, $next) {
            $this->user = Auth::guard('admin')->user();
            return $next($request);
        });
    }
    /**
     * Display a listing of the categories.
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (is_null($this->user) || !$this->user->can('admin.customer.index')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }
        $userData = User::with('userPlan', 'card');
        if (!empty($request->search)) {
            switch ($request->search) {
                case '2': // Paid
                    $userData->where('payment_status', '1');
                    break;
                case '3': // Free
                    $userData->where('payment_status', '0');
                    break;
                case '4': // Not Verified
                    $userData->where('email_verified_at', Null);
                    break;
                case '5': // Verified
                    $userData->whereNotNull('email_verified_at');
                    break;
                case '6': // Enable
                    $userData->where('status', '1');
                    break;
                case '7': // Disable
                    $userData->where('status', '!=','1');
                    break;
                default: // All or any other case
                    break;
            }
        }

        $data['title'] = __('main.customer_list');
        $data['rows'] = $userData->orderby('id', 'desc')->get();
        // dd(($data['rows']) );
        return view('admin.customer.index', compact('data'));
    }

    public function create()
    {
        if (is_null($this->user) || !$this->user->can('admin.customer.create')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }
        $data['title'] = __('main.create_customer');
        $data['roles'] = Role::orderBy('name', 'asc')->get();
        return view('admin.customer.create', compact('data'));
    }

    public function store(Request $request)
    {
        if (is_null($this->user) || !$this->user->can('admin.customer.store')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $this->validate($request, [
            'name' => 'required|max:100',
            'email' => 'required|unique:users,email,except,id',
            'password' => 'required|min:6',
            'phone' => 'required|unique:users,phone',
            'address' => 'nullable',
            'image' => 'nullable',
            'status' => 'required',
        ]);

        $imageName = null;
        DB::beginTransaction();
        try {

            // $max_code = User::max('user_code');
            // $user_code = $max_code ? $max_code + 1 : 1001;
            $paln = Plan::where('is_default', '1')->first();
            if ($paln == '') {
                return false;
            }
            $day = $paln->day;
            $currentDate = Carbon::now()->addDays($day);


            $customer = new User();
            $customer->name = $request->name;
            $customer->last_name = $request->last_name;
            $customer->email = $request->email;
            $customer->password = Hash::make($request->password);
            $customer->phone = $request->phone;
            $customer->dial_code = $request->dial_code;
            $customer->country_code = $request->country_code;
            $customer->image = $imageName;
            $customer->address = $request->address;
            $customer->status = $request->status;
            $customer->email_verified_at = now();
            // $customer->user_code     = $user_code;
            // $customer->username       = rand();
            // $customer->current_pan_id = $paln->id;
            // $customer->current_pan_name = $paln->name;
            // $customer->current_pan_valid_date = $currentDate->format('Y-m-d');


            if ($request->hasFile('image')) {

                // Upload and save the new image
                $image = $request->file('image');
                $base_name = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name = explode(' ', $base_name);
                $base_name = implode('-', $base_name);
                $base_name = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $file_path = 'uploads/UserInfo';
                $image->move(public_path($file_path), $image_name);
                $customer->image = $file_path . '/' . $image_name;

            }
            $customer->save();
        } catch (\Exception $e) {
            DB::rollback();
            dd($e);
            Toastr::error(__('main.create_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer.index');
        }
        DB::commit();
        Toastr::success(__('main.user_created'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.customer.index');
    }

    public function edit($id)
    {

        if (is_null($this->user) || !$this->user->can('admin.customer.edit')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }
        $data['title'] = __('main.customer_edit');
        $data['user'] = User::find($id);
        $data['role'] = Role::orderBy('name', 'asc')->get();
        return view('admin.customer.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        if (is_null($this->user) || !$this->user->can('admin.customer.update')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }
        $customer = User::find($id);
        DB::beginTransaction();
        try {
            $this->validate($request, [
                'name' => 'required|max:100',
                'email' => 'required|unique:users,email,' . $customer->id,
                'phone' => 'required',
                'address' => 'nullable',
                'image' => 'nullable',
                'status' => 'required',
            ]);

            $customer->name = $request->name;
            $customer->last_name = $request->last_name;
            $customer->email = $request->email;
            $customer->phone = $request->phone;
            $customer->dial_code = $request->dial_code;
            $customer->country_code = $request->country_code;
            $customer->address = $request->address;
            $customer->status = $request->status;

            if ($request->hasFile('image')) {

                // Delete the existing image file if it exists
                if (File::exists(public_path($customer->image))) {
                    File::delete(public_path($customer->image));
                }

                // Upload and save the new image
                $image = $request->file('image');
                $base_name = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name = explode(' ', $base_name);
                $base_name = implode('-', $base_name);
                $base_name = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $file_path = 'uploads/UserInfo';
                $image->move(public_path($file_path), $image_name);
                $customer->image = $file_path . '/' . $image_name;

            }
            $customer->save();

        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            Toastr::error(__('main.update_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer.index');
        }
        DB::commit();
        Toastr::success(__('main.customer_update'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.customer.index');
    }

    public function updatePassword(Request $request)
    {
        if (is_null($this->user) || !$this->user->can('admin.customer.update')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }
        $user = User::find($request->user_id);
        DB::beginTransaction();
        try {
            $this->validate($request, [
                'password' => 'required|min:6',
            ]);
            $user->password = Hash::make($request->password);
            $user->save();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.password_change_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        DB::commit();
        Toastr::success(__('main.password_change_mesage'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }


    public function delete($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.customer.delete')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        DB::beginTransaction();
        try {
            $customer = User::find($id);
            if($customer->id == 1){
                Toastr::warning(__('Testing customer not possible to delete'), 'Warning', ["positionClass" => "toast-top-center"]);
                return redirect()->route('admin.customer.index');
            }
            $cards = $customer->card;
            $transactions = $customer->transactions;
            $orders = $customer->orders;
            // $ordersDetails = $orders->orderDetails;
            $transactions = $customer->transactions;
            // dd($user);

            if ($cards->isNotEmpty()) {
                foreach ($cards as $card) {
                    if (File::exists($card->profile_image)) {
                        File::delete($card->profile_image);
                    }
                    if (File::exists($card->cover_image)) {
                        File::delete($card->cover_image);
                    }
                    $card->vcardSocials()->delete();
                    $card->vcardQr()->delete();
                    $card->businessHour()->delete();
                    $card->views()->delete();
                    $card->contactSaves()->delete();
                    $card->inquiries()->delete();
                    $card->delete();
                }
            }

            if ($transactions->isNotEmpty()) {
                foreach ($transactions as $transaction) {
                    $transaction->delete();
                }
            }

            if ($orders->isNotEmpty()) {
                foreach ($orders as $order) {
                    $order->orderDetails()->delete();
                    $order->delete();
                }
            }

            // Delete Support Tickets, Details, and Files
            $supportTickets = $customer->supportTicket;
            if ($supportTickets->isNotEmpty()) {
                foreach ($supportTickets as $supportTicket) {
                    $supportTicket->delete();
                }
            }

            $supportDetails = $customer->supportDetails;
            if ($supportDetails->isNotEmpty()) {
                foreach ($supportDetails as $detail) {
                    $files = $detail->supportFiles;
                    if ($files->isNotEmpty()) {
                        foreach ($files as $file) {
                            if (File::exists($file->path)) {
                                File::delete($file->path); // Assuming `path` stores the file location
                            }
                            $file->delete();
                        }
                    }
                    $detail->delete();
                }
            }

            if (File::exists('assets/images/customer/' . $customer->image)) {
                File::delete('assets/images/customer/' . $customer->image);
            }
            $customer->delete();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer.index');
        }
        DB::commit();
        Toastr::success(__('main.delete_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.customer.index');
    }

    public function view($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.customer.edit')) {
            abort(403, 'Sorry!! You are Unauthorized.');
        }
        $data['title'] = __('main.customer_view');
        $data['user'] = User::with('userPlan', 'card')->find($id);
        $data['cards'] = Card::where('user_id', $id)->withCount('analytics')->orderBy('id', 'desc')->get();
        return view('admin.customer.view', compact('data'));
    }

    public function userContact($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.customer.edit')) {
            abort(403, 'Sorry!! You are Unauthorized.');
        }
        $data['title'] = __('main.user_contacts');
        $data['user'] = User::find($id);
        $data['rows'] = UserContacts::where('user_id', $id)->orderBy('id', 'desc')->get();
        return view('admin.customer.user_contact', compact('data'));
    }

    public function userContactDelete($id)
    {
        $contact = UserContacts::findOrFail($id);

        if ($contact) {
            $contact->delete(); // Delete the contact
            Toastr::success(trans('Contact deleted successfully.'));
            return redirect()->back();
        }
        // Redirect back with a success message
        Toastr::error(trans('Contact not found.'));
        return redirect()->back();
    }

    public function fetchSubscriptionModal($id)
    {
        $user = User::with('userPlan')->findOrFail($id);
        $plans = Plan::where('status', '1')->get();
        // dd($plans);

        $html = view('admin.customer.subscriprion', compact('user', 'plans'))->render();

        return response()->json(['html' => $html]);
    }

    public function assignPricing(Request $request)
    {

        $this->validate($request, [
            'plan_id' => 'exists:plans,id',
        ]);
        // dd($request->all());
        DB::beginTransaction();
        try {
            $plan = Plan::find($request->plan_id);

            $user = User::findOrFail($request->user_id);
            $user->current_pan_id = $request->plan_id;
            $user->current_pan_name = $plan->name;
            $user->current_pan_start_date = now()->format('Y-m-d');
            $user->current_pan_valid_date = date('Y-m-d', strtotime('+' . $request->plan_duration . ' days'));
            $user->card_limit = $plan->no_of_vcards;
            $user->digital_wallet = $plan->digital_wallet;
            $user->self_branding = $plan->self_branding;
            $user->analytics = $plan->analytics;
            $user->status = 1;
            $user->save();

            if ($request->has('deduct_price') && $request->plan_price != null) {
                $trnx = new Transaction();
                // $trnx->transaction_id = $response['id'];
                $trnx->transaction_number = bin2hex(random_bytes(7));
                $trnx->user_id = $request->user_id;
                $trnx->plan_id = $request->plan_id;
                $trnx->amount = $request->plan_price;
                $trnx->pay_date = now()->format('Y-m-d');
                $trnx->payment_method = 'cash';
                $trnx->currency = getCurrencySymbol();
                // $trnx->details = $details;
                $trnx->status = '1';
                $trnx->card_limit = $plan->no_of_vcards;
                $trnx->digital_wallet = $plan->digital_wallet;
                $trnx->self_branding = $plan->self_branding;
                $trnx->analytics = $plan->analytics;
                $trnx->save();


                $mailData = [
                    'title' => 'Plan Purchase Succesfully for' . ' ' . $plan->title,
                    'data' => [
                        'plan_name' => $plan->name,
                        'currency' => getCurrencySymbol(),
                        'plan_price' => $plan->price,
                        'plan_duration' => $plan->day,
                        'expired_date' => $user->current_pan_valid_date,
                        'user_name' => $user->name,
                        'user_email' => $user->email,
                        // 'details' => route('user.dashboard.viewInvoice',  $trnx->transaction_id ),
                    ]
                ];
                Mail::to($user->email)->send(new PlanPurchaseMail($mailData));
            }

        } catch (\Throwable $th) {
            dd($th);
            //throw $th;
            DB::rollback();
            Toastr::error(__('main.subscription_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer.index');
        }
        DB::commit();
        Toastr::success(__('main.subscription_success'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.customer.index');
    }

    public function authAs(Request $request, $id)
    {
        $user_details = User::find($id);
        // dd($user_details);
        if (isset($user_details)) {
            Auth::guard('user')->loginUsingId($user_details->id);
            return redirect()->route('user.dashboard');
        } else {
            Toastr::error(trans('This customer account is currently inactive'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer.index');
        }
    }

}
