<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Exception;
use Firebase\JWT\JWT;
use Google\Service\Walletobjects\Barcode;
use Google\Service\Walletobjects\GenericObject;
use Google\Service\Walletobjects\Image;
use Google\Service\Walletobjects\ImageUri;
use Google\Service\Walletobjects\LocalizedString;
use Google\Service\Walletobjects\TextModuleData;
use Google\Service\Walletobjects\TranslatedString;
use Google_Client;
use Google_Service_Walletobjects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GPassController extends Controller
{
    protected $qrCodeValue, $userName, $userPhone, $userEmail, $userAddress,$userAddressLink, $jobDescription, $haxColor, $logoPath, $coverPath;
    protected Google_Service_Walletobjects $walletObject;

    public function __construct()
    {
        // Add authentication if needed

        // Create and configure the Google API client
        $client = new Google_Client();
        $client->setApplicationName('Your Application Name');
        $client->setAuthConfig(public_path('google_assets/dhakasoftware25-78a1d7be44d9.json'));
        $client->setScopes(['https://www.googleapis.com/auth/wallet_object.issuer']);

        // Create a WalletObject instance
        $this->walletObject = new Google_Service_WalletObjects($client);
    }

    public function googlePassWallet(Request $request,$card_id)
    {
        $cardDetails = Card::where('url_alias', $card_id)->first();


        $userName = ($cardDetails->first_name || $cardDetails->last_name)
        ? ($cardDetails->first_name ?? '') . ' ' . ($cardDetails->last_name ?? '') : 'N/A';
        $userEmail = $cardDetails->email ? $cardDetails->email : ($cardDetails->user?->email ?? "N/A");
        $userPhone = $cardDetails->phone ? $cardDetails->phone : ($cardDetails->user?->phone ?? "N/A");
        $userAddress = $cardDetails->location ?? "N/A";
        $userAddressLink = $cardDetails->location_url ?? "N/A";
        $userOccupation = $cardDetails->job_title ?? "N/A";


        $url = self::createPass(qrCodeValue: route('card.cs.preview', ['card_url' => $cardDetails->url_alias]), userName: $userName, userEmail: $userEmail, userPhone: $userPhone, userLocation: $userAddress,userLocationLink: $userAddressLink, jobDescription: $userOccupation, haxColor: "#" . $request->background, logoPath: ($cardDetails->profile_image ?? ''), coverPath: ($cardDetails->cover_image ?? ''));


        return redirect()->away($url);

    }


    public function createPass(string $qrCodeValue, string $userName, string $userEmail, string $userPhone, string $userLocation,string $userLocationLink, string $jobDescription, string $haxColor, string $logoPath, string $coverPath)
    {
        try {

            $suffix = uniqid("card_id_");
            $this->qrCodeValue = $qrCodeValue;
            $this->userName = $userName;
            $this->userEmail = $userEmail;
            $this->userPhone = $userPhone;
            $this->userAddress = $userLocation;
            $this->userAddressLink = $userLocationLink;
            $this->jobDescription = $jobDescription;
            $this->haxColor = $haxColor;
            $this->logoPath = $logoPath;
            $this->coverPath = $coverPath;
            return self::createJwtNewObjects("3388000000022741435", 'cricketspain', $suffix);
        } catch (Exception $e) {
            Log::alert($e->getMessage());
        }
    }

    public function createJwtNewObjects(string $issuerId, string $classSuffix, string $objectSuffix)
    {
        try {

            // See link for more information on required properties, https://developers.google.com/wallet/generic/rest/v1/genericobject
            $textModulesData = [];

            if (isset($this->userPhone)) {
                $textModulesData[] = new TextModuleData([
                    'id' => 'phone',
                    'header' => 'Phone Number',
                    'body' => $this->userPhone ?? "N/A",
                ]);
            }

            if (isset($this->userEmail)) {
                $textModulesData[] = new TextModuleData([
                    'id' => 'email',
                    'header' => 'E-Mail',
                    'body' => $this->userEmail ?? "N/A",
                ]);
            }

            if (isset($this->userAddress)) {
                $textModulesData[] = new TextModuleData([
                    'id' => 'address',
                    'header' => 'Address',
                    'body' => $this->userAddress ?? "N/A",
                ]);
            }

            $newObject = new GenericObject([
                'id' => "{$issuerId}.{$objectSuffix}",
                'classId' => "{$issuerId}.{$classSuffix}",
                'state' => 'ACTIVE',
                'barcode' => new Barcode([
                    'type' => 'QR_CODE',
                    'value' => $this->qrCodeValue,
                ]),
                'cardTitle' => new LocalizedString([
                    'defaultValue' => new TranslatedString([
                        'language' => 'en-US',
                        'value' => getSetting()->site_name,
                    ])
                ]),
                'subheader' => new LocalizedString([
                    'defaultValue' => new TranslatedString([
                        'language' => 'en-US',
                        'value' => "Name",
                    ])
                ]),
                'header' => new LocalizedString([
                    'defaultValue' => new TranslatedString([
                        'language' => 'en-US',
                        'value' => $this->userName ?? "",
                    ])
                ]),
                'textModulesData' => $textModulesData,
                'hexBackgroundColor' => $this->haxColor,
                'logo' => new Image([
                    'sourceUri' => new ImageUri([
                        'uri' => "https://cricketspain.club/assets/images/default-logo.png"
                    ]),
                    'contentDescription' => new LocalizedString([
                        'defaultValue' => new TranslatedString([
                            'language' => 'en-US',
                            'value' => getSetting()->site_name
                        ])
                    ])
                ])
            ]);


            // The service account credentials are used to sign the JWT
            $serviceAccount = json_decode(file_get_contents(public_path('google_assets/vivid-memento-433509-h4-ff230f6d725c.json')), true);

            // Create the JWT as an array of key/value pairs
            $claims = [
                'iss' => $serviceAccount['client_email'],
                'aud' => 'google',
                'origins' => [route('home')],
                'typ' => 'savetowallet',
                'payload' => [
                    'genericObjects' => [
                        $newObject
                    ]
                ]
            ];

            $token = JWT::encode(
                $claims,
                $serviceAccount['private_key'],
                'RS256'
            );

            return "https://pay.google.com/gp/v/save/{$token}";
        } catch (\Exception $e) {
            Log::alert($e->getMessage());
        }
    }
}
