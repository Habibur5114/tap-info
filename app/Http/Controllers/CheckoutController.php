<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\ProductColors;
use App\Models\Products;
use App\Models\Setting;
use Illuminate\Http\Request;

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
        // $validatedData = $request->validate([
        //     'shipping_fname' => 'required|string|max:255',
        //     'shipping_lname' => 'required|string|max:255',
        //     'shipping_address' => 'required|string|max:500',
        //     'shipping_country' => 'required|string|exists:countries,name',
        //     'shipping_city' => 'required|string|max:255',
        //     'shipping_postcode' => 'required|string|max:20',
        //     'shipping_phone' => 'required|string|regex:/^[0-9]{6,15}$/',
        //     'payment-method' => 'required|string|in:paypal,stripe,cod',
        //     'type' => 'required|integer|in:1,2',
        //     'order_date' => 'required|date|before_or_equal:now',
        //     'user_id' => 'required|integer|exists:users,id',
        //     'quantity' => 'required|integer|min:1',
        //     'total_price' => 'required|numeric|min:0',
        //     'grand_total_price' => 'required|numeric|min:0|gte:total_price',
        // ]);
    
        $order = new Order;
        $order->order_number = 1000;
        $order->user_id = $request->user_id;
        $order->quantity = $request->quantity;
        $order->total_price = $request->total_price;
        $order->grand_total = $request->grand_total_price;
        $order->order_date = $request->order_date;
        $order->payment_method = $request->payment_method;
        $order->type = $request->type;
        $order->save();

        $orderDetails = $request->order_details; // Assuming this is an array of order details

        if (is_array($orderDetails)) {
            foreach ($orderDetails as $detail) {
                $orderDetail = new OrderDetail();
                $orderDetail->order_id = $order->id; // Associate with the created order
                $orderDetail->product_id = $detail['product_id'];
                $orderDetail->product_name = $detail['product_name'];
                $orderDetail->product_color_id = $detail['product_color_id'];
                $orderDetail->product_color_name = $detail['product_color_name'];
                $orderDetail->quantity = $detail['quantity'];
                $orderDetail->line_price = $detail['line_price'];
                $orderDetail->total_price = $detail['total_price'];
                $orderDetail->save();
            }
        }
        
    
        return redirect()->back()->with('success','Order Created Successfullly.');
    }
    
}
