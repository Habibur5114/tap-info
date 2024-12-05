<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\ProductColors;
use App\Models\Products;
use App\Models\Setting;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Session;
use Stripe;
use Illuminate\Support\Facades\DB;
use Stripe\Charge;

class CheckoutController extends Controller
{
    public function checkout()
    {
        $settings = Setting::first();
        $data['title']          = __('main.checkout');
        $data['og_title']       = 'Checkout | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image']       = $settings->site_logo;
        $data['meta_keywords']  = $settings->seo_keywords; 
        $data['shipping_cost']  = $settings->default_shipping_cost; 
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

        return view("frontend.checkouts",$data);
    }

    public function storeOrder(Request $request)
    {
        // Validate the input data
        $validatedData = $request->validate([
            'shipping_fname' => 'required|string|max:30',
            'shipping_lname' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:500',
            'shipping_country' => 'required',
            'shipping_city' => 'nullable',
            'shipping_postcode' => 'required|string|max:20',
            'shipping_phone' => 'required|string|regex:/^[0-9]{6,15}$/',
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
                return $this->storeOrderInDatabase($request);
            
            default:
                return redirect()->back()->with('error', 'Invalid payment method selected.');
        }
    }


    private function processStripePayment(Request $request)
    {
        try {

            $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
            $response = $stripe->checkout->sessions->create([
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'USD',
                            'product_data' => [
                                'price_id' => $request->product_id,
                            ],
                            'unit_amount' => $request->grand_total_price * 100,
                        ],
                        'quantity' => $request->quantity,
                    ],
                ],
                'mode' => 'payment',
                'success_url' => route('payment.success').'session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('cancel'),
            ]);
            dd($response);
    
            // if ($charge->status === 'succeeded') {
            //     Session::flash('success', 'Payment successful!');
            //     return $this->storeOrderInDatabase($request);
            // } else {
            //     return redirect()->route('payment.failed')->with('error', 'Stripe payment failed.');
            // }
        } catch (\Exception $e) {
            dd($e);
            \Log::error('Stripe Payment Error: ' . $e->getMessage());
            return redirect()->route('payment.failed')->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }
    
    
    

    
    private function processPayPalPayment(Request $request)
    {
        dd('paypal');
        // Your PayPal integration code here
        // After successful payment, redirect back with success

        if ($paymentSuccess) {
            return $this->storeOrderInDatabase($request);
        }

        // Handle payment failure
        return redirect()->route('payment.failed')->with('error', 'PayPal payment failed.');
    }


    private function storeOrderInDatabase(Request $request)
    {
        dd($request->all());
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
            // if($order->payment_method == 'dob') {
            //     $order->payment_status = 0;
            // }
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

            // Clear cart session
            session()->forget('cart');
            return redirect()->route('payment.success')->with('success', 'Order placed successfully!');
            
        } catch (\Exception $e) {
            dd($e);
            return redirect()->route('payment.failed')->with('error', 'Order creation failed. Please try again.');
        }
    }


    
    

    
}
