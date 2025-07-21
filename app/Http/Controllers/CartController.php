<?php

namespace App\Http\Controllers;

use App\Models\ProductColors;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Products;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $cart = session()->get('cart', []);

        // Check if the color_id exists in the cart
        foreach ($cart as $item) {
            if ($item['color_id'] == $request->color_id) {
                if ($item['product_id'] != $request->product_id) {
                    return response()->json(['error' => 'Something went wrong,please reload.'], 400);
                }else{
                    return response()->json(['error' => 'This item is already in your cart.'], 400);
                }
            }
        }

        $productId = $request->product_id;
        $colorId = $request->color_id;
        $quantity = $request->qty;
        $price = $request->price;

        // Increment cart ID
        $cartId = session()->get('cart_id', 0) + 1;

        // Prepare product data
        $productData = [
            'cart_id' => $cartId,
            'product_id' => $productId,
            'color_id' => $colorId,
            'quantity' => $quantity,
            'price' => $price,
        ];

        // Store product data in session
        $cart[] = $productData;
        session()->put('cart', $cart);
        session()->put('cart_id', $cartId);

        $cartCount = array_sum(array_column($cart, 'quantity'));

        return response()->json([
            'success' => 'Product added to cart.',
            'cart_count' => $cartCount
        ]);
    }


    public function showCart()
    {
        // session()->forget('cart');
        session(['previous_route_name' => Route::currentRouteName()]);

        $settings = Setting::first();
        $data['title']          = __('main.checkout');
        $data['og_title']       = 'Checkout | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image']       = $settings->site_logo;
        $data['meta_keywords']  = $settings->seo_keywords;
        $data['shipping_cost']  = $settings->default_shipping_cost;
        $data['default_payment_fee']  = $settings->default_payment_fee;
        $data['default_vat']  = $settings->default_vat;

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
        return view('frontend.cart', $data);
    }

    public function updateQuantity(Request $request)
    {
        $cart = session()->get('cart', []);

        foreach ($cart as &$item) {
            if ($item['cart_id'] == $request->cart_id) {
                $item['quantity'] = $request->quantity; // Update quantity
                break;
            }
        }

        session()->put('cart', $cart);

        $totalPrice = array_reduce($cart, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        $cartCount = array_sum(array_column($cart, 'quantity'));

        $defaultVat = Setting::first()->default_vat;
        $vatAmount = ($totalPrice * $defaultVat) / 100; // Calculate VAT

        return response()->json([
            'status' => 'success',
            'cart_count' => $cartCount,
            'message' => 'Cart updated successfully.',
            'total_price' => $totalPrice,
            'vat_amount' => $vatAmount,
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

        $cartCount = array_sum(array_column($cart, 'quantity'));

        $defaultVat = Setting::first()->default_vat;
        $vatAmount = ($totalPrice * $defaultVat) / 100; // Calculate VAT



        return response()->json([
            'status' => 'success',
            'message' => 'Item removed from cart.',
            'cart_count' => $cartCount,
            'total_price' => $totalPrice,
            'vat_amount' => $vatAmount,
            'vat_amount' => $vatAmount,
        ]);
    }



}
