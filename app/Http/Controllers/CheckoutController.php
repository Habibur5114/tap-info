<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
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
        return view("frontend.checkouts",$data);
    }
}
