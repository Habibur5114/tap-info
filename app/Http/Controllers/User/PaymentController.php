<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\PlanPurchaseMail;
use App\Models\Plan;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Http\Request;

class PaymentController extends Controller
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
    // Process payment
    public function processPayment(Request $request)
    {
        $paymentMethod = $request->input('paymentMethod');
        if ($paymentMethod === 'paypal') {
            return $this->processPayPalPayment($request);
        } elseif ($paymentMethod === 'stripe') {
            return $this->processStripePayment($request);
        }
    }

    // PayPal payment processing
    public function processPayPalPayment(Request $request)
    {
        $plan_id = $request->plan_id;
        $plan = Plan::find($plan_id);

        if (!$plan) {
            Toastr::error('Plan not found.', 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->route('user.subscription');
        }

        $plan_name = $plan->name;
        $plan_price = $plan->price;
        $plan_duration = $plan->day;
        $plan_vcard_no  = $plan->no_of_vcards;
        $plan_digital_wallet = $plan->digital_wallet;
        $plan_self_branding = $plan->self_branding;
        $plan_analytics = $plan->analytics;

        $user_id = auth()->user()->id;

        // Set PayPal credentials
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();

        // Create PayPal order
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('user.payment.paypalSuccess', [
                    'plan_id' => $plan_id,
                ]),
                "cancel_url" => route('user.payment.cancel'),
            ],
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $plan_price,
                    ],
                    "description" => $plan_name,
                    "reference_id" => json_encode([
                        "user_id" => $user_id,
                        "plan_id" => $plan_id,
                    ]),
                ]
            ]
        ]);

        // Handle response
        if (isset($response['id']) && $response['id'] != null) {
            // Redirect to the PayPal approval URL
            foreach ($response['links'] as $links) {
                if ($links['rel'] === 'approve') {
                    return redirect()->away($links['href']);
                }
            }

            Toastr::error(__('main.failed_to_retrieve_payment_approval_link'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->route('user.allPlan');
        } else {
            Toastr::error(__('main.something_went_wrong_with_the_PayPal_payment'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->route('user.subscription');
        }
    }


    // Stripe payment processing
    public function processStripePayment($request)
    {
        $config = DB::table('config')->select('config_value')->whereIn('id', ['10', '11'])->get()->pluck('config_value');
        $stripe     = new \Stripe\StripeClient($config[1]);
        $plan_id = $request->plan_id;
        $plan = Plan::find($plan_id);
        // dd($plan);
        $plan_name = $plan->name;
        $plan_price = $plan->price;
        $plan_duration = $plan->day;
        $user_id = auth()->user()->id;
        $amountInCents = intval($plan_price * 100);
        $response = $stripe->checkout->sessions->create([
            'line_items' => [[
                'price_data' => [
                    'currency' => 'USD',
                    'product_data' => [
                        'name' => $plan_name, // You might want to dynamically set this
                    ],
                    'unit_amount' => $amountInCents,
                ],
                'quantity' => 1,
            ]],
            'metadata' => [
                'user_id' => $user_id,
                'plan_id' => $plan_id,
            ],
            'mode' => 'payment',
            'success_url' => route('user.payment.stripeSuccess') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('user.payment.cancel'),
        ]);

        if (isset($response->id) && $response->id != '') {
            return redirect($response->url);
        } else {
            return null;
        }
    }
    public function paypalSuccess(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($request['token']);
        // dd($response);
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {

            $referenceIdData = json_decode($response['purchase_units'][0]['reference_id'], true);
            $user_id = $referenceIdData['user_id'] ?? null;
            $plan_id = $referenceIdData['plan_id'] ?? null;

            $plan = Plan::find($plan_id);
            $trx_id = uniqid();
            $details = json_encode([
                'payer' => [
                    'name' => $response['payer']['name']['given_name'] . ' ' . $response['payer']['name']['surname'],
                    'email' => $response['payer']['email_address'],
                    'payer_id' => $response['payer']['payer_id'],
                    'country' => $response['payer']['address']['country_code']
                ],
                'shipping' => [
                    'full_name' => $response['purchase_units'][0]['shipping']['name']['full_name'],
                    'address_line_1' => $response['purchase_units'][0]['shipping']['address']['address_line_1'],
                    'city' => $response['purchase_units'][0]['shipping']['address']['admin_area_2'],
                    'state' => $response['purchase_units'][0]['shipping']['address']['admin_area_1'],
                    'postal_code' => $response['purchase_units'][0]['shipping']['address']['postal_code'],
                    'country' => $response['purchase_units'][0]['shipping']['address']['country_code']
                ],
                'payment_gateway' => 'PayPal',
                'capture_id' => $response['purchase_units'][0]['payments']['captures'][0]['id'],
                'order_id' => $response['id'],
                'status' => $response['status']
            ]);


                $user = User::find($user_id);
                $user->current_pan_id          = $plan_id;
                $user->current_pan_name        = $plan->name;
                $user->current_pan_start_date  = now()->format('Y-m-d');
                $user->current_pan_valid_date  = date('Y-m-d', strtotime('+' . $plan->day . ' days'));
                $user->card_limit              = $plan->no_of_vcards;
                $user->digital_wallet          = $plan->digital_wallet;
                $user->self_branding           = $plan->self_branding;
                $user->analytics               = $plan->analytics;
                $user->payment_status          = '1';
                $user->status                  = '1';
                $user->save();

                $trnx                      = new Transaction();
                $trnx->transaction_id      = $response['id'];
                $trnx->transaction_number  = $trx_id;
                $trnx->user_id             = $user_id;
                $trnx->plan_id             = $plan_id;
                $trnx->amount              = $plan->price;
                $trnx->pay_date            = now()->format('Y-m-d');
                $trnx->payment_method      = 'paypal';
                $trnx->currency            = '$';
                $trnx->details             = $details;
                $trnx->status              = '1';
                $trnx->card_limit          = $plan->no_of_vcards;
                $trnx->digital_wallet      = $plan->digital_wallet;
                $trnx->self_branding       = $plan->self_branding;
                $trnx->analytics           = $plan->analytics;
                $trnx->save();

                $mailData = [
                    'title' => 'Plan Purchase Succesfully for' . ' ' . $plan->title  ,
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


            Toastr::success(__('main.payment_success'));
            return redirect()->route('user.subscription');
        } else {
            Toastr::error(__('main.payment_error'));
            return redirect()->route('user.subscription');

        }
    }


    public function stripeSuccess(Request $request)
    {
        $config = DB::table('config')->select('config_value')->whereIn('id', ['10', '11'])->get()->pluck('config_value');
        if ($request->session_id) {
            // Initialize Stripe client with secret key
            $stripe = new \Stripe\StripeClient($config[1]);

            // Retrieve the session details from Stripe
            $response = $stripe->checkout->sessions->retrieve($request->session_id);
            $created_at = date('Y-m-d H:i:s', $response['created']);
            $expires_at = date('Y-m-d H:i:s', $response['expires_at']);
            $user_id = $response->metadata->user_id;
            $trx_id = uniqid();
            $plan_id = $response->metadata->plan_id;
            $plan = Plan::find($plan_id);
            $details = json_encode([
                'session_id' => $response['id'],
                'amount_subtotal' => $response['amount_subtotal'],
                'amount_total' => $response['amount_total'],
                'currency' => $response['currency'],
                'payment_status' => $response['payment_status'],
                'payment_intent' => $response['payment_intent'],
                'cancel_url' => $response['cancel_url'],
                'success_url' => $response['success_url'],
                'created_at' => $created_at,
                'expires_at' => $expires_at,
                'mode' => $response['mode'],
                'livemode' => $response['livemode'],
                'metadata' => $response['metadata']->toArray()
            ]);


            if ($response && $response->id) {
                $user                          = User::find($user_id);
                $user->current_pan_id          = $plan_id;
                $user->current_pan_name        = $plan->name;
                $user->current_pan_start_date  = now()->format('Y-m-d');
                $user->current_pan_valid_date  = date('Y-m-d', strtotime('+' . $plan->day . ' days'));
                $user->card_limit              = $plan->no_of_vcards;
                $user->digital_wallet          = $plan->digital_wallet;
                $user->self_branding           = $plan->self_branding;
                $user->analytics               = $plan->analytics;
                $user->payment_status          = '1';
                $user->status                  = '1';
                $user->save();

                $trnx                      = new Transaction();
                $trnx->transaction_id      = $response['id'];
                $trnx->transaction_number  = $trx_id;
                $trnx->user_id             = $user_id;
                $trnx->plan_id             = $plan_id;
                $trnx->amount              = $plan->price;
                $trnx->pay_date            = now()->format('Y-m-d');
                $trnx->payment_method      = 'stripe';
                $trnx->currency            = '$';
                $trnx->details             = $details;
                $trnx->status              = '1';
                $trnx->card_limit          = $plan->no_of_vcards;
                $trnx->digital_wallet      = $plan->digital_wallet;
                $trnx->self_branding       = $plan->self_branding;
                $trnx->analytics           = $plan->analytics;
                $trnx->save();


                $mailData = [
                    'title' => 'Plan Purchase Succesfully for' . ' ' . $plan->title  ,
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

                // Success message and redirect
                Toastr::success(__('main.payment_success'));
                return redirect()->route('user.subscription');
            } else {
                // Handle case where session retrieval fails
                Toastr::error(__('main.payment_error'));
                return redirect()->route('user.subscription');
            }
        } else {
            // Handle case where session_id is missing
            Toastr::error(__('main.payment_invalid_session'));
            return redirect()->route('user.subscription');
        }
    }

    public function paymentCancel()
    {
        Toastr::error(__('main.payment_cancel_message'));
        return redirect()->route('user.subscription');
    }
}
