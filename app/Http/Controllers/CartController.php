<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        dd($request->all());

        // Get product details from request
        $productId = $request->product_id;
        $color = $request->color;  // Color selected
        $quantity = $request->qty;  // Quantity selected
        $price = $request->price;  // Price (could be base or color specific)
        
        // Prepare product data
        $productData = [
            'product_id' => $productId,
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
        $cart = session()->get('cart', []);
        dd($cart);
        // return view('cart.index', compact('cart'));
    }
}
