<?php

namespace App\Http\Controllers;

use App\Models\ProductColors;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Products;
use App\Models\Setting;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        // Get product details from request
        $productId = $request->product_id;
        $colorId = $request->color_id;
        $color = $request->color; // Color selected
        $quantity = $request->qty; // Quantity selected
        $price = $request->price; // Price (could be base or color-specific)
        
        // Get the current cart and cart ID tracker
        $cart = session()->get('cart', []);
        $cartId = session()->get('cart_id', 0); // Get last used cart_id (defaults to 0)
    
        // Increment cart ID
        $cartId++;
    
        // Prepare product data
        $productData = [
            'cart_id' => $cartId,
            'product_id' => $productId,
            'color_id' => $colorId,
            'color' => $color,
            'quantity' => $quantity,
            'price' => $price,
        ];
    
        // Store product data in session
        $cart[] = $productData;
        session()->put('cart', $cart);
        session()->put('cart_id', $cartId); // Save the updated cart_id
    
        // Toastr::success('Product Added to Cart.', 'Success', ["positionClass" => "toast-top-right"]);
    return redirect()->back()->with('success', 'Product Added to Cart.');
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
// dd($data['carts']);
        return view('frontend.checkout', $data);
    }

    public function updateQuantity(Request $request)
    {
        $cart = session()->get('cart', []);

        // Find the cart item by cart_id
        foreach ($cart as &$item) {
            if ($item['cart_id'] == $request->cart_id) {
                $item['quantity'] = $request->quantity; // Update quantity
                break;
            }
        }

        // Update session
        session()->put('cart', $cart);

        // Recalculate total price
        $totalPrice = array_reduce($cart, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        return response()->json([
            'status' => 'success',
            'message' => 'Cart updated successfully.',
            'total_price' => $totalPrice,
        ]);
    }


    public function delete(Request $request)
    {
        $cart = session()->get('cart', []);
    
        // Remove the item with the given product_id
        $cart = array_filter($cart, function ($item) use ($request) {
            return $item['cart_id'] != $request->cart_id;
        });
    
        session()->put('cart', $cart);
    
        // Recalculate total price
        $totalPrice = array_reduce($cart, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);
    
        return response()->json([
            'status' => 'success',
            'message' => 'Item removed from cart.',
            'cart_count' => count($cart),
            'total_price' => $totalPrice,
        ]);
    }
    
    

}
