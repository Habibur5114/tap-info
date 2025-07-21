<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\ExportContactsMail;
use App\Models\Card;
use App\Models\OrderDetail;
use App\Models\Plan;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserContacts;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use ZipArchive;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class UserDashboardController extends Controller
{

    public function index()
    {
        $title = __('main.dashboard');
        $totalCard = Card::where('user_id', auth()->user()->id)->count();
        $totalCardViews = Card::where('user_id', auth()->user()->id)->sum('total_view');
        $totalTransaction = Transaction::where('user_id', auth()->user()->id)->sum('amount');
        $totalContact = UserContacts::where('user_id', auth()->user()->id)->count();
        // $cards = Card::where('user_id', auth()->user()->id)->get();
        return view('user.index', compact('title', 'totalCard', 'totalCardViews', 'totalTransaction', 'totalContact'));
    }

    public function profile()
    {
        $title = __('main.profile');
        $user = Auth::user();
        return view('user.profile', compact('user', 'title'));
    }
    public function setting()
    {
        $title = __('main.settings');
        $user = Auth::user();
        return view('user.setting', compact('user', 'title'));
    }

    public function profileUpdate(Request $request)
    {
        $user_id = Auth::user()->id;
        $user = User::where('id', $user_id)->first();

        $this->validate($request, [
            'name' => 'required',
            'last_name' => 'required',
            'email' => 'required|unique:users,email,' . $user->id . ',id',
            'phone' => 'required',
            'address' => 'required',
        ]);
        // dd($request->all());

        try {

            $user->name = $request->name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->country_code = $request->country_code;
            $user->dial_code = $request->dial_code;
            $user->phone = $request->phone;
            $user->address = $request->address;

            if ($request->hasFile('image')) {

                // Delete the existing image file if it exists
                if (File::exists(public_path($user->image))) {
                    File::delete(public_path($user->image));
                }

                // Upload and save the new image
                $image = $request->file('image');
                $base_name = preg_replace('/\..+$/', '', $image->getClientOriginalName());
                $base_name = explode(' ', $base_name);
                $base_name = implode('-', $base_name);
                $base_name = Str::lower($base_name);
                $image_name = $base_name . "-" . uniqid() . "." . $image->getClientOriginalExtension();
                $extension = $image->getClientOriginalExtension();
                $file_path = 'uploads/UserInfo';
                $image->move(public_path($file_path), $image_name);
                $user->image = $file_path . '/' . $image_name;
            }

            $user->save();
        } catch (\Exception $e) {
            Toastr::error(trans('An unexpected error occured while updating profile information'), trans('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }

        Toastr::success(trans('Profile information updated successfully'), trans('Success'), ["positionClass" => "toast-top-right"]);
        return redirect()->route('user.setting');
    }
    public function passwordUpdate(Request $request)
    {
        $this->validate($request, [

            'newpassword' => 'required|min:6',
            'confirm_password' => 'required|same:newpassword',
        ]);

        try {

            $user = User::find(Auth::user()->id);
            $user->password = Hash::make($request->input('newpassword'));
            $user->update();
        } catch (\Exception $e) {
            Toastr::error(trans('An unexpected error occured while updating password'), trans('Error'), ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        Toastr::success(trans('Password updated successfully'), trans('Success'), ["positionClass" => "toast-top-right"]);
        return redirect()->back();
    }

    public function destroy()
    {
        \DB::beginTransaction();
        try {
            $user = User::with('card', 'transactions', 'orders', 'orders.orderDetails', 'supportTicket', 'supportDetails.supportFiles')->findOrFail(Auth::user()->id);
            $cards = $user->card;
            $transactions = $user->transactions;
            $orders = $user->orders;
            // $ordersDetails = $orders->orderDetails;
            $transactions = $user->transactions;
            // dd($user);

            if ($cards->isNotEmpty()) {
                foreach ($cards as $card) {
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
                }
            }

            if ($transactions->isNotEmpty()) {
                foreach ($transactions as $transaction) {
                    $transaction->delete();
                }
            }

            if ($orders->isNotEmpty()) {
                foreach ($orders as $order) {
                    $order->orderDetails()->delete();
                    $order->delete();
                }
            }

            // Delete Support Tickets, Details, and Files
            $supportTickets = $user->supportTicket;
            if ($supportTickets->isNotEmpty()) {
                foreach ($supportTickets as $supportTicket) {
                    $supportTicket->delete();
                }
            }

            $supportDetails = $user->supportDetails;
            if ($supportDetails->isNotEmpty()) {
                foreach ($supportDetails as $detail) {
                    $files = $detail->supportFiles;
                    if ($files->isNotEmpty()) {
                        foreach ($files as $file) {
                            if (File::exists($file->path)) {
                                File::delete($file->path); // Assuming `path` stores the file location
                            }
                            $file->delete();
                        }
                    }
                    $detail->delete();
                }
            }


            if (File::exists($user->image)) {
                File::delete($user->image);
            }
            $user->delete();
            \DB::commit();

            $user->delete();
            Toastr::success(__('main.user_delete_success'), trans('Success'), ["positionClass" => "toast-top-right"]);
            return redirect()->route('home');

        } catch (\Exception $e) {
            \DB::rollback();
            dd($e);
            Toastr::error(__('main.user_delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.customer.index');
        }

    }

    public function upgradePlan()
    {
        $title = __('main.upgrade_plan');
        $plans = Plan::with('features')->where('status', '1')->orderBy('order_number', 'asc')->get();
        // dd($plans->toArray());
        return view('user.plan_upgrade', compact('title', 'plans'));
    }

    public function integrations()
    {
        $title = __('main.integrations');
        return view('user.integrations', compact('title'));
    }
    public function exportContacts()
    {
        $title = __('main.exportContacts');
        return view('user.export_contacts', compact('title'));
    }
    public function export(Request $request)
    {
        // dd($request->all);
        $email = $request->input('email');
        $csvDirectory = public_path('uploads/contact_csv/');
        if (!file_exists($csvDirectory)) {
            mkdir($csvDirectory, 0755, true);
        }

        // Create the CSV file name and path
        $csvFileName = 'contacts_export_' . now()->format('Ymd_His') . '_' . Str::uuid() . '.csv';
        $csvFilePath = $csvDirectory . $csvFileName;

        $contacts = UserContacts::where('user_id', Auth::id())->get();


        $fileHandle = fopen($csvFilePath, 'w');
        fputcsv($fileHandle, ['Name', 'Email', 'Phone']);

        foreach ($contacts as $contact) {
            // Write contact data to CSV
            fputcsv($fileHandle, [$contact->name, $contact->email, $contact->phone]); // Adjust the fields as needed
        }

        fclose($fileHandle);

        // Generate a unique ZIP file name
        $zipFileName = 'contacts_export_' . now()->format('Ymd_His') . '_' . Str::uuid() . '.zip';
        $zipFilePath = public_path("uploads/contact_zip/{$zipFileName}");
        $zipDirectory = public_path('uploads/contact_zip/');
        if (!file_exists($zipDirectory)) {
            mkdir($zipDirectory, 0755, true); // Create the directory if it doesn't exist
        }
        // dd($zipFilePath);
        // Ensure the zips directory exists


        // Create the ZIP file
        $zip = new ZipArchive();
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $zip->addFile($csvFilePath, $csvFileName); // Add the CSV file to the ZIP
            $zip->close();
        } else {
            return response()->json(['success' => false, 'message' => 'Could not create ZIP file.'], 500);
        }
        // Send email with the ZIP file
        Mail::to($email)->send((new ExportContactsMail([
            'userName' => auth()->user()->name,
            'zipFilePath' => $zipFilePath,

        ])));

        return response()->json([
            'success' => true,
            'messageHeading' => "Contacts exported",  // Message heading
            'message' => "Contacts exported successfully! You should have received an email at {$email}."
        ]);

    }


    public function subscription()
    {
        $title = __('main.subscription');
        $user = Auth::user();
        return view('user.subscription', compact('title', 'user'));
    }
    public function allPlan()
    {
        $data['title'] = __('main.allPlans');
        $data['user'] = Auth::user();
        $data['plans'] = Plan::with('features')->where('is_default', '0')->where('status', '1')->orderBy('order_number', 'asc')->get();
        return view('user.all_plan', $data);
    }
    public function checkout($planId)
    {
        $data['title'] = __('main.checkout');
        $data['planId'] = $planId;
        return view('user.checkout', $data);
    }
    public function brand()
    {

        $data['title'] = __('main.brand');
        $data['user'] = Auth::user();
        return view('user.brand', $data);
    }
    public function brandupdate(Request $request)
    {

        $user = Auth::user();
        $user->brand_color = $request->brand_color;

        if ($request->has('qr_logo')) {
            $file = $request->file('qr_logo');
            // Upload and save the new files
            //  $original_file_name = $file->getClientOriginalName();
            //  $formatted_file_name = ucwords(str_replace('-', ' ', $original_file_name));

            $fileName = time() . '.' . $file->getClientOriginalExtension();
            //  $extension = $file->getClientOriginalExtension();
            $file_path = 'uploads/UserInfo';
            $file->move(public_path($file_path), $fileName);
            $filePath = $file_path . '/' . $fileName;

            $user->qr_logo = $filePath;


        }
        $user->update();
        Toastr::success(__('main.user_delete_success'), trans('Success'), ["positionClass" => "toast-top-right"]);
        return redirect()->back();

    }

    public function product()
    {
        $title = __('main.products');
        // Fetch OrderDetails where the associated order has payment_status = 1
        $products = OrderDetail::with(['products', 'color', 'order'])
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 1)->where('user_id', auth()->user()->id);
            })
            ->get();
            // dd( $products);
        return view('user.product', compact('title', 'products'));
    }
}
