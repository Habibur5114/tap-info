<?php

namespace App\Http\Controllers;


use App\Models\ProductColors;
use App\Models\Products;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Artisan;
use App\Models\Setting;

class ShopController extends Controller
{

  

 
    public function shop()
    {
        $settings = Setting::first();
        $data['title']          = __('main.shop');
        $data['og_title']       = 'Shop | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image']       = $settings->site_logo;
        $data['meta_keywords']  = $settings->seo_keywords;
        $data['products']  = Products::where('status', 1)
                            ->whereHas('colors', function ($query) {
                                $query->where('status', 1);
                            })
                            ->with(['colors' => function ($query) {
                                $query->where('status', 1)->orderBy('order_id','asc');
                            }])
                            ->orderBy('order_id','asc')->get();
        return view('frontend.shop', $data);
    }

    public function shopDetails($slug = null){
        
        if (!$slug) {
            abort(404); // Handle missing slug
        }        $settings = Setting::first();
        $data['product'] = Products::where('slug', $slug)->first();
        $data['title']          = __('main.shop');
        $data['og_title']       = 'Shop | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image']       = $settings->site_logo;
        $data['meta_keywords']  = $settings->seo_keywords;
        return view('frontend.shop_details', $data);
    }

}
