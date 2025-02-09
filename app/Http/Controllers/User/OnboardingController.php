<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Transaction;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use PDF;
use DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class OnboardingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function Boarding(Request $request)
    {
        Session::forget('form2');
        Session::forget('form3');
        $title = __('main.cerate_your_account');
        $user = Auth::user();
        $card = '';

        if (Session::has('card')) {
            $card = Session::get('card');
        }
        return view('user.boarding.zero', compact('title', 'user', 'card'));
    }

    public function storeFormZeroData(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            // 'phone_number' => 'required|string|max:20|unique:vcards,phone',
        ], [
            // 'phone_number.unique' => 'The phone number has already been taken. Please use a different phone number.',
        ]);
        try {
            // Store form data in the session
            session([
                'card.first_name'   => $request->input('first_name'),
                'card.last_name'    => $request->input('last_name'),
                'card.phone_number' => $request->input('phone_number'),
                'card.country_code' => $request->input('country_code'),
                'card.dial_code'    => $request->input('dial_code'),
                'card.address'    => $request->input('address'),
            ]);
        } catch (\Exception $e) {
            // Flash error message for Toastr
            Toastr::error(trans('Failed to store form data'));
            // Session::flash('error', 'Failed to store form data: ' . $e->getMessage());
            return redirect()->back();
        }
        Toastr::success(trans('Profile Info Save Successfully'));
        // Session::flash('success', 'Form data stored in session successfully.');
        return redirect()->route('user.onboarding.boarding1');
    }

    public function Boarding1()
    {
        $title = __('main.create_your_profile');
        $card = '';
        if (Session::has('form2')) {
            $card = Session::get('form2');
        }
        return view('user.boarding.one', compact('title', 'card'));
    }

    public function storeFormOneData(Request $request)
    {
        try {
            // Store form data in the session
            session([
                'form2.job_title'   => $request->input('job_title'),
                'form2.company'    => $request->input('company'),
                'form2.location' => $request->input('location')
            ]);
        } catch (\Exception $e) {
            // Flash error message for Toastr
            Toastr::error(trans('Failed to store form data'));
            // Session::flash('error', 'Failed to store form data: ' . $e->getMessage());
            return redirect()->back();
        }
        Toastr::success(trans('Profile Info Save Successfully'));
        // Session::flash('success', 'Form data stored in session successfully.');
        return redirect()->route('user.onboarding.boarding2');
    }


    public function Boarding2()
    {
        $title = __('main.upload_profile_image');
        return view('user.boarding.two', compact('title'));
    }

    public function storeFormTwoData(Request $request)
    {
        // $request->validate([
        //     'photo' => 'required', // Adjust the validation rules as needed
        // ]);
        try {
            // Validate the incoming request

            if ($request->has('photo') && !empty($request->photo[0])) {
                $output = $request->photo;
                $output = json_decode($output, TRUE);
                if (isset($output) && isset($output['output']) && isset($output['output']['image'])) {
                    $image = $output['output']['image'];
                    if (isset($image)) {
                        $file_name = Auth()->user()->id . time();
                        $file_name = $file_name . '.' . \Str::of($image)->after('data:image/')->before(';base64');
                        // dd($image);
                        if (!File::exists(public_path('uploads/cards/photos'))) {
                            File::makeDirectory(public_path('uploads/cards/photos'), 0755, true);
                        }
                        $filePath = ('uploads/cards/photos/' . $file_name);
                        file_put_contents(public_path('uploads/cards/photos/' . $file_name),  file_get_contents($image));
                        session(['form3.photo' => $filePath]);
                        // $card->profile =  $this->businessCard->uploadBase64ToImage($image, $file_name, 'jpg');
                    }
                }
            }
        } catch (\Exception $e) {
            // Flash error message for Toastr
            // dd($e);
            Toastr::error(trans('Failed to store form data'));
            return redirect()->back();
        }

        Toastr::success(trans('Profile Info Save Successfully'));
        return redirect()->route('user.onboarding.boarding3'); // Change this to your next route
    }


    public function Boarding3()
    {
        $title = __('main.share_with_a_card');
        return view('user.boarding.three', compact('title'));
    }
    public function Boarding4()
    {
        $title = __('main.share_via_qr_code');
        return view('user.boarding.four', compact('title'));
    }

    public function storeAll()
    {
        $form1 = Session::get('card');
        $form2 = Session::get('form2');
        $form3 = Session::get('form3');
        $user = Auth()->user();
        // dd($form1, $form2, $form3,$user);

        try {
            $card               = new Card();
            $card->user_id      = $user->id;
            $card->card_name    = 'Professional';
            $card->url_alias    = uniqid();
            $card->first_name   = $form1['first_name'];
            $card->last_name    = $form1['last_name'];
            $card->phone        = $form1['phone_number'];
            $card->country_code = $form1['dial_code'];
            $card->job_title    = $form2['job_title'];
            $card->company      = $form2['company'];
            $card->location     = $form2['location'];
            $card->template_id  = '1';
            $card->card_color   = '#8f60DE';

            if (isset($form3['photo'])) {
                $card->profile_image = $form3['photo'];
            }
            $card->status       = 1;
            $card->save();

            $user = User::find($user->id);
            //check users table exist data 
            $up = DB::table('users')->where('phone_number',$form1['phone_number'])->first();
            if(empty($up)){
                $user->dial_code = $form1['dial_code'];
                $user->phone = $form1['phone_number'];
            }
            

            $user->address = $form2['location'];
            $user->last_name = $form1['last_name'];
            if (isset($form3['photo'])) { $user->image = $form3['photo'];}
            $user->save();

            // $user->name = $form1['first_name'];
            // $user->last_name = $form1['last_name'];
            // $user->phone = $form1['phone_number'];
            // $user->country_code = $form1['country_code'];
            // $user->dial_code = $form1['dial_code'];
            // $user->address = $form1['address'];
            // $user->image = $form3['photo'];
            // $user->save();



            // work
            // $workCard = new Card();
            // $workCard->user_id      = $user->id;
            // $workCard->card_name    = 'Work';
            // $workCard->url_alias    = uniqid();
            // $workCard->first_name   = $form1['first_name'];
            // $workCard->last_name    = $form1['last_name'];
            // $workCard->phone        = $form1['phone_number'];
            // $workCard->country_code = $form1['dial_code'];
            // $workCard->job_title    = $form2['job_title'];
            // $workCard->company      = $form2['company'];
            // $workCard->location     = $form2['location'];
            // $workCard->template_id  = '1';
            // $workCard->status       = 1;
            // if (isset($form3['photo'])) {
            //     $workCard->profile_image = $form3['photo'];
            // }
            // $workCard->save();


            Session::forget('card');
            Session::forget('form2');
            Session::forget('form3');
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
            Toastr::error(trans('Something Wrong Please try again'));
            return redirect()->back();
        }
        Toastr::success(trans('Card Created Successfully'));
        return redirect()->route('user.card.index');
    }
}
