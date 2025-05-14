<?php

namespace App\Http\Controllers;

use App\Mail\ProductPurchaseMail;
use App\Models\Admin;
use App\Models\City;
use App\Models\Country;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\ProductColors;
use App\Models\Products;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Session;
use Stripe;
use Illuminate\Support\Facades\DB;
use Stripe\Charge;
use Srmklive\PayPal\Services\PayPal as PayPalClient;


class CheckoutController extends Controller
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

    public function checkout()
    {
        $settings = Setting::first();
        $data['title']          = __('main.checkout');
        $data['og_title']       = 'Checkout | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image']       = $settings->site_logo;
        $data['meta_keywords']  = $settings->seo_keywords;
        $data['shipping_cost']  = $settings->default_shipping_cost;
        $data['default_payment_fee']  = $settings->default_payment_fee;
        $data['default_vat']  = $settings->default_vat;
        $data['countries']  = Country::get();
        $data['cities']  = City::get();

        $cart = session()->get('cart', []);

        // Fetch the color information and add it to the cart items
        foreach ($cart as &$item) {
            if (isset($item['product_id'])) {
                $product = Products::find($item['product_id']); // Fetch product by ID
                $item['product'] = $product ? $product->toArray() : null; // Ensure it's in array format
            }
            if (isset($item['color_id'])) {
                $color = ProductColors::find($item['color_id']); // Fetch color by ID
                $item['color'] = $color ? $color->toArray() : null; // Ensure it's in array format
            }
        }


        $data['carts'] = collect($cart);

        return view("frontend.checkouts", $data);
    }

    public $cities;

    public function getCityByCountry(Request $request)
    {
        $countryId = $request->input('id');
        $this->cities = City::where('country_id', $countryId)->get();
        return response()->json($this->cities);
    }

    public function processOrderMethods(Request $request)
    {
        // Validate the input data
        $validatedData = $request->validate([
            'shipping_fname' => 'required|string|max:30',
            'shipping_lname' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:500',
            'shipping_country' => 'required',
            'shipping_city' => 'nullable',
            'shipping_postcode' => 'required|string|max:20',
            'shipping_phone' => 'required|string|max:15',
            'payment_method' => 'required|string|in:paypal,stripe,cod',
            'type' => 'required|integer|in:1,2',
            'order_date' => 'required|date',
            'user_id' => 'required|integer|exists:users,id',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'grand_total_price' => 'required|numeric|min:0',
        ]);



        // Proceed payment based on selected method
        switch ($request->payment_method) {
            case 'paypal':
                return $this->processPayPalPayment($request);

            case 'stripe':
                return $this->processStripePayment($request);

            case 'cod':
                // For COD, we skip external payment processing and directly store the order
                return $this->processCod($request);

            default:
                return redirect()->back()->with('error', 'Invalid payment method selected.');
        }
    }

    private function processPayPalPayment(Request $request)
    {
        // dd($request->all());
        $name = $request->shipping_fname . $request->shipping_lname;
        $amount = $request->grand_total_price;

        // Set PayPal credentials
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();

        // Create PayPal order
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('paypalSuccess'),
                "cancel_url" => route('cancel'),
            ],
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $amount,
                    ],
                    "description" => $name,
                    "reference_id" => json_encode([
                        'user_id' => $request->user_id,
                    ]),
                ]
            ]
        ]);

        // Handle response
        if (isset($response['id']) && $response['id'] != null) {

             // Store all request data in session
            $requestData = $request->all();
            $orderInfos = session()->get('orderInfos',[]);
            $orders = session()->put('orderInfos', $requestData);

            // Redirect to the PayPal approval URL
            foreach ($response['links'] as $links) {
                if ($links['rel'] === 'approve') {
                    return redirect()->away($links['href']);
                }
            }

            Toastr::error(__('main.failed_to_retrieve_payment_approval_link'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->route('frontend.checkout');
        } else {

            Toastr::error(__('main.something_went_wrong_with_the_PayPal_payment'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->route('frontend.checkout');
        }
    }

    public function paypalSuccess(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
        $response = $provider->capturePaymentOrder($request['token']);
        // dd($response);
        $amount = $response['purchase_units'][0]['payments']['captures'][0]['amount']['value'];
        $currency = $response['purchase_units'][0]['payments']['captures'][0]['amount']['currency_code'];
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {

            $referenceIdData = json_decode($response['purchase_units'][0]['reference_id'], true);
            $user_id = $referenceIdData['user_id'] ?? null;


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

            $trnx                      = new Transaction();
            $trnx->transaction_id      = $response['id'];
            $trnx->transaction_number  = $trx_id;
            $trnx->user_id             = $user_id;
            $trnx->amount              = $amount;
            $trnx->pay_date            = now()->format('Y-m-d');
            $trnx->payment_method      = 'paypal';
            $trnx->currency            = $currency;
            $trnx->details             = $details;
            $trnx->status              = '1';
            $trnx->save();

            $orderInfos = session()->get('orderInfos', []);
            $requestObject = new Request($orderInfos);
            $requestObject['transaction_id'] = $trnx->id;

            $this->createOrderAndDetails($requestObject);

            Toastr::success(__('main.payment_success'));
            return redirect()->route('user.order.index');
        } else {
            Toastr::error(__('main.payment_error'));
            return redirect()->route('cancel');
        }
    }

    private function processCod(Request $request)
    {
        $this->createOrderAndDetails($request);

        return redirect()->route('user.order.index')->with('success', 'Order placed successfully!');
    }


    private function processStripePayment(Request $request)
    {

        try {
            $config = DB::table('config')->select('config_value')->whereIn('id', ['2', '10', '11'])->get()->pluck('config_value');
            // dd($config);

            $stripe = new \Stripe\StripeClient($config[2]);

            // Save full request data in a temporary storage (e.g., database)
            $user_id = auth()->user()->id;
            $tempDataId = uniqid(); // Unique ID for this payment
            \Cache::put("payment_request_{$tempDataId}", $request->all(), now()->addMinutes(30)); // Store for 30 minutes

            $response = $stripe->checkout->sessions->create([
                'line_items' => [[
                    'price_data' => [
                        'currency' => $config[0],
                        'product_data' => [
                            'name' => $request->shipping_fname . " " . $request->shipping_lname,
                        ],
                        'unit_amount' => $request->grand_total_price * 100,
                    ],
                    'quantity' => 1,
                ]],
                'metadata' => [
                'user_id' => $user_id,
                'temp_data_id' => $tempDataId, // Reference the saved request data
                 ],

                'mode' => 'payment',
                'success_url' => route('success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('cancel'),
            ]);
            // dd($response);

            if (isset($response->id) && $response->id != '') {

                return redirect($response->url);
            } else {
                return redirect()->route('cancel');
            }
        } catch (\Exception $e) {
            dd($e);
            // Handle errors and show a meaningful message
            return redirect()->route('frontend.checkout')->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }



    public function stripeSuccess(Request $request)
    {
        if (isset($request->session_id)) {
            // Initialize Stripe client with secret key
            $config = DB::table('config')->select('config_value')->whereIn('id', ['10', '11'])->get()->pluck('config_value');

            $stripe = new \Stripe\StripeClient($config[1]);

            // Retrieve the session details from Stripe
            $response = $stripe->checkout->sessions->retrieve($request->session_id);

            $user_id = $response->metadata->user_id;
            $amount = $response['amount_total'] / 100;
            $created_at = date('Y-m-d H:i:s', $response['created']);
            $expires_at = date('Y-m-d H:i:s', $response['expires_at']);
            $trx_id = uniqid();
            $details = json_encode([
                'session_id' => $response['id'],
                'amount_subtotal' => $response['amount_subtotal'] / 100,
                'amount_total' => $amount,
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

                $trnx                      = new Transaction();
                $trnx->transaction_id      = $response['payment_intent'];
                $trnx->transaction_number  = $trx_id;
                $trnx->user_id             = $user_id;
                $trnx->amount              = $amount;
                $trnx->pay_date            = now()->format('Y-m-d');
                $trnx->payment_method      = 'stripe';
                $trnx->currency            = $response['currency'];
                $trnx->details             = $details;
                $trnx->status              = '1';
                $trnx->save();

                
                 // Decode metadata
                 $metadata = $response['metadata'];
                 $tempDataId = $metadata['temp_data_id'];
                 $requestData = \Cache::get("payment_request_{$tempDataId}");
                 $requestData['transaction_id'] = $trnx->id;

                $this->createOrderAndDetails(new Request($requestData));


                // Success message and redirect
                Toastr::success(__('main.payment_success'));
                return redirect()->route('user.order.index');
            } else {

                // Handle case where session retrieval fails
                Toastr::error(__('main.payment_error'));
                return redirect()->route('frontend.checkout');
            }
        } else {
            // Handle case where session_id is missing
            Toastr::error(__('main.payment_invalid_session'));
            return redirect()->route('cancel');
        }
    }




    private function createOrderAndDetails(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            // Create the order in the database
            $order = new Order();
            $order->order_number = Order::generateOrderNumber(1000); // Generate order number
            $order->user_id = $request->user_id;
            $order->quantity = $request->quantity;
            $order->total_price = $request->total_price;
            $order->grand_total = $request->grand_total_price;
            $order->order_date = $request->order_date;
            $order->payment_method = $request->payment_method;
            $order->payment_fee = $request->payment_fee;
            $order->vat = $request->vat;

            if($request->payment_method === "cod"){
               $order->payment_status = 0 ;
               $order->status = 0 ;
            }else{
                $order->payment_status = 1 ;
                $order->status = 5 ;
                $order->transaction_id = $request->transaction_id;
            }

            $order->type = $request->type;
            $order->shipping_fname = $request->shipping_fname;
            $order->shipping_lname = $request->shipping_lname;
            $order->shipping_address = $request->shipping_address;
            $order->shipping_country = $request->shipping_country;
            $order->shipping_city = $request->shipping_city;
            $order->shipping_postcode = $request->shipping_postcode;
            $order->shipping_phone = $request->shipping_phone;
            $order->save();

            // Handle order details
            $orderDetails = $request->input('order_details', []);
            if (is_array($orderDetails)) {
                foreach ($orderDetails as $detail) {
                    $orderDetail = new OrderDetail();
                    $orderDetail->order_id = $order->id;
                    $orderDetail->product_id = $detail['product_id'] ?? null;
                    $orderDetail->product_name = $detail['product_name'] ?? '';
                    $orderDetail->product_color_id = $detail['product_color_id'] ?? null;
                    $orderDetail->product_color_name = $detail['product_color_name'] ?? '';
                    $orderDetail->quantity = $detail['quantity'] ?? 1;
                    $orderDetail->line_price = $detail['line_price'] ?? 0;
                    $orderDetail->total_price = $detail['total_price'] ?? 0;
                    $orderDetail->save();
                }
            }

            $adminEmail = Setting::first()->email;
            $user = User::find($request->user_id);
            $mailData = [
                'title' => 'Thank you for purchasing from us.',
                'data' => [
                    'user_email' => $user->email,
                    'invoice_id' => $order->order_number,
                ],
                'orderData' => $request->all(),
            ];

            Mail::to($user->email)->send(new ProductPurchaseMail($mailData));
            Mail::to($adminEmail)->send(new ProductPurchaseMail($mailData));

            // Send email to all admins

            // Clear cart session
            session()->forget('cart');
            session()->forget('orderInfos');

            DB::commit();

            // Return the created order for further use
            return $order;
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('cancel');
        }
    }

    public function cancel()
    {
        session()->forget('orderInfos');

        Toastr::error(__('main.payment_cancel_message'));
        return redirect()->route('frontend.checkout');
    }
}
