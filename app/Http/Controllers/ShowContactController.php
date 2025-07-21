<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Google_Client;
use Google_Service_People;
use Google_Service_PeopleService;

class ShowContactController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google_contact')
            ->scopes(['https://www.googleapis.com/auth/contacts.readonly'])
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $user = Socialite::driver('google_contact')->user();
            
            // Store tokens in session
            session([
                'google_token' => $user->token,
                'google_refresh_token' => $user->refreshToken,
                'google_expires_in' => $user->expiresIn
            ]);

            return redirect()->route('contacts');
            
        } catch (\Exception $e) {
            //return redirect('/')->withErrors('Failed to authenticate: ' . $e->getMessage());
            dd($e->getMessage());   
        }
    }

    public function fetchContacts()
    {
        if (!session('google_token')) {
            //return redirect()->route('redirectToGoogle');
            dd('does not fetch contact list');
        }

        try {
            $client = new Google_Client();
            $client->setAccessToken(session('google_token'));

            // Refresh token if expired
            if ($client->isAccessTokenExpired()) {
                if (session('google_refresh_token')) {
                    $client->fetchAccessTokenWithRefreshToken(session('google_refresh_token'));
                    session(['google_token' => $client->getAccessToken()]);
                } else {
                    return redirect()->route('redirectToGoogle');
                }
            }

            $service = new Google_Service_People($client);
            
            $contacts = $service->people_connections->listPeopleConnections(
                'people/me',
                ['personFields' => 'names,emailAddresses,phoneNumbers', 'pageSize' => 100]
            );

            return view('contacts', ['contacts' => $contacts->getConnections()]);

        } catch (\Exception $e) {
            //return redirect('/')->withErrors('Failed to fetch contacts: ' . $e->getMessage());
            dd($e->getMessage());
        }
    }
    // public function redirectToGoogle()
    // {
    //     $client = $this->getGoogleClient();
    //     $authUrl = $client->createAuthUrl();
    //     return redirect($authUrl);
    // }

    // public function handleGoogleCallback(Request $request)
    // {
    //     if (!$request->has('code')) {
    //         return redirect('/')->with('error', 'Authorization failed. No code returned from Google.');
    //     }

    //     $client = $this->getGoogleClient();
    //     $token = $client->fetchAccessTokenWithAuthCode($request->code);

    //     if (isset($token['error'])) {
    //         return redirect('/')->with('error', $token['error_description']);
    //     }

    //     session(['google_token' => $token]);
    //     return redirect()->route('contacts');
    // }

    // public function getContacts()
    // {
    //     $token = session('google_token');
    //     if (!$token) {
    //         return redirect()->route('google.redirect');
    //     }

    //     $client = $this->getGoogleClient();
    //     $client->setAccessToken($token);

    //     $service = new Google_Service_PeopleService($client);
    //     $connections = $service->people_connections->listPeopleConnections('people/me', [
    //         'pageSize' => 100,
    //         'personFields' => 'names,emailAddresses',
    //     ]);

    //     return view('contacts', ['contacts' => $connections->getConnections()]);
    // }

    // private function getGoogleClient()
    // {
    //     $client = new Google_Client();
    //     $client->setClientId(config('services.google_contact.client_id'));
    //     $client->setClientSecret(config('services.google_contact.client_secret'));
    //     $client->setRedirectUri(config('services.google_contact.redirect'));
    //     $client->addScope(Google_Service_PeopleService::CONTACTS_READONLY);
    //     $client->setAccessType('offline');
    //     $client->setPrompt('consent');
    //     return $client;
    // }
}
