<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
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
        return Socialite::driver($provider)->redirect();
    }

    public function handleGoogleCallback($provider)
    {
        try {
            $user = Socialite::driver($provider)->stateless()->user();
            $fullName = $user->getName();
            $nameParts = explode(' ', $fullName, 2);
            $firstName = $nameParts[0];
            $lastName = isset($nameParts[1]) ? $nameParts[1] : '';
            // dd($user, $firstName ,$lastName);

            $findUser = User::where('email', $user->getEmail())->first();

            if ($findUser) {
                Auth::login($findUser);
                return redirect()->route('user.dashboard');
            } else {
                $newUser = User::create([
                    'name' =>  $firstName,
                    'last_name' => $lastName,
                    'email' => $user->getEmail(),
                    'provider_id' => $user->getId(),
                    'provider' => $provider,
                    'email_verified_at' => now(),
                    'password' => bcrypt('password') // You may set any random password as it's irrelevant for social logins
                ]);

                Auth::login($newUser);

                return redirect()->route('user.dashboard');
            }
        } catch (\Exception $e) {
            return redirect('login')->with('error', 'Something went wrong!');
        }
    }
}
