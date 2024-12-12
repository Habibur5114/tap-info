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

  

 
    public function shop($category=null,$slug=null)
    {

        if(!empty($category) && !empty($slug)){

        $settings = Setting::first();
        $product = Products::with('colorsActive')->where('slug', $slug)->first();
        $data['title']          = $product->name;
        $data['og_title']       = $product->name;
        $data['og_description'] = $product->name;
        $data['og_image']       = $product->colorsActive[0]->image ?? '';
        $data['meta_keywords']  = $settings->seo_keywords;
        $data['compatibility']  = $settings->compatibility;
        $data['shipping_and_return']  = $settings->shipping_and_return;

        $data['product'] = $product;
        return view('frontend.shop_details', $data);

        }else{

            $settings = Setting::first();
            $data['title']          = __('main.shop');
            $data['og_title']       = 'Shop | TaponLink';
            $data['og_description'] = $settings->seo_meta_description;
            $data['og_image']       = $settings->site_logo;
            $data['meta_keywords']  = $settings->seo_keywords;
            $data['products']  = Products::whereHas('colorsActive')->where('status', 1)->with('colorsActive')
                                ->orderBy('order_id','asc')->get();
    
            return view('frontend.shop', $data);
        }
    
    }


}
