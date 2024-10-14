<?php

namespace App\Http\Controllers;

use App\Mail\PlanPurchaseMail;
use App\Models\Plan;
use App\Models\Transaction;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalController extends Controller
{

    public function __construct()
    {
        $config = DB::table('config')->where('config_key', 'like', '%paypal%')->get();
        $mode = $config[0]->config_value;
        $paypal_client_id = $config[1]->config_value;
        $paypal_secret = $config[2]->config_value;
        config()->set('paypal.mode', $mode);
        if ($mode == 'sandbox') {
            config()->set('paypal.sandbox.client_id', $paypal_client_id);
            config()->set('paypal.sandbox.client_secret', $paypal_secret);

        } else {
            config()->set('paypal.live.client_id', $paypal_client_id);
            config()->set('paypal.live.client_secret', $paypal_secret);
        }
    }


    /**
     * create transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function createTransaction()
    {
        return view('transaction');
    }
    /**
     * process transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function processTransaction(Request $request)
    {
        $plan = Plan::find($request->planId);

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('user.successTransaction', [
                    // 'number' => $transaction->transaction_number,
                    'plan_id' => $plan->id,
                ]),
                "cancel_url" => route('user.cancelTransaction'),
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => 'EUR',
                        "value" => $plan->price,
                    ]
                ]
            ]
        ]);
        // dd($response);
        if (isset($response['id']) && $response['id'] != null) {

            session([
                'plan_id' => $plan->id,
                'plan_price' => $plan->price,
                'plan_name' => $plan->name,
                'plan_day' => $plan->day
            ]);

            // redirect to approve href
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }
            Toastr::error(trans($response['message'] ?? 'Something went wrong.'), trans('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()
                ->route('createTransaction');
            // ->with('error', 'Something went wrong.');
        } else {
            Toastr::error(trans($response['message'] ?? 'Something went wrong.'), trans('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()
                ->route('createTransaction');
            // ->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }
    /**
     * success transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function successTransaction(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($request['token']);
        // dd($response);
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {

            $plan_id = session('plan_id');
            $plan_price = session('plan_price');
            $plan_name = session('plan_name');
            $plan_day = session('plan_day');

            $transaction = new Transaction;
            $transaction->transaction_number = uniqid('trx_');
            $transaction->user_id = auth()->id();
            $transaction->plan_id = $plan_id;
            $transaction->amount = $plan_price;
            $transaction->currency = 'Euro';
            $transaction->status = '1';
            $transaction->pay_date = now();
            $transaction->transaction_id = $response['id'];
            $transaction->payment_method = 'PayPal';
            $transaction->save();


            $user = User::where('id', $transaction->user_id)->first();
            $user->current_pan_id = $plan_id;
            $user->current_pan_name = $plan_name;
            $user->current_pan_valid_date = Carbon::now()->addDay($plan_day);
            $user->update();


            // $mailData = [
            //     'title' => 'Your ' . $plan_name . ' Purchase Receipt and Details',
            //     'data' => [
            //         'plan_name' => $plan_name,
            //         'plan_day' => $plan_day,
            //         'plan_price' => $plan_price,
            //         'details' => route('user.transaction.index'),
            //     ]
            // ];

            // Mail::to($user->email)->send(new PlanPurchaseMail($mailData));

            Toastr::success(trans('Plan successfully upgraded.'), trans('Success'), ["positionClass" => "toast-top-right"]);

            session()->forget(['plan_id', 'plan_price', 'plan_name', 'plan_day']);
            return redirect()
                ->route('user.profile');
            // ->with('success', 'Transaction complete.');
        } else {
            Toastr::error(trans($response['message'] ?? 'Something went wrong.'), trans('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()
                ->route('user.cancelTransaction');
            // ->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }
    /**
     * cancel transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function cancelTransaction(Request $request)
    {
        session()->forget(['plan_id', 'plan_price', 'plan_name', 'plan_day']);

        Toastr::error(trans($response['message'] ?? 'Something went wrong.'), trans('Error'), ["positionClass" => "toast-top-right"]);
        return redirect()
            ->route('user.upgrade.plan');
        // ->with('error', $response['message'] ?? 'You have canceled the transaction.');
    }
}
