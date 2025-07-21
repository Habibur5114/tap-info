<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeContent;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class HomeContentController extends Controller
{
    public function index()
    {
        $data['title'] =  __('main.home_page_content');
        $home = HomeContent::first();
        return view('admin.home_content.index', compact('data', 'home'));
    }

    public function update(Request $request)
    {

        $request->validate([
            // 'banner_heading_en'          => 'required|max:60',
            // 'banner_heading_gr'          => 'required|max:60',
            // 'bannerSubheading_en'          => 'required|max:120',
            // 'bannerSubheading_gr'          => 'required|max:120',
            // 'hiws_heading_en'          => 'required|max:20',
            // 'hiws_heading_gr'          => 'required|max:20',
            // 'hiws_subheading_en'          => 'required|max:160',
            // 'hiws_subheading_gr'          => 'required|max:160',
            // 'hiws_title_en'          => 'required|max:70',
            // 'hiws_title_gr'          => 'required|max:70',
            // 'hiws_description_en'          => 'required|max:400',
            // 'hiws_description_gr'          => 'required|max:400',
            // 'card1_title_en'          => 'required|max:25',
            // 'card1_title_gr'          => 'required|max:25',
            // 'card1_subtitle_en'          => 'required|max:105',
            // 'card1_subtitle_gr'          => 'required|max:105',
            // 'card2_title_en'          => 'required|max:25',
            // 'card2_title_gr'          => 'required|max:25',
            // 'card2_subtitle_en'          => 'required|max:105',
            // 'card2_subtitle_gr'          => 'required|max:105',
            // 'card3_title_en'          => 'required|max:25',
            // 'card3_title_gr'          => 'required|max:25',
            // 'card3_subtitle_en'          => 'required|max:105',
            // 'card3_subtitle_gr'          => 'required|max:105',
            // 'card4_title_en'          => 'required|max:25',
            // 'card4_title_gr'          => 'required|max:25',
            // 'card4_subtitle_en'          => 'required|max:105',
            // 'card4_subtitle_gr'          => 'required|max:105',
            // 'price_heading_en'          => 'required|max:20',
            // 'price_heading_gr'          => 'required|max:20',
            // 'price_subheading_en'          => 'required|max:160',
            // 'price_subheading_gr'          => 'required|max:160',
            // 'faq_heading_en'          => 'required|max:30',
            // 'faq_heading_gr'          => 'required|max:30',
            // 'faq_subheading_en'          => 'required|max:105',
            // 'faq_subheading_gr'          => 'required|max:105',
            // 'hero_content_en'          => 'required|max:50',
            // 'hero_content_gr'          => 'required|max:50',

            'home_video' => 'nullable|file|mimes:mp4,mov,ogg,qt,webm',
            'home_title' => 'required|max:60',
            'home_description' => 'required|max:300',
            'home_btn1' => 'required|max:15',
            'banner_btn1_link' => 'required',
            'home_btn2' => 'required|max:15',
            'banner_btn2_link' => 'required',
            'promotion_video_title' => 'required|max:50',
            'cont1_title' => 'required|max:50',
            'cont2_title' => 'required|max:80',
            'create_card_title' => 'required|max:110',
            'create_card_subtitle' => 'required|max:110',
            'create_card_link' => 'required',


        ]);

        try {
            $home                         =  HomeContent::find(1);
            $home->home_title             = $request->home_title;
            $home->home_description       = $request->home_description;
            $home->home_btn1              = $request->home_btn1;
            $home->banner_btn1_link       = $request->banner_btn1_link;
            $home->home_btn2              = $request->home_btn2;
            $home->banner_btn2_link       = $request->banner_btn2_link;
            $home->promotion_video_title  = $request->promotion_video_title;
            $home->cont1_title            = $request->cont1_title;
            $home->cont2_title            = $request->cont2_title;
            $home->create_card_title      = $request->create_card_title;
            $home->create_card_subtitle   = $request->create_card_subtitle;
            $home->create_card_link       = $request->create_card_link;

            // if ($request->hasFile('home_video')) {
            //     if ($home->home_video && file_exists(public_path($home->home_video))) {
            //         File::delete(public_path($home->home_video));
            //     }

            //     $video = $request->file('video');
            //     $videoName = Str::slug(pathinfo($video->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $video->getClientOriginalExtension();
            //     $file_path  = 'uploads/banner/video';
            //     $video->move(public_path($file_path), $videoName);
            //     $home->home_video = $file_path . '/' . $videoName;
            // }

            // if ($request->intro_video_thumb) {
            //     if ($home->intro_video_thumb && file_exists(public_path($home->intro_video_thumb))) {
            //         File::delete(public_path($home->intro_video_thumb));
            //     }

            //     $banner_image = $request->file('intro_video_thumb');
            //     $base_name = preg_replace('/\..+$/', '', $banner_image->getClientOriginalName());
            //     $base_name = explode(' ', $base_name);
            //     $base_name = implode('-', $base_name);
            //     $base_name = Str::lower($base_name);
            //     $image_name = $base_name . "-" . uniqid() . "." . $banner_image->getClientOriginalExtension();
            //     $file_path = '/uploads/intro';
            //     $banner_image->move(public_path($file_path), $image_name);
            //     $home->intro_video_thumb = $file_path . '/' . $image_name;
            // }

            // if ($request->hasFile('intro_video')) {
            //     if ($home->intro_video && file_exists(public_path($home->intro_video))) {
            //         File::delete(public_path($home->intro_video));
            //     }

            //     $video = $request->file('intro_video');
            //     $videoName = Str::slug(pathinfo($video->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $video->getClientOriginalExtension();
            //     $file_path  = 'uploads/intro';
            //     $video->move(public_path($file_path), $videoName);
            //     $home->intro_video = $file_path . '/' . $videoName;
            // }

            // if ($request->promotion_video_thumb) {
            //     if ($home->promotion_video_thumb && file_exists(public_path($home->promotion_video_thumb))) {
            //         File::delete(public_path($home->promotion_video_thumb));
            //     }

            //     $banner_image = $request->file('promotion_video_thumb');
            //     $base_name = preg_replace('/\..+$/', '', $banner_image->getClientOriginalName());
            //     $base_name = explode(' ', $base_name);
            //     $base_name = implode('-', $base_name);
            //     $base_name = Str::lower($base_name);
            //     $image_name = $base_name . "-" . uniqid() . "." . $banner_image->getClientOriginalExtension();
            //     $file_path = '/uploads/promotion';
            //     $banner_image->move(public_path($file_path), $image_name);
            //     $home->promotion_video_thumb = $file_path . '/' . $image_name;
            // }
            // Home Video Upload
            if ($request->hasFile('home_video')) {
                // Delete old video if it exists
                if ($home->home_video && file_exists(public_path($home->home_video))) {
                    File::delete(public_path($home->home_video));
                }
                // Upload new video
                $home->home_video = uploadFile($request->file('home_video'), 'uploads/home_content');
            }

            // Intro Video Thumbnail Upload
            if ($request->hasFile('intro_video_thumb')) {
                if ($home->intro_video_thumb && file_exists(public_path($home->intro_video_thumb))) {
                    File::delete(public_path($home->intro_video_thumb));
                }
                $home->intro_video_thumb = uploadFile($request->file('intro_video_thumb'), 'uploads/home_content');
            }

            // Intro Video Upload
            if ($request->hasFile('intro_video')) {
                if ($home->intro_video && file_exists(public_path($home->intro_video))) {
                    File::delete(public_path($home->intro_video));
                }
                $home->intro_video = uploadFile($request->file('intro_video'), 'uploads/home_content');
            }

            // Promotion Video Thumbnail Upload
            if ($request->hasFile('promotion_video_thumb')) {
                if ($home->promotion_video_thumb && file_exists(public_path($home->promotion_video_thumb))) {
                    File::delete(public_path($home->promotion_video_thumb));
                }
                $home->promotion_video_thumb = uploadFile($request->file('promotion_video_thumb'), 'uploads/home_content');
            }
            if ($request->hasFile('promotion_video')) {
                if ($home->promotion_video && file_exists(public_path($home->promotion_video))) {
                    File::delete(public_path($home->promotion_video));
                }
                $home->promotion_video = uploadFile($request->file('promotion_video'), 'uploads/home_content');
            }

            if ($request->cont1_image1) {
                if ($home->cont1_image1 && file_exists(public_path($home->cont1_image1))) {
                    File::delete(public_path($home->cont1_image1));
                }
                $home->cont1_image1 = uploadFile($request->file('cont1_image1'), 'uploads/home_content');
            }
            if ($request->cont1_image2) {
                if ($home->cont1_image2 && file_exists(public_path($home->cont1_image2))) {
                    File::delete(public_path($home->cont1_image2));
                }
                $home->cont1_image2 = uploadFile($request->file('cont1_image2'), 'uploads/home_content');
            }
            if ($request->cont2_image1) {
                if ($home->cont2_image1 && file_exists(public_path($home->cont2_image1))) {
                    File::delete(public_path($home->cont2_image1));
                }
                $home->cont2_image1 = uploadFile($request->file('cont2_image1'), 'uploads/home_content');
            }
            if ($request->cont2_image2) {
                if ($home->cont2_image2 && file_exists(public_path($home->cont2_image2))) {
                    File::delete(public_path($home->cont2_image2));
                }
                $home->cont2_image2 = uploadFile($request->file('cont2_image2'), 'uploads/home_content');
            }
            if ($request->customer_review_image) {
                if ($home->customer_review_image && file_exists(public_path($home->customer_review_image))) {
                    File::delete(public_path($home->customer_review_image));
                }
                $home->customer_review_image = uploadFile($request->file('customer_review_image'), 'uploads/home_content');
            }
            if ($request->create_card_image) {
                if ($home->create_card_image && file_exists(public_path($home->create_card_image))) {
                    File::delete(public_path($home->create_card_image));
                }
                $home->create_card_image = uploadFile($request->file('create_card_image'), 'uploads/home_content');
            }
            $home->update();


        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
            Toastr::error(__('main.update_error'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        Toastr::success(__('main.home_content_update_msg'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }
}
