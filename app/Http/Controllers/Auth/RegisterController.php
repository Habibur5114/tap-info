<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationEmail;
use App\Providers\RouteServiceProvider;
use App\Mail\WellcomeMail;
use App\Models\User;
use App\Models\Plan;
use App\Models\Setting;
use Exception;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::VERIFY;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm(Request $request)
    {
        $clamUrl = session('url.intended');
        $previousRoute = session('previous_route_name');

        // If the user came from 'show-cart', store that in session for post-registration redirect
        if ($previousRoute === 'frontend.showCart') {
            session(['redirect_after_registration' => route('frontend.checkout')]);
        }else{
            session(['claim_url' => $clamUrl]);
        }

        return view('auth.register');
    }

    protected function registered(Request $request, $user)
    {
        // Get the referrer URL from the session, or default to dashboard
        // $redirectTo = session('redirect_after_registration', route('user.dashboard'));

        // // Forget the session to prevent future redirects
        // session()->forget('redirect_after_registration');

        // // Redirect user
        // return redirect($redirectTo);
    }


    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        // return Validator::make($data, [
        //     // 'name' => ['required', 'string', 'max:255'],
        //     // 'phone' => ['required'],
        //     // 'address' => ['required'],
        //     'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        //     'password' => ['required', 'string', 'min:6', 'confirmed'],
        //     'g-recaptcha-response' => ['required'],
        // ]);

        $rules = [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];

        // Return the validator with conditional rules
        return Validator::make($data, $rules);

    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        // dd($data);
        // 'user_code',
        // 'name',
        // 'username',
        // 'email',
        // 'password',
        // 'phone',
        // 'address',
        // 'image',
        // 'current_pan_id',
        // 'current_pan_name',
        // 'current_pan_valid_date',

        //unique username
        // $username = rand();
        // $max_code = User::max('user_code');
        // if($max_code){
        //     $user_code = $max_code+1;
        // }
        // $user_code = 1001;

        //need to check any default plan
        // without default plan not possible registration


        // Old recaptcha code
        // Only verify reCAPTCHA if it's enabled
        // $recaptchaEnabled = Setting::first()->google_recaptcha3;
        // if ($recaptchaEnabled == '1') {
        //     $captcha = recaptchaVerifier(request());
        //     if ($captcha != 1) {
        //         Toastr::error(trans('Invalid captcha'), 'Error', ["positionClass" => "toast-top-right"]);
        //         return null;
        //     }
        // }

        $setting = Setting::first();
        if ($setting->google_recaptcha3 == '1') {
            $recaptchaResponse = $data['g-recaptcha-response'];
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

        $paln = Plan::where('is_default','1')->first();
        // dd($paln);
        if($paln == ''){
            return false;
        }
        $fullName = $data['name'] ?? '';
        $names = explode(' ', $fullName, 2);

        $firstName = $names[0] ?? '';
        $lastName = $names[1] ?? '';

        $current_pan_id = $paln->id;
        $current_pan_name = $paln->name;
        $day = $paln->day;
        $card_limit = $paln->no_of_vcards;
        $digital_wallet = $paln->digital_wallet;
        $self_branding = $paln->self_branding;
        $analytics = $paln->analytics;
        $current_pan_start_date =  now()->format('Y-m-d');
        $current_pan_valid_date = Carbon::now()->addDays((int)$day);

        // Mail::to($data['email'])->send(new WellcomeMail($data));
        $verificationCode = rand(100000, 999999); // Generates a random 6-digit code

        Mail::to($data['email'])->send(new VerificationEmail($data, $verificationCode));
        return User::create([
            // 'name' => $data['name'] ?? '',
            'name'                   => $firstName,
            'last_name'              => $lastName,
            'email'                  => $data['email'],
            'verification_code'      => $verificationCode,
            'current_pan_id'         => $current_pan_id,
            'current_pan_name'       => $current_pan_name,
            'current_pan_start_date' => $current_pan_start_date,
            'current_pan_valid_date' => $current_pan_valid_date,
            'card_limit'             => $card_limit,
            'digital_wallet'         => $digital_wallet,
            'self_branding'          => $self_branding,
            'analytics'              => $analytics,
            'password'               => bcrypt($data['password']),
            // 'phone' => $data['phone'],
            // 'address' => $data['address'],
            // 'username' => $username,
            // 'user_code' => $user_code,
        ]);
    }
}
