<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Http\Request;

class EmailSignaturesController extends Controller
{
    public function index(Request $request)
    {
        $title = __('main.email_signatures');
        $cards = Card::where('user_id' , auth()->user()->id)->orderBy('id', 'desc')->get();
        return view('user.email_signatures.index',  compact('title', 'cards'));
    }
}
