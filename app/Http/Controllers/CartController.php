<?php

namespace App\Http\Controllers;

use App\Models\ProductColors;
use App\Models\Setting;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        // Get product details from request
        $productId = $request->product_id;
        $colorId = $request->color_id;
        $color = $request->color;  // Color selected
        $quantity = $request->qty;  // Quantity selected
        $price = $request->price;  // Price (could be base or color specific)
        
        // Prepare product data
        $productData = [
            'product_id' => $productId,
            'color_id' => $colorId,
            'color' => $color,
            'quantity' => $quantity,
            'price' => $price,
        ];
    
        // Store product data in session
        session()->push('cart', $productData);  // 'cart' is the session key
    
        // Redirect back or to a cart page
        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function showCart()
    {
        $settings = Setting::first();
        $data['title']          = __('main.checkout');
        $data['og_title']       = 'Checkout | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image']       = $settings->site_logo;
        $data['meta_keywords']  = $settings->seo_keywords; 

        $cart = session()->get('cart', []);

        foreach ($cart as $item) {
            if (isset($item['color_id'])) {
                $item['color'] = ProductColors::find($item['color_id']); // Fetch color by ID
            }
        }
    
        $data['cart'] = $cart;
        dd($data['cart']);

        return view('frontend.checkout', $data);
    }
}
