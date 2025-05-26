<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
     public function index()
    {
        $data['title'] = __('main.digital_wallet');
        return view('user.wallet.index', $data);
    }

       public function update(Request $request)
    {
        $user = User::find(Auth::id());
        if ($request->has('apple_bg_color')) {

            $user->apple_bg_color = $request->apple_bg_color;
        }
        if ($request->has('apple_text_color')) {

            $user->apple_text_color = $request->apple_text_color;
        }
        if ($request->has('g_bg_color')) {

            $user->g_bg_color = $request->g_bg_color;
        }
        $user->save();
        Toastr::success(trans(__('messages.vcard.wallet_updated')));
        return redirect()->back();
    }

    public function postCardToEmail(Request $request)
    {

        $user = User::where('email', $request->email)->first();

        // Mail::to($user->email)->send(new WalletMailGoogle($user, $request->card_id));
        Toastr::success(trans('Card send to the mail successfully'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }

}
