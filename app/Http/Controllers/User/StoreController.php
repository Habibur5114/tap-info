<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


use Illuminate\Http\Request;
use App\Models\Store;
use App\Models\Currency;
use App\Models\Card;
class StoreController extends Controller
{
    
    public function index($id=null)
{
    $data['rows'] = Currency::all();
    $data['card'] = Card::where('user_id', Auth::user()->id)->get();
    return view('user.store.index', $data);
}


public function store(Request $request)

{

 dd($request->all());


}
}
