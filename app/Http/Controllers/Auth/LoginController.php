<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Sabberworm\CSS\Settings;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;


    public function __construct()
    {
        $this->middleware('guest:user')->except('logout');
    }

    protected function guard()
    {
        return Auth::guard('user');
    }

    protected function authenticated(Request $request, $user)
    {
        $redirectTo = session('claim_url', route('user.dashboard'));
        // Forget the session to prevent future redirects
        session()->forget('claim_url');
        // Redirect the user
        return redirect($redirectTo);
    }

    public function login(Request $request)
    {
        $setting = Setting::first();


        // Old recaptcha code
        // $recaptchaEnabled = $settings->google_recaptcha3;
        // // Add reCAPTCHA validation rule if reCAPTCHA is enabled
        // if ($recaptchaEnabled == '1') {
        //     $rules['g-recaptcha-response'] = 'required';
        // }

        // // Only validate reCAPTCHA if it's enabled
        // if ($recaptchaEnabled == '1') {
        //     $captcha = recaptchaVerifier($request);

        //     // If reCAPTCHA verification fails, show an error message
        //     if ($captcha != 1) {
        //         Toastr::error(trans('reCAPTCHA verification failed.'), 'Error', ["positionClass" => "toast-top-right"]);
        //         return back()->withInput();
        //     }
        // }

        $rules = [
            'email' => 'required|email',
            'password' => 'required|string',
        ];

        // Perform validation with dynamic rules
        $request->validate($rules);

        @$requestUser = User::where('email', $request->email)->first();
        if (@$requestUser->status == 9) {
            Toastr::error(trans('User is Disabled,Please contact Admin.'), 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();

        }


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

        if ($this->attemptLogin($request)) {
            $request->session()->regenerate();
            return redirect()->intended($this->redirectPath());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }



    // protected $redirectTo;

    // protected function redirectTo() {

    //     if(auth()->user()->role_id == 1 ) {

    //         Toastr::success('Welcome to Admin Panel :-)','Success');
    //         return route('admin.dashboard');

    //     }elseif(auth()->user()->role_id == 2 ) {

    //         Toastr::success('Welcome to your profile :-)','Success');
    //         return route('user.dashboard');

    //     }else {
    //         $this->redirectTo = route('login');
    //     }

    // }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('guest')->except('logout');
    // }


    public function logout(Request $request)
    {

        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect('/');
    }

    public function authValidate(Request $request)
    {

        return view('auth.validate_code');
    }


}

