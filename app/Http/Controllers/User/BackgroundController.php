<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BackgroundCategory;
use App\Models\Card;
use Illuminate\Http\Request;

class BackgroundController extends Controller
{
    public function index(Request $request)
    {
        // dd($request->all());
        $title = __('main.backgrounds');
        $cards = Card::where('user_id' , auth()->user()->id)->orderBy('id', 'desc')->get();
        $categories = BackgroundCategory::with(['backgroundImages' => function ($query) {
                        $query->where('status', 1);
                    }])->get();
        return view('user.background.index',  compact('title', 'categories', 'cards'));
    }
}
