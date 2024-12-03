<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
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
}
