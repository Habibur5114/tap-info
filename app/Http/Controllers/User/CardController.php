<?php

namespace App\Http\Controllers\User;

use App\Models\Setting;
use App\Models\UserContacts;
use App\Models\VcardContactSave;
use App\Models\VcardView;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\TransferCardMail;
use App\Models\Card;
use App\Models\Inquiry;
use App\Models\SocialIcon;
use App\Mail\VcardContact;
use App\Models\CardSocial;
use App\Models\CardTransfers;
use App\Models\FieldSection;
use App\Models\FieldsSection;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CardController extends Controller
{
    public function index()
    {
        $title = __('main.cards');
        $cards = Card::where('user_id', auth()->user()->id)->get();
        return view('user.card.index', compact('title', 'cards'));
    }

    public function preview()
    {
        $title = __('main.cards');
        return view('user.card.preview', compact('title'));
    }

    public function theme()
    {
        $title = __('messages.card.themes');
        return view('user.card.theme', compact('title'));
    }


    public function create()
    {
        $user = auth()->user();
        if ($user->current_pan_valid_date > now()) {
            if ($user->card->count() > $user->userPlan->no_of_vcards) {
                Toastr::error(__('Your card limit reached. Please upgrade plan to add more cards.'), __('Error'), ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }
        } else {
            Toastr::error(__('Your Plan is expired! Please buy new plan to add more cards.'), __('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }

        $title = __('main.create_card');
        $sections = FieldsSection::with('inputs')->where('status', '1')->get();
        return view('user.card.create', compact('title', 'sections'));
    }

    public function uploadFile(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $directory = public_path('uploads/cards/pdf-files');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            $filename = $file->getClientOriginalName();
            $file->move($directory, $filename);
            return response()->json(['fileURL' => ('uploads/cards/pdf-files/' . $filename)]);
        }
        return response()->json(['error' => 'File not uploaded'], 400);
    }

    public function removeFieldFromSession(Request $request)
    {
        $fieldCounter = $request->input('fieldCounter');
        $fields = Session::get('fields', []);
        if (isset($fields[$fieldCounter])) {
            unset($fields[$fieldCounter]);
            Session::put('fields', $fields);
        }
        return response()->json(['success' => true, 'message' => 'Field removed from session']);
    }

    public function updateCardinfo(Request $request)
    {
        $request->validate([
            'image_data' => 'nullable',
            'image_type' => 'nullable',
            'card_shape' => 'nullable',
            'prefix' => 'nullable',
            'first_name' => 'nullable',
            'middle_name' => 'nullable',
            'last_name' => 'nullable',
            'suffix' => 'nullable',
            'maiden_name' => 'nullable',
            'accreditations' => 'nullable',
            'preferred_name' => 'nullable',
            'pronouns' => 'nullable',
            'title' => 'nullable',
            'department' => 'nullable',
            'location' => 'nullable',
            'company' => 'nullable',
            'headline' => 'nullable',
        ]);

        if ($request->input('name')) {
            session(['card.card_name' => $request->input('name')]);
        }

        $selectedCardShape = $request->input('card_shape');

        if ($request->card_shape) {
            session([
                'card.card_shape' => $selectedCardShape,
            ]);
        }
        if ($request->filled('image_data') && $request->filled('image_type')) {
            $imageData = $request->input('image_data');
            $imageType = $request->input('image_type');

            // Check if the image data is in base64 format
            if (strpos($imageData, 'base64') !== false) {
                // Split the data to get only the base64 part
                $image = explode(',', $imageData)[1];
                $fileName = Auth::id() . '_' . time() . '.' . \Str::of($imageData)->after('data:image/')->before(';base64');

                // Define the file path
                $directory = public_path('uploads/cards/photos');
                $filePath = 'uploads/cards/photos/' . $fileName;

                // Ensure the directory exists
                if (!File::exists($directory)) {
                    File::makeDirectory($directory, 0755, true);
                }

                // Check for existing image in the session and delete it
                if ($imageType === 'avatar' && session()->has('card.profile_image')) {
                    $existingImagePath = public_path(session('card.profile_image'));
                    if (File::exists($existingImagePath)) {
                        File::delete($existingImagePath);
                    }
                } elseif ($imageType === 'avatar2' && session()->has('card.cover_photo')) {
                    $existingImagePath = public_path(session('card.cover_photo'));
                    if (File::exists($existingImagePath)) {
                        File::delete($existingImagePath);
                    }
                }

                // Decode the base64 string and save it as an image file
                file_put_contents(public_path($filePath), base64_decode($image));

                // Store the file path in session based on the image type
                if ($imageType === 'avatar') {
                    session(['card.profile_image' => $filePath]);
                } elseif ($imageType === 'avatar2') {
                    session(['card.cover_photo' => $filePath]);
                }
            } else {
                // Optionally handle the case where image data is not valid base64
                return response()->json(['error' => 'Invalid image data format.'], 400);
            }
        }
        $requestData = $request->only([
            'prefix',
            'first_name',
            'middle_name',
            'last_name',
            'suffix',
            'maiden_name',
            'accreditations',
            'preferred_name',
            'pronouns',
            'title',
            'department',
            'location',
            'company',
            'headline'
        ]);

        foreach ($requestData as $key => $value) {
            // if (!empty($value)) {  //commented for null value (rayhan)
            session(["card_info.$key" => $value]);
            // }
        }

        // session([
        //     'card_info.prefix' => $request->prefix,
        //     'card_info.first_name' => $request->first_name,
        //     'card_info.middle_name' => $request->middle_name,
        //     'card_info.last_name' => $request->last_name,
        //     'card_info.suffix' => $request->suffix,
        //     'card_info.maiden_name' => $request->maiden_name,
        //     'card_info.accreditations' => $request->accreditations,
        //     'card_info.preferred_name' => $request->preferred_name,
        //     'card_info.pronouns' => $request->pronouns,
        //     'card_info.title' => $request->title,
        //     'card_info.department' => $request->department,
        //     'card_info.company' => $request->company,
        //     'card_info.headline' => $request->headline,
        // ]);

        if ($request->input('color')) {
            $request->session()->put('selected_color', $request->input('color'));
        }

        $fields = $request->input('fields');

        if ($fields && is_array($fields)) {
            // Store the fields data in the session
            session(['fields' => $fields]);
            return response()->json(['message' => 'LocalStorage data stored in session successfully']);
        }

        // Return a JSON response for confirmation
        return response()->json(['selectedCardShape' => $selectedCardShape]);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $user_id = Auth::user()->id;
        $cardData = Session::get('card', '');
        $cardinfo = Session::get('card_info', '');
        $selected_color = Session::get('selected_color', '');
        $fields = Session::get('fields', []);
        // dd($cardData, $cardinfo, $selected_color, $fields);

        DB::beginTransaction();
        try {

            $card = new Card();
            $card->user_id = $user_id;
            $card->url_alias = uniqid();
            $card->template_id = $cardData['card_shape'];
            $card->card_color = $selected_color;
            $card->card_name = $cardData['card_name'];
            $card->prefix = $cardinfo['prefix'] ?? '';
            $card->first_name = $cardinfo['first_name'] ?? '';
            $card->middle_name = $cardinfo['middle_name'] ?? '';
            $card->last_name = $cardinfo['last_name'] ?? '';
            $card->suffix = $cardinfo['suffix'] ?? '';
            $card->accreditations = $cardinfo['accreditations'] ?? '';
            $card->preferred_name = $cardinfo['preferred_name'] ?? '';
            $card->maiden_name = $cardinfo['maiden_name'] ?? '';
            $card->pronouns = $cardinfo['pronouns'] ?? '';
            $card->company = $cardinfo['company'] ?? '';
            $card->department = $cardinfo['department'] ?? '';
            $card->location = $cardinfo['location'] ?? '';
            $card->job_title = $cardinfo['title'] ?? '';
            $card->headline = $cardinfo['headline'] ?? '';
            $card->status = 1;

            if (isset($cardData['profile_image'])) {
                $card->profile_image = $cardData['profile_image'];
            }
            if (isset($cardData['cover_photo'])) {
                $card->cover_image = $cardData['cover_photo'];
            }

            $card->meta_title = $request->meta_title;
            $card->meta_keyword = $request->meta_keyword;
            $card->meta_description = $request->meta_description;
            $card->google_analytics = $request->google_analytics;

            $card->save();

            // Update or create the VcardQr record
            $card->vcardQr()->create(
                [
                    'user_id' => $user_id,
                    'color' => $request->qr_color,
                    'bg_color' => $request->bg_color,
                    'style' => $request->style,
                    'eye_style' => $request->eye_style,
                ]
            );

            // Handle Business Hours
            $allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            $businessHourData = [
                'vcard_id' => $card->id,
                'user_id' => $user_id,
                'is_active' => $request->is_active_business,
            ];

            $daysInput = $request->days ?? []; // default to empty array

            foreach ($allDays as $day) {
                $key = strtolower($day); // e.g., 'monday'
                $isActive = in_array($day, $daysInput);

                $businessHourData["{$key}_status"] = $isActive ? 1 : 0;
                $businessHourData["{$key}_start"] = $isActive ? $request->startTime[$day] : null;
                $businessHourData["{$key}_end"] = $isActive ? $request->endTime[$day] : null;
            }



            // Update or create the VcardQr record
            $card->businessHour()->create($businessHourData);


            if (!empty($fields)) {
                foreach ($fields as $field) {
                    $cardSocial = new CardSocial();
                    $cardSocial->vcard_id = $card->id;
                    $cardSocial->user_id = $user_id;
                    $cardSocial->social_field_id = $field['id'];
                    $cardSocial->name = $field['name'];
                    $cardSocial->url = $field['url'];
                    $cardSocial->country_code = $field['countryCode'] ?? '';
                    $cardSocial->display_text = $field['display_text'];
                    $cardSocial->order_id = CardSocial::max('order_id') + 1;
                    $cardSocial->save();
                }
            }

            // $social_icon   = new SocialIcon();
            // $social_icon->vcard_id  = $card->id;
            // $social_icon->facebook  = $request->facebook;
            // $social_icon->twitter   = $request->twitter;
            // $social_icon->linkedin  = $request->linkedin;
            // $social_icon->whatsapp  = $request->whatsapp;
            // $social_icon->pinterest = $request->pinterest;
            // $social_icon->instagram = $request->instagram;
            // $social_icon->twitch    = $request->twitch;
            // $social_icon->xing      = $request->xing;
            // $social_icon->telegram  = $request->telegram;
            // $social_icon->website   = $request->website;
            // // $social_icon->spotify = $request->telegram;
            // // $social_icon->paypal = $request->paypal;
            // $social_icon->save();
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollback();
            Toastr::error(__('main.card_create_error'), __('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        DB::commit();
        session()->forget(['card', 'card_info', 'selected_color', 'fields']);
        Toastr::success(__('main.card_create_success'), __('Success'), ["positionClass" => "toast-top-right"]);
        return redirect()->route('user.card.index')->with('clear_local_storage', true);
    }


    public function addField(Request $request)
    {
        // Validate the request
        $request->validate([
            'id' => 'nullable|integer',
            'socialFieldId' => 'nullable|string',
            'name' => 'nullable|string',
            'value' => 'nullable|string',
            'display_text' => 'nullable|string',
            'country_code' => 'nullable|string',
            'field_counter' => 'required|integer',
        ]);
        // dd($request->all());
        $user_id = Auth::user()->id;
        $existingField = CardSocial::where('id', $request->id)->first();

        if ($existingField) {
            if ($request->name) {
                $existingField->name = $request->name;
            }
            if ($request->value) {
                $existingField->url = $request->value;
            }
            if ($request->countryCode) {
                $existingField->country_code = $request->countryCode;
            }
            if ($request->display_text) {
                $existingField->display_text = $request->display_text;
            }
            $existingField->save();

            $message = 'Field updated successfully.';
            $id = $existingField->id;
        } else {
            // Create new field
            $cardSocial = new CardSocial();
            $cardSocial->vcard_id = $request->cardId;
            $cardSocial->user_id = $user_id;
            $cardSocial->social_field_id = $request->socialFieldId;
            $cardSocial->name = $request->name;
            $cardSocial->url = $request->value;
            if ($request->countryCode) {
                $cardSocial->country_code = $request->countryCode ?? '';
            }
            if ($request->display_text) {
                $cardSocial->display_text = $request->display_text;
            }
            $cardSocial->order_id = CardSocial::max('order_id') + 1;
            $cardSocial->save();

            $message = 'New field created successfully.';
            $id = $cardSocial->id;
        }

        return response()->json([
            'id' => $id,
            'message' => $message,
        ]);
    }

    public function deleteImage(Request $request)
    {
        $card_id = $request->input('card_id');
        $imageType = $request->input('image_type');

        // Fetch the card or user based on the ID
        $card = Card::find($card_id);

        if ($card) {
            if ($imageType === 'avatar') {
                // Delete the avatar image
                if ($card->profile_image) {
                    if (File::exists(public_path($card->profile_image))) {
                        File::delete(public_path($card->profile_image));
                    }
                    $card->profile_image = null;
                } elseif (Session::has('card.profile_image')) {
                    $sessionImage = Session::get('card.profile_image');
                    if (File::exists(public_path($sessionImage))) {
                        File::delete(public_path($sessionImage));
                    }
                    Session::forget('card.profile_image');
                }
            } elseif ($imageType === 'avatar2') {
                // Delete the cover photo from the database or session
                if ($card->cover_image) {
                    if (File::exists(public_path($card->cover_image))) {
                        File::delete(public_path($card->cover_image));
                    }
                    $card->cover_image = null;
                } elseif (Session::has('card.cover_photo')) {
                    $sessionImage = Session::get('card.cover_photo');
                    if (File::exists(public_path($sessionImage))) {
                        File::delete(public_path($sessionImage));
                    }
                    Session::forget('card.cover_photo');
                }
            }

            $card->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Failed to delete the image.']);
    }



    public function removeField(Request $request)
    {
        $id = $request->input('id');
        // Remove the field from the database
        $cardSocial = CardSocial::where('id', $id)->delete();
        return response()->json(['success' => true]);
    }
    public function updateOrder(Request $request)
    {
        $order = $request->input('order');
        foreach ($order as $index => $id) {
            $currentOrder = $index + 1;
            $item = CardSocial::where('id', $id)->first();
            // Get the current order of the item
            if ($item->order_id != $currentOrder) {
                CardSocial::where('id', $id)
                    ->update(['order_id' => $currentOrder]);
            }
        }

        return response()->json(['status' => 'success', 'message' => 'Order updated successfully']);
    }


    public function edit(Request $request, $slug)
    {
        $title = __('main.edit_card');
        $card = Card::with('vcardSocials')->where('url_alias', $slug)->first();
        $sections = FieldsSection::with('inputs')->where('status', '1')->orderBy('order_id', 'asc')->get();
        return view('user.card.edit', compact('title', 'card', 'sections'));
    }

    public function analytics(Request $request)
    {
        $user = auth()->user();
        if ($user->current_pan_valid_date > now()) {
            if ($user->userPlan->analytics != 1) {
                Toastr::error(__('Your dont have access no analytics! Please upgrade plan to see anlytics.'), __('Error'), ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }
        } else {
            Toastr::error(__('Your dont have access no analytics! Please upgrade plan to see anlytics.'), __('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }

        // dd($request->input('card'));
        $user = auth()->user();
        $title = __('main.analytics');

        $cardsQuery = Card::with('views', 'contactSaves')->where('user_id', $user->id)->where('status', 1);
        $allActiveCards = $cardsQuery->get();
        // If specific cards are requested, filter by IDs
        if ($request->filled('card') && is_array($request->input('card'))) {
            $cardsQuery->whereIn('id', $request->input('card'));
        }
        $totalCards = $cardsQuery->get();
        // dd( $totalCards->count());

        $topViewedCards = $totalCards
            ->filter(function ($card) {
                return $card->views->count() > 0; // Exclude cards with 0 views
            })
            ->sortByDesc(function ($card) {
                return $card->views->count(); // Sort by views count descending
            })
            ->take(5)
            ->values();

        $viewCountsArray = $topViewedCards
            ->map(function ($card) {
                return $card->views->count();
            })
            ->all();
        $viewCountsArray = array_values($viewCountsArray);

        $viewsCount = 0;
        $contactSaveCount = 0;

        //7 days chart
        $viewsLast7Days = [];
        $savesLast7Days = [];

        $startOfWeek = Carbon::now()->startOfWeek(); // Monday

        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);

            $viewsCountForDay = 0;
            $savesCountForDay = 0;

            foreach ($totalCards as $card) {
                $viewsCountForDay += $card->views()->whereDate('created_at', $date)->count();
                $savesCountForDay += $card->contactSaves()->whereDate('created_at', $date)->count();
            }

            $viewsLast7Days[] = $viewsCountForDay;
            $savesLast7Days[] = $savesCountForDay;
        }

        if ($request->filled('duration_type') || $request->filled('date')) {
            $filteredCards = $totalCards->filter(function ($card) use ($request, &$viewsCount, &$contactSaveCount) {
                $viewsQuery = $card->views();
                $contactSavesQuery = $card->contactSaves();

                if ($request->filled('duration_type')) {
                    switch ($request->input('duration_type')) {
                        case 'weekly':
                            $start = now()->startOfWeek();
                            $end = now()->endOfWeek();
                            break;

                        case 'monthly':
                            $start = now()->startOfMonth();
                            $end = now()->endOfMonth();
                            break;

                        case 'daily':
                            $start = now()->startOfDay();
                            $end = now()->endOfDay();
                            break;
                    }
                } elseif ($request->filled('date')) {
                    $dates = explode(' to ', $request->input('date'));
                    if (count($dates) === 2) {
                        $start = Carbon::parse($dates[0])->startOfDay();
                        $end = Carbon::parse($dates[1])->endOfDay();
                    }
                }

                if (isset($start) && isset($end)) {
                    $viewsQuery->whereBetween('created_at', [$start, $end]);
                    $contactSavesQuery->whereBetween('created_at', [$start, $end]);
                }

                $views = $viewsQuery->count();
                $saves = $contactSavesQuery->count();

                $viewsCount += $views;
                $contactSaveCount += $saves;

                return $views > 0 || $saves > 0;
            });

            $totalCards = $filteredCards;
        } else {
            // No filters, so count all views and contact saves
            foreach ($totalCards as $card) {
                $viewsCount += $card->views()->count();
                $contactSaveCount += $card->contactSaves()->count();
            }
        }
        // dd($viewsCount, $contactSaveCount);

        $totalUserContacts = UserContacts::where('user_id', $user->id)->count();

        return view('user.card.analytics', compact(
            'title',
            'totalCards',
            'allActiveCards',
            'totalUserContacts',
            'viewsCount',
            'contactSaveCount',
            'viewsLast7Days',
            'savesLast7Days',
            'topViewedCards',
            'viewCountsArray'
        ));
    }


    public function cardSettings($slug)
    {
        $user = auth()->user();
        $title = __('messages.Welcome_Back') . ', ' . $user->name . ' ' . $user->last_name;
        $data = Card::where('user_id', $user->id);
        $data2 = Card::where('user_id', $user->id);
        $title = __('main.card_settings');
        $card = Card::where('url_alias', $slug)->first();
        return view('user.card.card_settings', compact('title', 'card', 'user'));
    }

    public function nfc()
    {
        $title = __('main.nfc');
        return view('user.card.nfc', compact('title'));
    }

    public function cardSettingsUpdate(Request $request, $slug)
    {
        // dd($request->all(),$slug);
        $card = Card::where('url_alias', $slug)->first();

        if (!$card) {
            return redirect()->back()->with('error', 'Card not found.');
        }

        // Validate the request
        $request->validate([
            'card_name' => 'nullable|string|max:255',
            'personalized_link' => [
                'required',
                'string',
                'max:255',
                Rule::unique('vcards', 'url_alias')->ignore($card->id),
            ],
        ]);


        try {
            $card->card_name = $request->input('card_name');
            $card->url_alias = $request->input('personalized_link');
            $card->self_branding = $request->input('self_branding');
            $card->status = $request->has('pause_card') ? 0 : 1;
            $card->store_active = $request->has('store_active') ? 1 : 0;
            $card->save();

            Toastr::success(__('main.card_update_successfully'), __('Success'), ["positionClass" => "toast-top-right"]);
            if ($request->active_tab == 'settings') {
                return redirect()->route('user.card.cardSettings', ['slug' => $card->url_alias, 'active_tab' => 'settings']);
            } else {
                return redirect()->route('user.card.index');
            }

        } catch (\Throwable $th) {
            //throw $th;
            Toastr::error(__('main.card_update_error'), __('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }



    public function update(Request $request, $url)
    {
        // dd($request->all());
        $user_id = Auth::user()->id;
        $cardData = Session::get('card', '');
        $cardinfo = Session::get('card_info', '');
        $selected_color = Session::get('selected_color', '');
        $fields = Session::get('fields', []);
        // dd($slug, $cardData, $cardinfo, $selected_color, $fields , session()->all());
        // dd($request->all(),$cardinfo);

        $card = Card::where('url_alias', $url)->first();

        DB::beginTransaction();
        try {

            if (!empty($cardData['card_shape'])) {
                $card->template_id = $cardData['card_shape'];
            }

            if (!empty($selected_color)) {
                $card->card_color = $selected_color;
            }

            if (!empty($cardData['card_name'])) {
                $card->card_name = $cardData['card_name'];
            }

            if (!empty($cardinfo['prefix'])) {
                $card->prefix = $cardinfo['prefix'];
            } else {
                $card->prefix = $request->prefix;
            }

            if (!empty($cardinfo['first_name'])) {
                $card->first_name = $cardinfo['first_name'];
            } else {
                $card->first_name = $request->firstname;
            }

            if (!empty($cardinfo['middle_name'])) {
                $card->middle_name = $cardinfo['middle_name'];
            } else {
                $card->middle_name = $request->middlename;
            }

            if (!empty($cardinfo['last_name'])) {
                $card->last_name = $cardinfo['last_name'];
            } else {
                $card->last_name = $request->lastname;
            }

            if (!empty($cardinfo['suffix'])) {
                $card->suffix = $cardinfo['suffix'];
            } else {
                $card->suffix = $request->suffix;
            }

            if (!empty($cardinfo['accreditations'])) {
                $card->accreditations = $cardinfo['accreditations'];
            } else {
                $card->accreditations = $request->accreditations;
            }

            if (!empty($cardinfo['preferred_name'])) {
                $card->preferred_name = $cardinfo['preferred_name'];
            } else {
                $card->preferred_name = $request->preferredname;
            }

            if (!empty($cardinfo['maiden_name'])) {
                $card->maiden_name = $cardinfo['maiden_name'];
            } else {
                $card->maiden_name = $request->maidenName;
            }

            if (!empty($cardinfo['pronouns'])) {
                $card->pronouns = $cardinfo['pronouns'];
            } else {
                $card->pronouns = $request->pronouns;
            }

            if (!empty($cardinfo['company'])) {
                $card->company = $cardinfo['company'];
            } else {
                $card->company = $request->company;
            }

            if (!empty($cardinfo['department'])) {
                $card->department = $cardinfo['department'];
            } else {
                $card->department = $request->department;
            }

            if (!empty($cardinfo['location'])) {
                $card->location = $cardinfo['location'];
            } else {
                $card->location = $request->location;
            }

            if (!empty($cardinfo['title'])) {
                $card->job_title = $cardinfo['title'];
            } else {
                $card->job_title = $request->title;
            }

            if (!empty($cardinfo['headline'])) {
                $card->headline = $cardinfo['headline'];
            } else {
                $card->headline = $request->headline;
            }


            if (isset($cardData['profile_image'])) {
                if (File::exists(public_path($card->profile_image))) {
                    File::delete(public_path($card->profile_image));
                }
                $card->profile_image = $cardData['profile_image'];
            }
            if (isset($cardData['cover_photo'])) {
                if (File::exists(public_path($card->cover_image))) {
                    File::delete(public_path($card->cover_image));
                }
                $card->cover_image = $cardData['cover_photo'];
            }
            $card->save();

            // if (!empty($fields)) {
            //     foreach ($fields as $field) {
            //         // Check if a CardSocial record exists with the same vcard_id and social_field_id
            //         $cardSocial = CardSocial::where('vcard_id', $card->id)
            //             ->where('social_field_id', $field['id'])
            //             ->first();

            //         if ($cardSocial) {
            //             // If the record exists, update it
            //             $cardSocial->name         = $field['name'];
            //             $cardSocial->url          = $field['url'];
            //             $cardSocial->country_code = $field['countryCode'] ?? '';
            //             $cardSocial->display_text = $field['display_text'];
            //             $cardSocial->save();
            //         } else {
            //             // If the record doesn't exist, create a new one
            //             $cardSocial                  = new CardSocial();
            //             $cardSocial->vcard_id        = $card->id;
            //             $cardSocial->user_id         = $user_id;
            //             $cardSocial->social_field_id = $field['id'];
            //             $cardSocial->name            = $field['name'];
            //             $cardSocial->url             = $field['url'];
            //             $cardSocial->country_code    = $field['countryCode'] ?? '';
            //             $cardSocial->display_text    = $field['display_text'];
            //             $cardSocial->save();
            //         }
            //     }
            // }

        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::rollback();
            Toastr::error(__('main.card_update_error'), __('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }

        DB::commit();
        session()->forget(['card', 'card_info', 'selected_color', 'fields']);
        Toastr::success(__('main.card_update_success'), __('Success'), ["positionClass" => "toast-top-right"]);
        return redirect()->route('user.card.index')->with('clear_local_storage', true);
    }

    public function qr_update(Request $request, $url)
    {
        // dd($request->all());
        $user_id = Auth::user()->id;
        $card = Card::where('url_alias', $url)->first();

        DB::beginTransaction();
        try {
            // Update or create the VcardQr record
            $card->vcardQr()->updateOrCreate(
                ['vcard_id' => $card->id],
                [
                    'user_id' => $user_id,
                    // 'vcard_id' => $request->color,
                    'color' => $request->qr_color,
                    'bg_color' => $request->bg_color,
                    'style' => $request->style,
                    'eye_style' => $request->eye_style,
                ]
            );

        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.card_update_error'), __('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }

        DB::commit();
        Toastr::success(__('main.card_update_success'), __('Success'), ["positionClass" => "toast-top-right"]);
        // return redirect()->route('user.card.edit', ['id' => $card->url_alias, 'activeTab' => 'advance']);
        return redirect(url()->previous() . '?activeTab=advance');
    }

    public function cardSeoUpdate(Request $request, $url)
    {
        $user_id = Auth::user()->id;
        $card = Card::where('url_alias', $url)->first();

        try {

            $card->meta_title = $request->meta_title;
            $card->meta_keyword = $request->meta_keyword;
            $card->meta_description = $request->meta_description;
            $card->google_analytics = $request->google_analytics;
            $card->save();


        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.card_update_error'), __('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }

        Toastr::success(__('main.card_update_success'), __('Success'), ["positionClass" => "toast-top-right"]);
        return redirect()->route('user.card.edit', ['id' => $card->url_alias, 'activeTab' => 'advance']);
    }

    public function businessHourUpdate(Request $request, $url)
    {
        // dd($request->all());
        $user_id = Auth::user()->id;
        $card = Card::where('url_alias', $url)->first();

        try {

            $allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            $businessHourData = [
                'user_id' => $user_id,
                'is_active' => $request->is_active_business,
            ];

            $daysInput = $request->days ?? []; // default to empty array

            foreach ($allDays as $day) {
                $key = strtolower($day);
                $isActive = in_array($day, $daysInput);

                $businessHourData["{$key}_status"] = $isActive ? 1 : 0;
                $businessHourData["{$key}_start"] = $isActive ? $request->startTime[$day] : null;
                $businessHourData["{$key}_end"] = $isActive ? $request->endTime[$day] : null;
            }

            // Match only on vcard_id
            $card->businessHour()->updateOrCreate(
                ['vcard_id' => $card->id],
                $businessHourData
            );


        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(__('main.card_update_error'), __('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }

        Toastr::success(__('main.card_update_success'), __('Success'), ["positionClass" => "toast-top-right"]);
        return redirect()->route('user.card.edit', ['id' => $card->url_alias, 'activeTab' => 'advance']);
    }

    public function previewTemplate(Request $request)
    {
        $templateId = $request->get('template_id');
        $cardId = $request->get('card_id');

        $card = Card::find($cardId);

        if ($templateId == '1') {
            return view('user.card.template.template1', compact('card'))->render();
        } elseif ($templateId == '2') {
            return view('user.card.template.template2', compact('card'))->render();
        }

        return response()->json(['error' => 'Invalid template ID'], 400);
    }

    public function getDelete($id)
    {

        DB::beginTransaction();
        try {
            $card = Card::findOrFail($id);

            if (File::exists($card->profile_image)) {
                File::delete($card->profile_image);
            }
            if (File::exists($card->cover_image)) {
                File::delete($card->cover_image);
            }

            $card->icons->delete();
            $card->delete();
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollback();
            Toastr::error(trans('An unexpected error occured while deleting card'), trans('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        DB::commit();
        Toastr::success(trans('Card deleted successfully'), trans('Success'), ["positionClass" => "toast-top-center"]);
        return redirect()->back();
    }

    public function uploadImage(Request $request)
    {
        // Upload and save the profile image
        $data = $request->image;
        $image_array_1 = explode(";", $data);
        $image_array_2 = explode(",", $image_array_1[1]);
        $data = base64_decode($image_array_2[1]);
        $imageName = time() . '.png';
        Image::make($data)->save('uploads/vcard/' . $imageName);
        $path = asset('uploads/vcard/' . $imageName);
        $path2 = 'uploads/vcard/' . $imageName;
        return response()->json([
            'path' => '<img src="' . $path . '"width="120" class="rounded-pill img-fluid preview_profile" alt="Profile Image"/>',
            'input' => $path2,
        ]);
    }

    public function uploadCover(Request $request)
    {
        // Upload and save the cover image
        $data = $request->image;
        $image_array_1 = explode(";", $data);
        $image_array_2 = explode(",", $image_array_1[1]);
        $data = base64_decode($image_array_2[1]);
        $imageName = time() . '.png';
        Image::make($data)->save('uploads/vcard/' . $imageName);
        $path = asset('uploads/vcard/' . $imageName);
        $path2 = 'uploads/vcard/' . $imageName;
        return response()->json([
            'path' => $path,
            'input' => $path2,
        ]);
    }

    public function destroy($id)
    {

        try {
            $card = Card::find($id);

            if (!$card) {
                return response()->json(['message' => 'Card not found'], 404);
            }
            if (File::exists($card->profile_image)) {
                File::delete($card->profile_image);
            }
            if (File::exists($card->cover_image)) {
                File::delete($card->cover_image);
            }

            $card->vcardSocials()->delete();
            $card->vcardQr()->delete();
            $card->businessHour()->delete();
            $card->views()->delete();
            $card->contactSaves()->delete();
            $card->inquiries()->delete();

            $card->delete();

            return response()->json(['message' => 'Card deleted successfully'], 200);

        } catch (\Throwable $e) {
            return response()->json(['message' => 'An unexpected error occurred'], 500);
        }
    }


    public function duplicate($id)
    {
        DB::beginTransaction();

        try {
            $card = Card::find($id);
            // dd($card);

            if (!$card) {
                return response()->json(['message' => 'Card not found'], 404);
            }
            $duplicateCard = $card->replicate();
            $duplicateCard->card_name = $card->card_name . ' Copy';
            $duplicateCard->url_alias = uniqid();
            $duplicateCard->save();

            // $card->load('vcardSocials');
            $card->vcardSocials->each(function ($social) use ($duplicateCard) {
                $socialfield = new CardSocial();
                $socialfield->vcard_id = $duplicateCard->id;
                $socialfield->user_id = $social->user_id;
                $socialfield->social_field_id = $social->social_field_id;
                $socialfield->name = $social->name;
                $socialfield->url = $social->url;
                $socialfield->order_id = CardSocial::max('order_id') + 1;
                $socialfield->display_text = $social->display_text;
                $socialfield->save();
            });
            DB::commit();
            return response()->json(['message' => 'Card duplicated successfully', 'duplicate_card' => $duplicateCard]);

        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while duplicating the card. Please try again later.'], 500);
        }
    }

    public function transfer(Request $request, $id)
    {

        // set_time_limit(300);
        try {
            $card = Card::find($id);
            $email = $request->input('email');
            $user = auth()->user();
            $userName = $user->name . ' ' . $user->last_name;
            $recipientUser = User::where('email', $email)->first();
            $userHasAccount = $recipientUser ? true : false;
            $url = route('user.card.preview', [
                'vcard' => $card->url_alias,
                'token' => encrypt($card->id . '|' . $card->user_id),
            ]);
            // $url = $userHasAccount ? route('user.card.index') : route('register');

            // Check if the email already exists for the same card
            $existingTransfer = CardTransfers::where('transfer_email', $email)
                ->where('card_id', $card->id)
                ->where('status', '0')
                ->first();

            if ($existingTransfer) {
                Toastr::error(__('main.card_already_transferred'), trans('Error'), ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }

            $transfer = new CardTransfers();
            $transfer->card_id = $card->id;
            $transfer->card_owner_id = auth()->user()->id;
            $transfer->transfer_email = $email;
            $transfer->save();


            // if ($card->template_id == '1') {
            //     $pdf = Pdf::loadView('user.card.card_settings.template1', compact('card'));
            // }elseif ($card->template_id == '2') {
            //     $pdf = Pdf::loadView('user.card.card_settings.template2', compact('card'));
            // }else{
            //     $pdf = Pdf::loadView('user.card.card_settings.template3', compact('card'));
            // }
            // // Save PDF to storage
            // $pdfContent = $pdf->output();

            Mail::to($email)->send(new TransferCardMail($userName, $url));
            Toastr::success(__('main.card_transfer_success'), trans('Success'), ["positionClass" => "toast-top-right"]);
            return redirect()->route('user.card.index');

        } catch (\Throwable $th) {
            //throw $th;
            dd($th);

            Toastr::error(__('main.card_transfer_failed'), trans('Success'), ["positionClass" => "toast-top-right"]);
            return redirect()->route('user.card.index');
        }

    }


    public function getPreview(Request $request, $vcardId)
    {
        $token = $request->get('token');
        $card = Card::with('vcardSocials')->where('url_alias', $vcardId)->first();

        if (!isset($card) && !empty($card)) {
            abort(404);
        }
        if (!Auth::check()) {
            session(['claim_url' => url()->full()]);

            return redirect()->route('login');
        }

        return view('user.card.preview.template' . $card->template_id, compact('card'));
    }


    public function contact_submit(Request $request)
    {
        // dd($request->all());

        $vcard = Card::where('id', $request->vcard_id)->first();

        // if (Auth::check()) {
        //     if ($vcard->user_id == Auth::user()->id) {
        //         Toastr::error(trans('You cannot submit your own exchange contact form'), trans('Error'), ["positionClass" => "toast-top-right"]);
        //         return redirect()->back();
        //     }
        // }

        $this->validate($request, [

            'name' => 'required|string|max:128',
            'email' => 'required|string|max:128',
            'phone' => 'required|string|max:15',
            'job_title' => 'nullable|string|max:128',
            'company_name' => 'nullable|string|max:128',
            'message' => 'required|string|max:512',
        ]);

        $setting = Setting::first();

        if ($setting->google_recaptcha3 == '1') {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            $secretKey = $setting->recaptcha_secret_key;

            // Verify reCAPTCHA response with Google
            $response = Http::get('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $recaptchaResponse,
            ]);
            $responseBody = $response->json();

            Log::info('reCAPTCHA API Response:', $responseBody);

            // Validate reCAPTCHA success and score
            if (!isset($responseBody['success']) || !$responseBody['success']) {
                Toastr::error(trans('Google reCAPTCHA verification failed. Please try again.'), 'Error', ["positionClass" => "toast-top-right"]);
                return back();
            }

            if ($responseBody['score'] < 0.3) { // Adjust threshold as needed
                Toastr::error(trans('Suspicious activity detected. Please try again.'), 'Error', ["positionClass" => "toast-top-right"]);
                return back();
            }
        }

        DB::beginTransaction();
        try {

            $inquiry = new Inquiry();
            $inquiry->vcard_id = $request->vcard_id;
            $inquiry->name = $request->name;
            $inquiry->email = $request->email;
            $inquiry->phone = $request->phone;
            $inquiry->job_title = $request->job_title;
            $inquiry->company_name = $request->company_name;
            $inquiry->message = $request->message;
            $inquiry->save();

            $data = [];
            $data = [
                'greeting' => 'Hello,',
                'body' => 'A user sent a contact message to your vcard - <a href="' . route('card.preview', $vcard->url_alias) . '">' . $vcard->url_alias . '</a>. Please review and respond to the user\'s query as soon as possible.',
                'name' => 'User name- ' . $request->name,
                'email' => 'User email- ' . $request->email,
                'phone' => 'User phone- ' . $request->phone,
                'link' => route('user.card.inquiries', $vcard->id),
                'msg' => 'Click here to navigate to the query',
                'thanks' => 'Thank you and stay with ' . ' ' . config('app.name'),
                'site_url' => route('home'),
                'footer' => '0',
                'site_name' => config('app.name'),
                'copyright' => ' © ' . ' ' . Carbon::now()->format('Y') . config('app.name') . ' ' . 'All rights reserved.',
            ];

            Mail::to($vcard->user->email)->send(new VcardContact($data));
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollback();
            Toastr::error(trans('An unexpected error occured while submit your query'), trans('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        DB::commit();
        Toastr::success(trans('Your query is submitted'), trans('Success'), ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }


    public function inquiries($id)
    {
        $title = __('main.inquiries');
        $inquiries = Inquiry::where('vcard_id', $id)->latest()->get();
        // dd($inquiry);
        return view('user.card.inquiries.index', compact('title', 'inquiries'));
    }

    public function destroyInquery($id)
    {

        try {
            $inquiry = Inquiry::find($id);

            $inquiry->delete();

            Toastr::success(__('Inquiry deleted successfully'), __('Success'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();

        } catch (\Throwable $e) {
            Toastr::error(__('main.create_error'), __('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function incrementContactSaves($id)
    {
        $card = Card::findOrFail($id);
        $card->increment('total_contact_saved');

        $vcardContactSave = new VcardContactSave();
        $vcardContactSave->vcard_id = $card->id;
        $vcardContactSave->user_id = $card->user_id;
        $vcardContactSave->save();
        return response()->json(['success' => true]);
    }
}
