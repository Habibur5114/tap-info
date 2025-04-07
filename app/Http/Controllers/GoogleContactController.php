<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\UserContacts;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Http;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class GoogleContactController extends Controller
{
    public function redirectToGoogle()
    {
        $setting = Setting::first();
        config(['services.google' => [
            'client_id' => $setting->google_client_id,
            'client_secret' => $setting->google_client_secret,
            'redirect' => $setting->google_callback_url . '/contact',
        ]]);

        return Socialite::driver('google')
        ->scopes(['https://www.googleapis.com/auth/contacts.readonly'])
        ->redirectUrl('http://127.0.0.1:8000/auth/google/callback/contact')
        ->redirect();
    
    }

    public function handleGoogleCallback()
    {
        $setting = Setting::first();
        config(['services.google' => [
            'client_id' => $setting->google_client_id,
            'client_secret' => $setting->google_client_secret,
            'redirect' => $setting->google_callback_url . '/contact',
        ]]);

        $googleUser = Socialite::driver('google')->stateless()->user();
        $accessToken = $googleUser->token;

        $user = auth()->user();
        $user->google_access_token = $accessToken;
        $user->save();

        $this->syncContacts($accessToken);
        
        Toastr::success(trans('Google contacts synced successfully!'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('user.integrations');
    }

    public function contactSync()
    {
        $user = auth()->user();
        $accessToken = $user->google_access_token;

        $this->syncContacts($accessToken);
        
        Toastr::success(trans('Google contacts synced successfully!'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('user.integrations');
    }

    private function syncContacts($token)
    {
        $response = Http::withToken($token)->get('https://people.googleapis.com/v1/people/me/connections', [
            'personFields' => 'names,emailAddresses,phoneNumbers,organizations,addresses,biographies',
            'pageSize' => 1000,
        ]);

        $connections = $response->json()['connections'] ?? [];

        foreach ($connections as $person) {
            UserContacts::updateOrCreate([
                'phone'       => $person['phoneNumbers'][0]['value'] ?? null,
                'email'       => $person['emailAddresses'][0]['value'] ?? null,
            ], [
                'user_id'     => Auth::id(),
                'first_name'  => $person['names'][0]['givenName'] ?? null,
                'last_name'   => $person['names'][0]['familyName'] ?? null,
                'location'    => $person['addresses'][0]['formattedValue'] ?? null,
                'company'     => $person['organizations'][0]['name'] ?? null,
                'job_title'   => $person['organizations'][0]['title'] ?? null,
                'note'        => $person['biographies'][0]['value'] ?? null,
                'country_code' => null,
                'dial_code'    => null,
                'status'       => 1,
            ]);
        }

    }
}
