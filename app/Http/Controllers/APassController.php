<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use PKPass\PKPass;
use PKPass\PKPassException;

class APassController extends Controller
{
    public $logoPath,$coverPath;
    public function applePassWallet(Request $request,$card_id)
    {
        $cardDetails = Card::where('url_alias', $card_id)->first();



        $cardDetails->profile_image;


        try {
            //code...


            $pass = new PKPass(public_path('apple_assets/certificates.p12'), '1234');

            // Pass content
            $data = [
                "passTypeIdentifier" => "pass.club.cricketspain.wallet",
                "formatVersion" => 1,
                "teamIdentifier" => "K295BFPK3M",
                "organizationName" => $cardDetails->company ?? "",
                "serialNumber" => "0000001",
                "description" => strip_tags($cardDetails->description) ?? "",
                "foregroundColor" => $this->hexToRgb($request->text_color),
                "backgroundColor" => $this->hexToRgb($request->background),
                "labelColor" => $this->hexToRgb($request->text_color),
                "logoText" => $cardDetails->title ?? "",
                "barcode" => [
                    "format" => "PKBarcodeFormatQR",
                    "message" => route('card.cs.preview', ['card_url' => $cardDetails->url_alias]),
                    "messageEncoding" => "iso-8859-1",
                    "altText" => "Scan to visit"
                ],
                "generic" => [

                    "headerFields" => [
                        [
                            "key" => "staffNumber",
                            "label" => "Company Name",
                            "value" => $cardDetails->company ?? getSetting()->site_name
                        ],
                    ],

                    "primaryFields" => [
                        [
                            "key" => "staffName",
                            "label" => "Name",
                            "value" => $cardDetails->first_name.' '.$cardDetails->last_name,
                        ]
                    ],
                    "thumbnail" => $cardDetails->cover_image ?? "",
                    "secondaryFields" => [
                        [
                            "key" => "telephoneExt",
                            "label" => "E-Mail",
                            "value" => $cardDetails->email ? $cardDetails->email : ($cardDetails->user?->email ?? "N/A"),
                        ],
                        [
                            "key" => "jobTitle",
                            "label" => "Phone Number",
                            "value" => $cardDetails->phone ? $cardDetails->phone : ($cardDetails->user?->phone ?? "N/A"),
                        ]
                    ],
                    "auxiliaryFields" => [
                        [
                            "key" => "address",
                            "label" => "Address",
                            "value" => $cardDetails->location ?? "N/A"
                        ],
                    ],

                ]
            ];


            $pass->setData($data);
            $pass->addFile(public_path('apple_assets/icon.png'));
            $pass->addFile(public_path('apple_assets/icon@2x.png'));
            $pass->addFile(public_path('apple_assets/logo.png'));


            // Create and output the pass
            return $pass->create(true);
        } catch (PKPassException $error) {
            dd($error);
        }
    }

    public function hexToRgb($hex)
    {
        // Remove the hash if it exists
        $hex = str_replace('#', '', $hex);

        // Convert shorthand hex color codes to full format
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        // Convert hex to RGB
        $red = hexdec(substr($hex, 0, 2));
        $green = hexdec(substr($hex, 2, 2));
        $blue = hexdec(substr($hex, 4, 2));

        // Return RGBA string
        return "rgb($red, $green, $blue)";
    }
}
