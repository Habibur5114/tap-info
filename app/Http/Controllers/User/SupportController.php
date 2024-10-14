<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index()
    {
        $title = __('main.Support');
        return view('user.support_contact', compact('title'));
    }
}
