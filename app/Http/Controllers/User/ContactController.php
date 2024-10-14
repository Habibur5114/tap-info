<?php

namespace App\Http\Controllers\User;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\VcardContact;
use App\Models\Card;
use App\Models\Inquiry;
use App\Models\UserContacts;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ContactController extends Controller
{
    public function index()
    {
        $title = __('messages.common.contacts');
        $contacts = UserContacts::where('user_id', auth()->user()->id)->orderBy('id', 'desc')->get();
        return view('user.contact.index', compact('title', 'contacts'));
    }
    public function create()
    {
        $title = __('messages.common.create_contact');
        return view('user.contact.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255'
        ]);

        try {
            $contact = new UserContacts();
            $contact->user_id = Auth()->user()->id;
            $contact->first_name = $request->first_name;
            $contact->last_name = $request->last_name;
            $contact->email = $request->email;
            $contact->phone = $request->phone;
            $contact->country_code = $request->country_code;
            $contact->dial_code = $request->dial_code;
            $contact->location = $request->location;
            $contact->company = $request->company;
            $contact->job_title = $request->job_title;
            $contact->note = $request->note;
            $contact->status = 1;
            $contact->save();
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
            Toastr::error(trans('Failed to store Contact'));
            return redirect()->back();
        }
        Toastr::success(trans('Contact Save Successfully'));
        return redirect()->route('user.contact.index');
    }

    public function view($id)
    {
        $title = __('messages.common.edit_contact');
        $contact = UserContacts::find($id);
        return view('user.contact.view', compact('title', 'contact'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255'
        ]);
        $contact = UserContacts::find($id);
        try {

            $contact->first_name = $request->first_name;
            $contact->last_name = $request->last_name;
            $contact->email = $request->email;
            $contact->phone = $request->phone;
            $contact->country_code = $request->country_code;
            $contact->dial_code = $request->dial_code;
            $contact->location = $request->location;
            $contact->company = $request->company;
            $contact->job_title = $request->job_title;
            $contact->note = $request->note;
            $contact->save();
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
            Toastr::error(trans('Failed to update Contact'));
            return redirect()->back();
        }
        Toastr::success(trans('Contact update Successfully'));
        return redirect()->route('user.contact.index');
    }
    public function destroy($id)
    {
        $contact = UserContacts::findOrFail($id);

        if ($contact) {
            $contact->delete(); // Delete the contact
            Toastr::success(trans('Contact deleted successfully.'));
            return redirect()->route('user.contact.index');
        }
        // Redirect back with a success message
        Toastr::error(trans('Contact not found.'));
        return redirect()->back();
    }

    public function downloadVcf($id)
    {
        // Fetch the contact by ID
        $contact = UserContacts::findOrFail($id);

        // Build the vCard content
        $vCardContent = "BEGIN:VCARD\n";
        $vCardContent .= "VERSION:3.0\n";
        $vCardContent .= "FN:{$contact->first_name} {$contact->last_name}\n";
        $vCardContent .= "EMAIL:{$contact->email}\n";
        $vCardContent .= !empty($contact->phone) ? "TEL;TYPE=CELL:+{$contact->dial_code}{$contact->phone}\n" : '';
        $vCardContent .= "ADR:;;{$contact->location};;;\n";
        $vCardContent .= "ORG:{$contact->company}\n";
        $vCardContent .= "TITLE:{$contact->job_title}\n";
        $vCardContent .= "NOTE:{$contact->note}\n";
        $vCardContent .= "END:VCARD";

        // Set the file name
        $fileName = "{$contact->first_name}_{$contact->last_name}.vcf";

        // Return the vCard as a download response
        return Response::make($vCardContent, 200, [
            'Content-Type' => 'text/vcard',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    public function export()
    {
        // Fetch all contacts
        $contacts = UserContacts::all();

        // Define the CSV file headers
        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=contacts.csv",
        ];

        // Callback to generate the CSV content
        $callback = function() use ($contacts) {
            $file = fopen('php://output', 'w');

            // Add the headers of each column
            fputcsv($file, ['First Name', 'Last Name', 'Email', 'Phone', 'Job Title', 'Company','Location' ,'Message', 'Added By', 'Added At']);

            // Add the data rows
            foreach ($contacts as $contact) {
                fputcsv($file, [
                    $contact->first_name,
                    $contact->last_name,
                    $contact->email,
                    $contact->phone ? '+' . $contact->dial_code . $contact->phone : '',
                    $contact->job_title,
                    $contact->company,
                    $contact->location,
                    $contact->note,
                    $contact->user->name,
                    $contact->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        // Return the CSV file as a download
        return response()->stream($callback, 200, $headers);
    }

    public function scanBusinessCard(Request $request)
    {
        // Validate the uploaded image
        $request->validate([
            'business_card' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Upload business card image
        $file = $request->file('business_card');
        $fileName = time().'_'.$file->getClientOriginalName();
        $filePath = $file->move(public_path('uploads/business_cards'), $fileName);


        // Use Tesseract OCR to extract text from the image
        $ocr = new TesseractOCR(public_path('/uploads/business_cards/' . $fileName));
        $text = $ocr->run();

        // Extract relevant details from the text using regex
        [$first_name, $last_name] = $this->extractName($text);  // Modified to return first and last name
        $phone = $this->extractPhone($text);
        $email = $this->extractEmail($text);

        // Store the extracted information in the vcard table
        $contact = new UserContacts();
        $contact->user_id = Auth()->user()->id;
        $contact->first_name = $first_name;
        $contact->last_name = $last_name;
        $contact->phone = $phone;
        $contact->email = $email;
        $contact->save();

        // Vcard::create([
        //     'first_name' => $first_name,
        //     'last_name' => $last_name,
        //     'phone' => $phone,
        //     'email' => $email,
        //     'image_path' => $filePath,  // Store the image path
        // ]);

        // Return success message (you can use Toastr here)
        return redirect()->route('user.contact.view', $contact->id);
    }

    private function extractName($text)
    {
        $lines = explode("\n", $text);
        $name = $lines[0] ?? '';

        $nameParts = explode(' ', trim($name));

        $first_name = $nameParts[0] ?? '';
        $last_name = $nameParts[1] ?? '';

        return [$first_name, $last_name];
    }

    private function extractPhone($text)
    {
        preg_match('/(\+?\d{1,3}[-.\s]??\d{1,3}[-.\s]??\d{4,6})/', $text, $matches);
        return $matches[0] ?? '';
    }

    // Extract email using regex
    private function extractEmail($text)
    {
        preg_match('/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}\b/i', $text, $matches);
        return $matches[0] ?? '';
    }
    public function getSuggestions(Request $request)
{
    $query = $request->get('q');
    $type = $request->get('type');

    $suggestions = [];

    if ($type == 'job_title') {
        $suggestions = UserContacts::select('job_title')
            ->where('user_id', auth()->user()->id)
            ->where('job_title', 'LIKE', "%{$query}%")
            ->groupBy('job_title')
            ->get();
    } elseif ($type == 'company') {
        $suggestions = UserContacts::select('company')
            ->where('user_id', auth()->user()->id)
            ->where('company', 'LIKE', "%{$query}%")
            ->groupBy('company')
            ->get();
    }

    // Format response for Select2
    $results = $suggestions->map(function ($item) use ($type) {
        return ['id' => $item->$type, 'text' => $item->$type];
    });

    return response()->json(['results' => $results]);
}


}
