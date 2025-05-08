<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserProduct;
use App\Models\Currency;
use App\Models\Card;
use App\Models\UserProductCard;
use Illuminate\Support\Facades\Auth;

class UserProductController extends Controller
{
      
    public function index($id=null)
{
    $data['rows'] = Currency::all();
   
    $data['userproducts'] = UserProduct::with('userProductCards')->where('user_id', auth()->id())->get();
   
    $data['card'] = Card::where('user_id', Auth::user()->id)->get();

  
  
    return view('user.store.index', $data);
}





public function store(Request $request)
{
    //    dd($request->all());
    $request->validate([
        'user_card_id' => 'required|array',
        'user_card_id.*' => 'exists:vcards,id',
        'currency_id' => 'required',
    ]);

    $row = new UserProduct();
    $row->user_id = $request->user_id ?? auth()->id(); 
    $row->name = $request->name; 
    $row->currency_id = $request->currency_id;
    $row->price = $request->price;
    $row->status = $request->status;
    $row->description = $request->description;
    $row->created_by = auth()->id();
    $row->updated_by = auth()->id();

    // Handle image upload
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = microtime(true) . '.' . $image->getClientOriginalExtension();
        $imagePath = 'uploads/user_product/';
        $image->move(public_path($imagePath), $imageName);

        $row->image = $imagePath . $imageName;
    }

    // Save the product first
    $row->save();

    if ($request->has('user_card_id') && is_array($request->user_card_id)) {
        foreach ($request->user_card_id as $cardId) {
            $product = new UserProductCard();
            $product->user_product_id = $row->id;
            $product->user_card_id = $cardId;
            $product->save();
        }
    }
    return redirect()->back()->with('success', 'Store saved successfully!');
}





public function edit($id)
{
    $userproduct = UserProduct::findOrFail($id);
    return view('userproduct.edit', compact('userproduct'));
}


}
