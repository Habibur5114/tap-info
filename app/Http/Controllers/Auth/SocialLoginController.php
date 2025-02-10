<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Laravel\Socialite\Facades\Socialite;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class SocialLoginController extends Controller
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws RandomException
     */
    public function redirectToProvider($provider)
    {
        $setting = Setting::first();
        $config = [
            'client_id' => $setting->google_client_id ?? '',
            'client_secret' => $setting->google_client_secret ?? '',
            'redirect' => $setting->google_callback_url ?? ''
        ];
        $configfacebook = [
            'client_id' => $setting->facebook_client_id ?? '',
            'client_secret' => $setting->facebook_client_secret ?? '',
            'redirect' => $setting->facebook_callback_url ?? ''
        ];
        // Set the configurations using the `config` helper
        config(['services.google' => $config]);
        config(['services.facebook' => $configfacebook]);

        // Check if the configurations are properly set
        // dd(config('services.google'), config('services.facebook'));
        return Socialite::driver($provider)->redirect();
    }

    public function handleGoogleCallback($provider)
    {
        try {
            $setting = Setting::first();
            $config = [
                'client_id' => $setting->google_client_id ?? '',
                'client_secret' => $setting->google_client_secret ?? '',
                'redirect' => $setting->google_callback_url ?? ''
            ];
            config(['services.google' => $config]);

            $user = Socialite::driver($provider)->stateless()->user();
            $fullName = $user->getName();
            $nameParts = explode(' ', $fullName, 2);
            $firstName = $nameParts[0];
            $lastName = isset($nameParts[1]) ? $nameParts[1] : '';

            $findUser = User::where('email', $user->getEmail())->first();

            if ($findUser) {
                Auth::login($findUser);
                return redirect()->route('user.dashboard');
            } else {
                $paln = Plan::where('is_default','1')->first();
                if($paln == ''){
                    return false;
                }

                $current_pan_id = $paln->id;
                $current_pan_name = $paln->name;
                $day = $paln->day;
                $card_limit = $paln->no_of_vcards;
                $digital_wallet = $paln->digital_wallet;
                $self_branding = $paln->self_branding;
                $analytics = $paln->analytics;
                $current_pan_start_date =  now()->format('Y-m-d');
                $current_pan_valid_date = Carbon::now()->addDays((int)$day);

                $newUser = User::create([
                    'name' =>  $firstName,
                    'last_name' => $lastName,
                    'email' => $user->getEmail(),
                    'provider_id' => $user->getId(),
                    'provider' => $provider,
                    'email_verified_at' => now(),
                    'password' => bcrypt('password'),
                    'current_pan_id'         => $current_pan_id,
                    'current_pan_name'       => $current_pan_name,
                    'current_pan_start_date' => $current_pan_start_date,
                    'current_pan_valid_date' => $current_pan_valid_date,
                    'card_limit'             => $card_limit,
                    'digital_wallet'         => $digital_wallet,
                    'self_branding'          => $self_branding,
                    'analytics'              => $analytics,
                ]);

                Auth::login($newUser);

                return redirect()->route('user.dashboard');
            }
        } catch (\Exception $e) {
            dd($e);
            return redirect('login')->with('error', 'Something went wrong!');
        }
    }
}
