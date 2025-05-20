<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\UserProduct;
use App\Models\UserProductCard;
use App\Models\Card;
use App\Models\Currency;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;

class UserProductController extends Controller
{

    public function index($id = null)
    {
        $data['rows'] = Currency::all();
        $data['card'] = Card::where('user_id', Auth::user()->id)->get();
        $data['UserProduct'] = UserProduct::with('cards.ucard')->where('user_id', Auth::user()->id)->latest()->get();
        return view('user.store.index', $data);



    }




    public function store(Request $request)
    {

        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'currency_id' => 'required',
            'user_card_id' => 'required',
            'description' => 'nullable|max:1000',
        ]);

        $authUserId = Auth::id();

        // Generate unique slug
        $slug = Str::slug($request->name);
        $count = UserProduct::where('slug', $slug)->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }

        // Save UserProduct
        $product = new UserProduct();
        $product->user_id = $authUserId;
        $product->name = $request->name;
        $product->slug = $slug;
        $product->price = $request->price;
        $product->currency_id = $request->currency_id;
        $product->description = $request->description;
        $product->created_by = $authUserId;
        $product->updated_by = $authUserId;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = microtime(true) . '.' . $image->getClientOriginalExtension();
            $imagePath = 'uploads/userproduct/';
            $image->move(public_path($imagePath), $imageName);
            $product->image = $imagePath . $imageName;
        }

        $product->save();


        if ($request->has('user_card_id') && is_array($request->user_card_id)) {
            foreach ($request->user_card_id as $cardId) {
                $productCard = new UserProductCard();
                $productCard->user_product_id = $product->id;
                $productCard->user_card_id = $cardId;
                $productCard->created_by = $cardId;
                $productCard->save();
            }
        }

        Toastr::success(trans('Product created successfully.'), 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->back()->with('success', 'Product created successfully.');
    }

    public function update(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'currency_id' => 'required',
            'user_card_id' => 'required',
            'description' => 'nullable|max:1000',
        ]);


        $authUserId = Auth::id();


        $product = UserProduct::findOrFail($request->id);

        // Generate unique slug only if name has changed
        if ($product->name != $request->name) {
            $slug = Str::slug($request->name);
            $count = UserProduct::where('slug', $slug)->where('id', '!=', $product->id)->count();
            if ($count > 0) {
                $slug = $slug . '-' . ($count + 1);
            }
            $product->slug = $slug;
        }

        $product->user_id = $authUserId;
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->price = $request->price;
        $product->currency_id = $request->currency_id;
        $product->description = $request->description;
        $product->updated_by = $authUserId;



        if ($request->hasFile('image')) {

            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            // Upload the new image
            $image = $request->file('image');
            $imageName = microtime(true) . '.' . $image->getClientOriginalExtension();
            $imagePath = 'uploads/userproduct/';
            $image->move(public_path($imagePath), $imageName);
            $product->image = $imagePath . $imageName;
        }



        $product->save();
        if ($request->has('user_card_id') && is_array($request->user_card_id)) {
            $newCardIds = $request->user_card_id;
            $existingCardIds = UserProductCard::where('user_product_id', $product->id)->pluck('user_card_id')->toArray();

            // Cards to delete
            $cardsToDelete = array_diff($existingCardIds, $newCardIds);
            // Cards to add
            $cardsToAdd = array_diff($newCardIds, $existingCardIds);

            // Delete removed cards
            UserProductCard::where('user_product_id', $product->id)
                ->whereIn('user_card_id', $cardsToDelete)
                ->delete();

            // Add new cards
            foreach ($cardsToAdd as $cardId) {
                $productCard = new UserProductCard();
                $productCard->user_product_id = $product->id;
                $productCard->user_card_id = $cardId;
                $productCard->created_by = $cardId;

                $productCard->save();
            }
        }


        Toastr::success(trans('Product update successfully.'), 'Success', ["positionClass" => "toast-top-right"]);
        return back()->with('success', 'Product updated successfully.');
    }





    public function delete($id)
    {
        $product = UserProduct::find($id);

        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        if ($product) {
            // Delete related card(s) first
            UserProductCard::where('user_product_id', $id)->delete();

            // Then delete product
            $product->delete();
            Toastr::success(trans('Product delete successfully.'), 'Success', ["positionClass" => "toast-top-right"]);
            return back();
        }


    }






    public function status($id)
    {
        $product = UserProduct::find($id);
        $product->status = !$product->status;
        $product->save();

        Toastr::success(trans(' Status changed successfully.'), 'Success', ["positionClass" => "toast-top-right"]);
        return back()->with('success', ' Status changed successfully');

    }



}
