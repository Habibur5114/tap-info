<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\HelpCenter;
use App\Models\User;
use App\Mail\SendContact;
use App\Mail\TestMail;
use App\Mail\VerificationEmail;
use App\Mail\WellcomeMail;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Card;
use App\Models\Contact;
use App\Models\Franchise;
use App\Models\CustomPage;
use App\Models\HomeContent;
use App\Models\Plan;
use App\Models\Seo;
use App\Models\Setting;
use App\Models\SocialIcon;
use App\Models\UserProduct;
use App\Models\VcardView;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Brian2694\Toastr\Toastr as ToastrToastr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class HomeController extends Controller
{

    public function changeLanguage(Request $request): RedirectResponse
    {
        Session::put('languageName', $request->input('languageName'));
        return redirect()->back();
    }
    public function changeCardLanguage(Request $request)
    {
        Session::put('cardLang', $request->input('locale'));
        return redirect()->back();
    }

    public function cacheClear()
    {
        // \Artisan::call('php artisan cache:forget spatie.permission.cache');
        Artisan::call('route:clear');
        Artisan::call('optimize');
        Artisan::call('optimize:clear');
        Artisan::call('view:clear');
        Artisan::call('config:clear');
        Artisan::call('storage:link');
        Artisan::call('cache:forget spatie.permission.cache');
        Artisan::call('config:cache');

        return redirect()->back();
    }

    public function home2()
    {
        $settings = Setting::first();
        $data['title'] = 'Home';
        $data['og_title'] = 'Home | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        $data['faqs'] = Faq::where('is_active', 1)->orderBy('order_id', 'asc')->get();
        $data['seo'] = Seo::where('page_slug', 'home')->first();
        $data['homeContent'] = HomeContent::first();
        $data['plans'] = Plan::where('status', '1')->get();
        return view('frontend.index', $data);
    }

    public function index()
    {

        $seo = CustomPage::where('url_slug', 'home')->first();
        $data['partners'] = DB::table('partners')->where('status', 1)->orderBy('order_id', 'ASC')->get();
        $data['sliders'] = DB::table('sliders')->where('status', 1)->orderBy('order_id', 'ASC')->get();

        $data['blog'] = DB::table('blogs')->where('id', '1')->first();
        $data['blog2'] = DB::table('blogs')->where('id', '2')->first();

        $data['blog3'] = DB::table('blogs')->where('id', '3')->first();
        $data['blog4'] = DB::table('blogs')->where('id', '4')->first();
        $data['blog5'] = DB::table('blogs')->where('id', '5')->first();
        $data['blog6'] = DB::table('blogs')->where('id', '6')->first();
        $data['blog7'] = DB::table('blogs')->where('id', '7')->first();

        $data['home'] = DB::table('home_page_contents')->first();
        $data['reviews'] = DB::table('reviews')->where('status', 1)->orderBy('order_id', 'asc')->get();
        $data['faqs'] = DB::table('faqs')->where('category_id', '1')->where('status', 1)->orderBy('order_id', 'asc')->get();

        $data['title'] = $seo->title;
        $data['og_title'] = $seo->meta_title;
        $data['og_description'] = $seo->meta_description;
        $data['og_image'] = $seo->meta_image;
        $data['meta_keywords'] = $seo->meta_keywords;
        $data['row'] = $seo;

        // dd(session()->all());
        return view('frontend.home', $data);
    }

    public function privacyPolicy()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'privacy-policy')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.custom_page', $data);
    }
    public function privacyNotice()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'privacy-notice')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.custom_page', $data);
    }

    public function termsCondition()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'terms-of-service')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.custom_page', $data);
    }
    public function dataPrivacy()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'data-privacy-addendum')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.custom_page', $data);
    }

    public function refundPolicy()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'refund-policy')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.custom_page', $data);
    }
    public function shippingPolicy()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'shipping-policy')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.custom_page', $data);
    }
    public function security()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'security')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.custom_page', $data);
    }
    public function privacy()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'privacy')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.custom_page', $data);
    }
    public function careers()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'careers')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.custom_page', $data);
    }
    public function press()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'press')->where('is_active', 1)->firstOrFail();
        $data['partners'] = DB::table('partners')->where('status', 1)->orderBy('order_id', 'ASC')->get();
        $baseBlogQuery = Blog::with('category')->where('status', 1);
        $data['press_news'] = (clone $baseBlogQuery)->where('cat_slug', 'press')->get();
        $data['topBlogs'] = (clone $baseBlogQuery)
            ->where('cat_slug', '!=', 'press')
            ->inRandomOrder()
            ->take(5)
            ->get();
        // dd($data['row']);
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        $data['adminEmail'] = $settings->email;
        return view('frontend.press', $data);
    }
    public function legal()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'legal')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.custom_page', $data);
    }

    public function faq()
    {
        $settings = Setting::first();
        $data['title'] = __('main.FAQ');
        $data['og_title'] = 'FAQ | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        $data['faq_categories'] = FaqCategory::where('status', 1)
            ->whereHas('faqs', function ($query) {
                $query->where('status', 1);
            })
            ->with([
                'faqs' => function ($query) {
                    $query->where('status', 1)->orderBy('order_id', 'asc');
                }
            ])->orderBy('order_number', 'asc')->get();
        // dd($data['faq_categories']);
        // $data['seo']            = Seo::where('page_slug', 'faq')->first();
        return view('frontend.faq', $data);
    }
    public function blogs(Request $request)
    {
        $settings = Setting::first();
        $data['title'] = __('main.blog');
        $data['og_title'] = 'Blogs | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        // $data['blogs'] = Blog::with('category')->where('status', 1)->orderBy('id', 'desc')->paginate(12);
        $query = Blog::with('category')->where('status', 1);
        // Filter by category if a category slug is provided
        if ($request->has('category') && !empty($request->category)) {
            $category = BlogCategory::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
                $data['title'] = $category->name . ' - ' . __('main.blog');
            }
        }

        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%");
            });
        }

        $data['blogs'] = $query->orderBy('id', 'desc')->paginate(12);
        $data['catagories'] = BlogCategory::where('status', 1)
            ->withCount('posts')
            ->get();
        // $data['faqs']           = Faq::where('is_active', 1)->orderBy('order_id','asc')->get();
        // $data['seo']            = Seo::where('page_slug', 'faq')->first();
        return view('frontend.blog', $data);
    }

    public function blogsDetails($cat_slug, $slug)
    {
        $data['blog'] = Blog::where('slug', $slug)->where('cat_slug', $cat_slug)->first();
        $data['title'] = $data['blog']->title;
        $data['og_title'] = $data['blog']->title ?? '';
        $data['og_description'] = $data['blog']->short_description ?? '';
        $data['og_image'] = $data['blog']->image ?? '';
        $data['meta_keywords'] = $data['blog']->meta_keyword ?? '';
        $data['catagories'] = BlogCategory::where('status', 1)
            ->withCount('posts')
            ->get();
        // dd($data['blog'], $slug, $cat_slug);
        return view('frontend.blog_details', $data);
    }

    public function about()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'about-us')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.about', $data);
    }

    public function templates(Request $request)
    {
        $settings = Setting::first();
        // $data['row'] = CustomPage::where('url_slug', 'templates')->where('is_active', 1)->firstOrFail();
        // $data['title'] = $data['row']->title;
        // $data['og_title'] = $data['row']->title;
        // $data['og_description'] = $data['row']->meta_description;
        // $data['og_image'] = $settings->site_logo;
        // $data['meta_keywords'] = $data['row']->seo_keywords;
        $data = [];
        return view('frontend.templates', $data);
    }

    public function pricing()
    {
        $settings = Setting::first();
        $data['title'] = __('main.pricing');
        $data['og_title'] = 'Pricing | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        // $data['seo']            = Seo::where('page_slug', 'pricing')->first();
        $data['plans'] = Plan::with('features')->where('status', '1')->orderBy('order_number', 'asc')->get();
        // dd($data['plans']);
        return view('frontend.pricing', $data);
    }
    public function helpCenter(Request $request)
    {
        // dd($request->all());
        $settings = Setting::first();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $data['helpCenters'] = HelpCenter::where('status', '1')->where(function ($query) use ($searchTerm) {
                $query->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('short_description', 'like', '%' . $searchTerm . '%');
            })->orderBy('order_id', 'asc')->get();
        } else {
            $data['helpCenters'] = HelpCenter::where('status', '1')->orderBy('order_id', 'asc')->get();
        }
        $data['title'] = __('main.help_center');
        $data['og_title'] = 'Help Center | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        $data['help_center_image'] = $settings->help_center_image;
        // $data['seo']            = Seo::where('page_slug', 'pricing')->first();
        // $data['plans']          = Plan::where('status', '1')->get();
        return view('frontend.help_center', $data);
    }

    public function helpCenterCategory()
    {
        $settings = Setting::first();
        $data['title'] = __('main.help_center');
        $data['og_title'] = 'Help Center | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        return view('frontend.help_center_category', $data);
    }

    public function helpCenterDetails($slug = null)
    {
        $settings = Setting::first();
        $data['helpCenter'] = HelpCenter::where('slug', $slug)->firstOrFail();
        $data['blogs'] = Blog::with('category')->where('status', 1)->where('is_help_center_post', 1)->where('help_center_id', $data['helpCenter']->id)->get();
        $data['title'] = __('main.help_center');
        $data['og_title'] = 'Help Center | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        $data['help_center_image'] = $settings->help_center_image;
        return view('frontend.help_center_details', $data);
    }

    public function digitalBusinessCards()
    {

        $data['partners'] = DB::table('partners')->where('status', 1)->orderBy('order_id', 'ASC')->get();

        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'digital-business-cards')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        return view('frontend.digital_business_card', $data);
    }
    public function virtualBackgrounds()
    {

        $settings = Setting::first();
        $data['title'] = __('main.virtual_backgrounds');
        $data['og_title'] = 'virtual Backgrounds | TaponLink';
        $data['partners'] = DB::table('partners')->where('status', 1)->orderBy('order_id', 'ASC')->get();
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        // $data['seo']            = Seo::where('page_slug', 'pricing')->first();
        // $data['plans']          = Plan::where('status', '1')->get();
        return view('frontend.virtual_backgrounds', $data);
    }
    public function businessContactManager()
    {


        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'business-contact-manager')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;

        return view('frontend.business_contact_manager', $data);
    }
    public function sharingBusinessCard()
    {
        $settings = Setting::first();
        $data['faqs'] = DB::table('faqs')->where('status', 1)->orderBy('order_id', 'asc')->get();
        $data['row'] = CustomPage::where('url_slug', 'sharing-business-card')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $data['row']->meta_image;
        $data['meta_keywords'] = $data['row']->seo_keywords;

        return view('frontend.sharing_business_card', $data);
    }


    public function emailsignature()
    {
        $settings = Setting::first();

        $data['partners'] = DB::table('partners')->where('status', 1)->orderBy('order_id', 'ASC')->get();

        $data['row'] = CustomPage::where('url_slug', 'email-signature')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $data['row']->meta_image;
        $data['meta_keywords'] = $data['row']->seo_keywords;

        return view('frontend.email_signature', $data);
    }


    public function businesscardscanner()
    {
        $settings = Setting::first();

        $data['partners'] = DB::table('partners')->where('status', 1)->orderBy('order_id', 'ASC')->get();

        $data['row'] = CustomPage::where('url_slug', 'business-card-scanner')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $data['row']->meta_image;
        $data['meta_keywords'] = $data['row']->seo_keywords;

        return view('frontend.business_card_scanner', $data);
    }
    public function nfcbusinesscards()
    {
        $settings = Setting::first();
        $data['partners'] = DB::table('partners')->where('status', 1)->orderBy('order_id', 'ASC')->get();

        $data['row'] = CustomPage::where('url_slug', 'nfc-business-cards')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;

        return view('frontend.nfcbusinesscards', $data);
    }

    public function salesContactSub(Request $request)
    {
        $this->validate($request, [
            'first_name' => 'required|max:100|string',
            'last_name' => 'required|max:100|string',
            'email' => 'required|max:80|string',
            'phone' => 'required|max:50',
            'message' => 'required|max:2048',
            'jobtitle' => 'required|max:512|string',
            'employee_number' => 'required|max:500',
        ]);

        $setting = Setting::first();
        if ($setting->google_recaptcha3 == '1') {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            $secretKey = $setting->recaptcha_secret_key;

            // Verify reCAPTCHA response with Google
            $response = Http::get('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $recaptchaResponse,
            ]);
            $responseBody = $response->json();
            Log::info('reCAPTCHA API Response:', $responseBody);

            // Validate reCAPTCHA success and score
            if (!isset($responseBody['success']) || !$responseBody['success']) {
                Toastr::error(trans('Google reCAPTCHA verification failed. Please try again.'), 'Error', ["positionClass" => "toast-top-right"]);
                return back();
            }

            if ($responseBody['score'] < 0.3) { // Adjust threshold as needed
                Toastr::error(trans('Suspicious activity detected. Please try again.'), 'Error', ["positionClass" => "toast-top-right"]);
                return back();
            }
        }

        DB::beginTransaction();
        try {
            $contact = new Contact();
            $contact->name = $request->first_name . ' ' . $request->last_name;
            $contact->email = $request->email;
            $contact->country_name = $request->country_name;
            $contact->country_code = $request->country_code;
            $contact->phone = $request->phone;
            $contact->jobtitle = $request->jobtitle;
            $contact->website_url = $request->website_url;
            $contact->message = $request->message;
            $contact->employee_number = $request->employee_number;
            $contact->save();

            $setting = Setting::first();
            // Send Contact Mail

            if ($setting->support_email && $setting->app_mode == 'live') {
                $data = [];

                $data = [
                    'subject' => 'You have a new query from ' . $request->first_name . ' ' . $request->last_name,
                    'greeting' => 'Hello, Support Team,',
                    'body' => 'An user send a contact message to your system. Please review and respond to the users query as soon as possible.',
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->email,
                    'link' => route('admin.contact.index'),
                    'msg' => 'Click here to navigate to the query',
                    'thanks' => 'Thank you and stay with ' . ' ' . config('app.name'),
                    'site_url' => route('home'),
                    'footer' => '0',
                    'site_name' => config('app.name'),
                    'copyright' => ' © ' . ' ' . Carbon::now()->format('Y') . config('app.name') . ' ' . 'All rights reserved.',
                ];
                $data['phone_no'] = '';

                if ($request->phone) {
                    $data['phone_no'] = '+' . $request->country_code . $request->phone;
                }



                Mail::to($setting->support_email)->send(new SendContact($data));
            }
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            Toastr::error(trans('An unexpected error occured while submit your query'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        DB::commit();
        Toastr::success(trans('Your query is submitted very soon support team will contact with you.'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }


    public function feature($slug)
    {
        $settings = Setting::first();
        $feature = Blog::where('slug', $slug)->first();

        if (empty($feature)) {
            abort(404);
        }

        $data['title'] = $feature->meta_title ?? $settings->seo_meta_description;
        $data['og_title'] = $feature->meta_title ?? $settings->seo_meta_description;
        $data['og_description'] = $feature->meta_description ?? $settings->seo_meta_description;
        $data['og_image'] = $feature->image ?? $settings->site_logo;
        $data['meta_keywords'] = $feature->meta_keyword ?? $settings->seo_keywords;

        $data['feature'] = $feature;
        $data['partners'] = DB::table('partners')->where('status', 1)->orderBy('order_id', 'ASC')->get();

        return view('frontend.feature', $data);

    }
    public function shop()
    {
        $settings = Setting::first();
        $data['title'] = __('main.shop');
        $data['og_title'] = 'Shop | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        // $data['seo']            = Seo::where('page_slug', 'pricing')->first();
        // $data['plans']          = Plan::where('status', '1')->get();
        return view('frontend.shop', $data);
    }

    public function shopDetails()
    {
        $settings = Setting::first();
        $data['title'] = __('main.shop');
        $data['og_title'] = 'Shop | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        return view('frontend.shop_details', $data);
    }

    public function trustReport()
    {
        $settings = Setting::first();
        $data['row'] = CustomPage::where('url_slug', 'trust-report')->where('is_active', 1)->firstOrFail();
        $data['title'] = $data['row']->title;
        $data['og_title'] = $data['row']->title;
        $data['og_description'] = $data['row']->meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $data['row']->seo_keywords;
        // $data['seo']            = Seo::where('page_slug', 'pricing')->first();
        // $data['plans']          = Plan::where('status', '1')->get();
        // return view('frontend.trust_report', $data);
        return view('frontend.custom_page', $data);
    }

    public function contactSales()
    {
        $settings = Setting::first();
        $data['title'] = __('main.contact_sales');
        $data['og_title'] = 'Contact Sales | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        $data['setting'] = $settings;
        return view('frontend.contact_sales', $data);
    }

    public function contact()
    {
        $settings = Setting::first();
        $data['title'] = __('main.contact');
        $data['og_title'] = 'Contact | TaponLink';
        $data['og_description'] = $settings->seo_meta_description;
        $data['og_image'] = $settings->site_logo;
        $data['meta_keywords'] = $settings->seo_keywords;
        $data['setting'] = $settings;
        // $data['seo']            = Seo::where('page_slug', 'contact')->first();
        return view('frontend.contact', $data);
    }
    public function contactFormSub(Request $request)
    {
        $this->validate($request, [
            'first_name' => 'required|max:100|string',
            'last_name' => 'required|max:100|string',
            'email' => 'required|max:80|string',
            'message' => 'required',
        ]);

        $setting = Setting::first();

        if ($setting->google_recaptcha3 == '1') {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            $secretKey = $setting->recaptcha_secret_key;

            // Verify reCAPTCHA response with Google
            $response = Http::get('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $recaptchaResponse,
            ]);
            $responseBody = $response->json();
            Log::info('reCAPTCHA API Response:', $responseBody);

            // Validate reCAPTCHA success and score
            if (!isset($responseBody['success']) || !$responseBody['success']) {
                Toastr::error(trans('Google reCAPTCHA verification failed. Please try again.'), 'Error', ["positionClass" => "toast-top-right"]);
                return back();
            }

            if ($responseBody['score'] < 0.3) { // Adjust threshold as needed
                Toastr::error(trans('Suspicious activity detected. Please try again.'), 'Error', ["positionClass" => "toast-top-right"]);
                return back();
            }
        }

        DB::beginTransaction();
        try {
            $contact = new Contact();
            $contact->name = $request->first_name . ' ' . $request->last_name;
            $contact->email = $request->email;
            $contact->message = $request->message;
            $contact->save();

            // Send Contact Mail
            if ($setting->support_email && $setting->app_mode == 'live') {
                $data = [];

                $data = [
                    'subject' => 'You have a new query from ' . $request->first_name . ' ' . $request->last_name,
                    'greeting' => 'Hello, Support Team,',
                    'body' => 'An user send a contact message to your system. Please review and respond to the users query as soon as possible.',
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->email,
                    'link' => route('admin.contact.index'),
                    'msg' => 'Click here to navigate to the query',
                    'thanks' => 'Thank you and stay with ' . ' ' . config('app.name'),
                    'site_url' => route('home'),
                    'footer' => '0',
                    'site_name' => config('app.name'),
                    'copyright' => ' © ' . ' ' . Carbon::now()->format('Y') . config('app.name') . ' ' . 'All rights reserved.',
                ];
                $data['phone_no'] = '';

                if ($request->phone) {
                    $data['phone_no'] = '+' . $request->country_code . $request->phone;
                }



                Mail::to($setting->support_email)->send(new SendContact($data));
            }
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            Toastr::error(trans('An unexpected error occured while submit your query'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        DB::commit();
        Toastr::success(trans('Your query is submitted'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }

    public function contactSub(Request $request)
    {
        $setting = Setting::first();
        $this->validate($request, [
            'firstname' => 'required|max:100|string',
            'lastname' => 'required|max:100|string',
            'email' => 'required|max:80|string',
            'message' => 'required',
            'phone' => 'required',
            'jobtitle' => 'required|max:512|string'
        ]);

        DB::beginTransaction();
        try {
            $contact = new Contact();
            $contact->name = $request->firstname . ' ' . $request->lastname;
            $contact->email = $request->email;
            $contact->country_name = $request->country_name;
            $contact->country_code = $request->country_code;
            $contact->phone = $request->phone;
            $contact->message = $request->message;
            $contact->jobtitle = $request->jobtitle;
            $contact->save();

            // Send Contact Mail
            if ($setting->support_email && $setting->app_mode == 'live') {
                $data = [];

                $data = [
                    'subject' => 'You have a new query from ' . $request->firstname . ' ' . $request->lastname,
                    'greeting' => 'Hello, Support Team,',
                    'body' => 'An user send a contact message to your system. Please review and respond to the users query as soon as possible.',
                    'name' => $request->firstname . ' ' . $request->lastname,
                    'email' => $request->email,
                    'link' => route('admin.contact.index'),
                    'msg' => 'Click here to navigate to the query',
                    'thanks' => 'Thank you and stay with ' . ' ' . config('app.name'),
                    'site_url' => route('home'),
                    'footer' => '0',
                    'site_name' => config('app.name'),
                    'copyright' => ' © ' . ' ' . Carbon::now()->format('Y') . config('app.name') . ' ' . 'All rights reserved.',
                ];
                $data['phone_no'] = '';

                if ($request->phone) {
                    $data['phone_no'] = '+' . $request->country_code . $request->phone;
                }



                Mail::to($setting->support_email)->send(new SendContact($data));
            }
        } catch (\Exception $e) {
            // dd($e);
            DB::rollback();
            Toastr::error(trans('An unexpected error occured while submit your query'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        DB::commit();
        Toastr::success(trans('Your query is submitted'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }

    public function userRegister(Request $request)
    {
        $settings = Setting::first();

        $request->validate([
            'name' => "required",
            'email' => "required|email|unique:users,email",
            'password' => "required|confirmed|min:8|max:50",
        ]);

        $created = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($created) {
            Auth::guard('user')->logout();
            Auth::guard('admin')->logout();
            Auth::guard('user')->login($created);
            if ($settings->customer_email_verification) {
                return redirect()->route('verification.notice');
            } else {
                return redirect()->route('user.dashboard');
            }
        }
    }

    public function testEmail()
    {
        $message = [
            'msg' => 'Test mail'
        ];
        $mail = false;
        try {
            Mail::to(ENV('MAIL_FROM_ADDRESS'))->send(new \App\Mail\TestMail($message));
            $mail = true;
        } catch (\Exception $e) {
            dd($e);
            Toastr::success(trans('Email configuration wrong.'), 'Success', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        if ($mail == true) {

            Toastr::success(trans('Test mail send successfully.'), 'Success', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function getPreview(Request $request, $cardurl)
    {

        $card = Card::with('vcardSocials')->where('url_alias', $cardurl)->first();

        if (empty($card)) {
            abort(404);
        }
        $templateId = $card->template_id ?? 1;

        @$userStatus = User::where('id', $card->user_id)->first()->status;
        if ($userStatus != '1') {
            abort(404);
        }


        // Increment total views
        if ($card->user_id != @auth()->id()) {
            $card->increment('total_view');

            VcardView::create([
                'vcard_id' => $card->id,
                'user_id' => $card->user_id,
            ]);
        }


        //check plan validity, if expired then redirect to home page
        // $planValidity = User::where('id', $card->user_id)->first('plan_validity')->plan_validity;
        // $currentDay = Carbon::today();
        // if($currentDay->greaterThan($planValidity)){
        //     if ($request->headers->get('referer')) {
        //         Toastr::warning('The card is not available, please contact with Linksmartt');
        //         return redirect()->back();
        //     } else {
        //         abort(404);
        //     }
        // }

        if (!empty($card)) {
            $icons = SocialIcon::where('vcard_id', $card->id)->first();

            if ($card->status == "0") {
                // if ($request->headers->get('referer')) {
                //     Toastr::warning('This card has been de-activated, please contact with Linksmartt');
                //     return redirect()->back();
                // } else {
                abort(404);
                // }
                // return redirect()->back();
            }
            if ($card->status == "2") {
                // if ($request->headers->get('referer')) {
                //     Toastr::warning('This card has been deleted');
                //     return redirect()->back();
                // } else {
                abort(404);
                // }

            }
            // DB::table('business_cards')->where('id', $card->id)->increment('total_view', 1);
            // $inserted_id = self::insertHistory($card, "history_card_browsing");
            $products = UserProduct::where('user_id', $card->user_id)
                ->whereHas('cards', function ($query) use ($card) {
                    $query->where('user_card_id', $card->id);
                })
                ->get();


            return view('user.card.preview.template' . $templateId, compact('card', 'icons', 'products'));
        }
    }

    public function getProductPreview(Request $request, $id, $slug = null)
    {
        $product = UserProduct::findOrFail($id);
        // dd($product);

        // Optional: Redirect to the correct slug URL if it doesn't match
        if ($slug !== $product->slug) {
            return redirect()->route('card.product.preview', [
                'id' => $product->id,
                'slug' => $product->slug
            ], 301); // 301 permanent redirect
        }

        return view('user.card.preview.product_preview', compact('product'));
    }

    public function emailVerify()
    {
        return view('frontend.email_verify');
    }
    public function resendVerifyCode(Request $request)
    {
        $userData = auth()->user();
        $verificationCode = rand(100000, 999999);
        $supportMail = Setting::first()->support_email;
        try {
            $user = User::find($userData->id);
            $user->verification_code = $verificationCode;
            $user->save();
            $mailData = [
                'user' => $user,
                'supportMail' => $supportMail,
            ];
            Mail::to($user->email)->send(new VerificationEmail($mailData, $verificationCode));
        } catch (\Throwable $th) {
            //throw $th;
            session()->flash('error', trans('Something Wrong Please try again.'));
            // Toastr::error(trans('Something Wrong Please try again.'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        session()->flash('success', trans('Verification Code sent successfully! Please check your email.'));
        // Toastr::success(trans('Verification Code Send Successfully Please Check your mail'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }
    public function verifyCode(Request $request)
    {
        // Validate the request
        $request->validate([
            'digit1' => 'required',
            'digit2' => 'required',
            'digit3' => 'required',
            'digit4' => 'required',
            'digit5' => 'required',
            'digit6' => 'required',
        ]);

        $verificationCode = $request->input('digit1') . $request->input('digit2') . $request->input('digit3') . $request->input('digit4') . $request->input('digit5') . $request->input('digit6');

        $userdata = Auth::user();
        $data = User::find($userdata->id);
        try {
            if ($data->verification_code == $verificationCode) {
                $data->email_verified_at = now();
                $data->save();

                if (session('claim_url')) {
                    $redirectTo = session('claim_url');
                    // dd($redirectTo);
                } else {

                    $redirectTo = session('redirect_after_registration', route('user.onboarding.boarding'));
                }
                // $redirectTo = session('redirect_after_registration', route('user.onboarding.boarding'));

                // session()->forget('redirect_after_registration');
                Toastr::success(trans('Email verified successfully!'), 'Success', ["positionClass" => "toast-top-right"]);

                // return redirect($redirectTo);
                return redirect()->away($redirectTo);

                // Toastr::success(trans('Email verified successfully!'), 'Success', ["positionClass" => "toast-top-right"]);
                // return redirect()->route('user.onboarding.boarding');
            } else {
                session()->flash('error', trans('The verification code is invalid.'));
                return redirect()->back();
            }
        } catch (\Throwable $th) {
            dd($th);
            session()->flash('error', trans('Something went wrong. Please try again.'));
            return redirect()->back();
        }
    }
}
