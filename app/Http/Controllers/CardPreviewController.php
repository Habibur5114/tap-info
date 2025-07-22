<?php

namespace App\Http\Controllers;


use App\Models\Card;
use App\Models\User;
use App\Models\VcardView;
use App\Models\SocialIcon;
use App\Models\UserProduct;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\RedirectResponse;
use Brian2694\Toastr\Toastr as ToastrToastr;



class CardPreviewController extends Controller
{

    public function card1(Request $request, $cardurl)
    {
        $card = Card::with('vcardSocials')->where('url_alias', $cardurl)->first();

        if (empty($card)) {
            abort(404);
        }

        $templateId = 1;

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


            return view('frontend.cards.card' . $templateId, compact('card', 'icons', 'products'));
        }

       
    }

}
