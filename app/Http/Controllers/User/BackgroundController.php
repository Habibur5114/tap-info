<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BackgroundCategory;
use Illuminate\Http\Request;

class BackgroundController extends Controller
{
    public function index()
    {
        $title = __('main.backgrounds');
        $categories = BackgroundCategory::with(['backgroundImages' => function ($query) {
                        $query->where('status', 1);
                    }])->get();
        return view('user.background.index',  compact('title', 'categories'));
    }
}
