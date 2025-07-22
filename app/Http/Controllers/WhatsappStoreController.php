<?php

namespace App\Http\Controllers;

use App\Models\WhatsappStore;
use App\Models\WhatsappStoreOrderProduct;
use App\Models\WhatsappStoreProduct;
use App\Models\WhatsappStoresCategory;
use App\Models\WhatsappStoreSeo;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WhatsappStoreController extends Controller
{

    public function index()
    {
        $auth = Auth::user();
        $data['title'] = 'Whatsapp Stores';
        $data['rows'] = WhatsappStore::where('user_id', $auth->id)->get();
        $data['currency'] = Currency::orderBy('name', 'asc')->get();

        return view('user.whatsappstore.index', $data);
    }


    public function settings()
    {
        $auth = Auth::user();
        $data['title'] = __('main.WhatsappStore');
        $data['user'] = $auth;
        $data['whatsappstore'] = NULL;

     
     
        return view('user.whatsappstore.settings', $data);
    }


      public function edit($id)
    {
        $auth = Auth::user();
        $data['title'] = __('main.WhatsappStore');
        $data['user'] = $auth;

        if($id){
            $data['row'] = WhatsappStore::where('id', $id)->where('user_id', $auth->id)->first();
        }else{
            $data['row'] = NULL;
        }
     
        return view('user.whatsappstore.settings', $data);
    }

    public function store(Request $request)
    {
        // Validate request input
        $validated = $request->validate([
           'alias' => 'required|string|max:255|unique:whatsapp_stores,alias',
            'store_name' => 'required|string|max:255',
            'country_code' => 'required|string',
            'whatsapp_number' => 'required|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png',
            'address' => 'required|string',
        ]);

        $auth = Auth::user();
        $validated['user_id'] = $auth->id;
        

        // Get existing store
        // $existingStore = new WhatsappStore();
        // $existingStore = WhatsappStore::where('user_id', $validated['user_id'])->first();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoFile = $request->file('logo');
            $logoName = uniqid('logo_') . '.' . $logoFile->getClientOriginalExtension();
            $logoPath = public_path('uploads/stores/logos');
            $logoFile->move($logoPath, $logoName);
            $validated['logo'] = 'uploads/stores/logos/' . $logoName;

            // Delete old logo
            // if ($existingStore && $existingStore->logo && file_exists(public_path($existingStore->logo))) {
            //     unlink(public_path($existingStore->logo));
            // }
        } else {
            // Keep existing logo if not updated
            $validated['logo'] = $existingStore->logo ?? null;
        }

        // Handle cover upload
        if ($request->hasFile('cover')) {
            $coverFile = $request->file('cover');
            $coverName = uniqid('cover_') . '.' . $coverFile->getClientOriginalExtension();
            $coverPath = public_path('uploads/stores/covers');
            $coverFile->move($coverPath, $coverName);
            $validated['cover'] = 'uploads/stores/covers/' . $coverName;

            // Delete old cover
            // if ($existingStore && $existingStore->cover && file_exists(public_path($existingStore->cover))) {
            //     unlink(public_path($existingStore->cover));
            // }
        } else {
            // Keep existing cover if not updated
            $validated['cover'] = $existingStore->cover ?? null;
        }

        // Convert checkbox to boolean
        $validated['newsletter_popup'] = $request->has('newsletter_popup');

        WhatsappStore::create($validated);

        // if ($existingStore) {
        //     $existingStore->update($validated);
        // } else {
        //     WhatsappStore::create($validated);
        // }

        return redirect()->back();
    }

    public function category()
    {
        $WhatsappStoreID = WhatsappStore::where('user_id', Auth::user()->id)->value('id');
        $categories = WhatsappStore::leftJoin('whatsapp_stores_categories', 'whatsapp_stores_categories.whatsapp_store_id', '=', 'whatsapp_stores.id')
            ->where('whatsapp_stores.user_id', Auth::user()->id)
            ->whereNotNull('whatsapp_stores_categories.id') // <- prevent null row
            ->select(
                'whatsapp_stores_categories.id AS cat_id',
                'whatsapp_stores_categories.name',
                'whatsapp_stores_categories.img',
                'whatsapp_stores_categories.whatsapp_store_id'
            )
            ->get();


        // return $categories;
        return view('user.whatsappstore.whatsappstorecat', compact('WhatsappStoreID', 'categories'));
    }

    public function category_store(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_store_id' => 'required|exists:whatsapp_stores,id',
            'name' => 'required|string|max:255',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $category = new WhatsappStoresCategory();
        $category->whatsapp_store_id = $validated['whatsapp_store_id'];
        $category->name = $validated['name'];

        // Handle image upload with move()
        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $imageName = uniqid('category_') . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/stores/categories');
            $image->move($destinationPath, $imageName);

            $category->img = 'uploads/stores/categories/' . $imageName;
        }

        $category->save();

        return redirect()->back()->with('success', 'Category added successfully!');
    }

    public function edit_category($id)
    {
        $category = WhatsappStoresCategory::findOrFail($id);
        return view('user.whatsappstore.edit_category', compact('category'));
    }

    public function update_category(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $category = WhatsappStoresCategory::findOrFail($id);
        $category->name = $validated['name'];

        // If image uploaded, replace old one
        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $imageName = uniqid('category_') . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/stores/categories');
            $image->move($destinationPath, $imageName);

            // Delete old image
            if ($category->img && file_exists(public_path($category->img))) {
                unlink(public_path($category->img));
            }

            $category->img = 'uploads/stores/categories/' . $imageName;
        }

        $category->save();

        return redirect()->back()->with('success', 'Category updated successfully!');
    }
    public function delete_category($id)
    {
        $category = WhatsappStoresCategory::findOrFail($id);

        // Delete associated image if exists
        if ($category->img && file_exists(public_path($category->img))) {
            unlink(public_path($category->img));
        }

        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    public function category_show($id)
    {
        $category = WhatsappStoresCategory::where('whatsapp_stores_categories.id', $id)
            ->leftJoin('whatsapp_store_products', 'whatsapp_stores_categories.id', '=', 'whatsapp_store_products.category_id')
            ->select(
                'whatsapp_stores_categories.id',
                'whatsapp_stores_categories.name',
                'whatsapp_stores_categories.img',
                DB::raw('COUNT(whatsapp_store_products.id) as product_count')
            )
            ->groupBy('whatsapp_stores_categories.id', 'whatsapp_stores_categories.name', 'whatsapp_stores_categories.img')
            ->first();

        if (!$category) {
            return response()->json(['error' => 'Category not found'], 404);
        }

        return response()->json([
            'name' => $category->name,
            'img' => asset($category->img ?? 'uploads/default-icon.png'),
            'product_count' => $category->product_count,
        ]);
    }

    public function product()
    {
        $WhatsappStoreID = WhatsappStore::where('user_id', Auth::user()->id)->value('id');
        $categories = WhatsappStore::leftJoin('whatsapp_stores_categories', 'whatsapp_stores_categories.whatsapp_store_id', '=', 'whatsapp_stores.id')
            ->where('whatsapp_stores.user_id', Auth::user()->id)
            ->whereNotNull('whatsapp_stores_categories.id') // <- prevent null row
            ->select(
                'whatsapp_stores_categories.id AS cat_id',
                'whatsapp_stores_categories.name',
                'whatsapp_stores_categories.img',
                'whatsapp_stores_categories.whatsapp_store_id'
            )
            ->get();

        $products = WhatsappStoreProduct::where('whatsapp_store_products.whatsapp_store_id', $WhatsappStoreID)
            ->leftJoin('whatsapp_stores_categories', 'whatsapp_stores_categories.id', '=', 'whatsapp_store_products.category_id')
            ->select(
                'whatsapp_store_products.id',
                'whatsapp_store_products.name',
                'whatsapp_store_products.selling_price',
                'whatsapp_store_products.total_stock',
                'whatsapp_stores_categories.name as category_name'
            )
            ->get();

        // return $products;
        return view('user.whatsappstore.product', compact('categories', 'WhatsappStoreID', 'products'));
    }

    public function productstore(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_store_id' => 'required|exists:whatsapp_stores,id',
            'category_id' => 'required|exists:whatsapp_stores_categories,id',
            'name' => 'required|string|max:255',
            'net_price' => 'nullable|numeric',
            'selling_price' => 'required|numeric',
            'currency' => 'required|string|max:10',
            'total_stock' => 'required|integer',
            'available_stock' => 'nullable|integer',
            'description' => 'required|string',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = new WhatsappStoreProduct();
        $product->fill($validated);

        // Handle image upload
        if ($request->hasFile('product_image')) {
            $image = $request->file('product_image');
            $imageName = uniqid('product_') . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('uploads/stores/products');
            $image->move($destinationPath, $imageName);

            $product->product_image = 'uploads/stores/products/' . $imageName;
        }

        $product->save();

        return redirect()->back()->with('success', 'Product created successfully.');
    }

    public function productedit($id)
    {
        $product = WhatsappStoreProduct::findOrFail($id);
        $categories = WhatsappStoresCategory::where('whatsapp_store_id', $product->whatsapp_store_id)->get();

        return view('user.whatsappstore.productedit', compact('product', 'categories'));
    }

    public function productupdate(Request $request, $id)
    {
        $product = WhatsappStoreProduct::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:whatsapp_stores_categories,id',
            'name' => 'required|string|max:255',
            'net_price' => 'nullable|numeric',
            'selling_price' => 'required|numeric',
            'currency' => 'required|string|max:10',
            'total_stock' => 'required|integer',
            'available_stock' => 'nullable|integer',
            'description' => 'required|string',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product->fill($validated);

        if ($request->hasFile('product_image')) {
            $image = $request->file('product_image');
            $imageName = uniqid('product_') . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/stores/products'), $imageName);
            $product->product_image = 'uploads/stores/products/' . $imageName;
        }

        $product->save();

        return redirect()->back()->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $product = WhatsappStoreProduct::findOrFail($id);

        // Delete image if exists
        if ($product->product_image && file_exists(public_path($product->product_image))) {
            unlink(public_path($product->product_image));
        }

        $product->delete();

        return redirect()->back()->with('success', 'Product deleted successfully.');
    }

    public function productorder()
    {
        $WhatsappStoreID = WhatsappStore::where('user_id', Auth::user()->id)->value('id');
        $orders = WhatsappStoreOrderProduct::where('whatsapp_store_id', $WhatsappStoreID)->get();

        return view('user.whatsappstore.productorder', compact('WhatsappStoreID', 'orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Delivered,Cancelled',
        ]);

        $order = WhatsappStoreOrderProduct::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        if (in_array($order->status, ['Delivered', 'Cancelled'])) {
            $message = "Hi {$order->name}, your order (#{$order->order_id}) has been {$order->status}. Thank you!";
            $this->sendWhatsappMessage($order->phone, $message);
        }

        return response()->json(['message' => 'Status updated successfully.']);
    }

    public function sendWhatsappMessage($phone, $message)
    {
        try {
            // Format phone with +880
            $formattedPhone = Str::startsWith($phone, '+')
                ? $phone
                : '+880' . ltrim($phone, '0');

            $response = Http::timeout(10)->asForm()->post('https://api.ultramsg.com/instance134033/messages/chat', [
                'token' => 'ow2ltn0i2t3ug533',
                'to'    => $formattedPhone,
                'body'  => $message,
            ]);

            if ($response->successful()) {
                Log::info("Message sent to {$formattedPhone}");
                return true;
            } else {
                Log::error("UltraMsg failed: " . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            Log::error("WhatsApp request failed: " . $e->getMessage());
            return false;
        }
    }

    public function orderdestroy($id)
    {
        $order = WhatsappStoreOrderProduct::findOrFail($id);
        $order->delete();

        return response()->json(['message' => 'Order deleted successfully.']);
    }

    public function storeseo()
    {
        $WhatsappStoreID = WhatsappStore::where('user_id', Auth::user()->id)->value('id');
        $seo = WhatsappStoreSeo::where('whatsapp_store_id', $WhatsappStoreID)->first();

        return view('user.whatsappstore.sotreseo', compact('seo'));
    }
    public function seostore(Request $request)
    {
        $request->validate([
            'site_title' => 'nullable|string|max:255',
            'home_title' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'google_analytics' => 'nullable|string',
        ]);

        $user = Auth::user();
        $store = WhatsappStore::where('user_id', $user->id)->firstOrFail();

        WhatsappStoreSeo::updateOrCreate(
            ['whatsapp_store_id' => $store->id],
            $request->only([
                'site_title',
                'home_title',
                'meta_keyword',
                'meta_description',
                'google_analytics'
            ])
        );

        return redirect()->back()->with('success', 'SEO settings saved successfully!');
    }
}
