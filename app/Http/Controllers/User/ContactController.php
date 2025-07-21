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
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ContactController extends Controller
{
    public function index()
    {
        $title = __('main.contacts');
        $contacts = UserContacts::where('user_id', auth()->user()->id)->orderBy('id', 'desc')->get();
        return view('user.contact.index', compact('title', 'contacts'));
    }
    public function create()
    {
        $title = __('main.create_contact');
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
        $title = __('main.edit_contact');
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
        $contacts = UserContacts::where('user_id',Auth()->user()->id)->get();

        // Define the CSV file headers
        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=contacts.csv",
        ];

        // Callback to generate the CSV content
        $callback = function () use ($contacts) {
            $file = fopen('php://output', 'w');

            // Add the headers of each column
            fputcsv($file, ['First Name', 'Last Name', 'Email', 'Phone', 'Job Title', 'Company', 'Location', 'Message', 'Added By', 'Added At']);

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
        $request->validate([
            'business_card' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $file = $request->file('business_card');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $destinationPath = public_path('uploads/business_cards');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $fileName);
        $filePath = $destinationPath . '/' . $fileName;
        $setting = getSetting();

        // Send the image to OCR.Space API
        // $apiKey = 'K85266025788957'; // <-- Replace with your actual API key from OCR.Space
        $apiKey = $setting->ocr_api_key; // <-- Replace with your actual API key from OCR.Space
        if (empty($apiKey)) {
            return back()->withErrors([
                'business_card' => 'OCR API key is not configured. Please add the API key in settings before scanning a business card.'
            ]);
        }

        $response = $this->sendImageToOcrSpace($filePath, $apiKey);

        if (!$response || !$response['IsErroredOnProcessing'] && !empty($response['ParsedResults'])) {
            $text = $response['ParsedResults'][0]['ParsedText'] ?? '';

            $job_title = $this->extractJobTitle($text);
            list($first_name, $last_name) = $this->extractName($text);
            $phone = $this->extractPhone($text);
            $email = $this->extractEmail($text);
            $company = $this->extractCompanyName($text);
            $location = $this->extractLocation($text);
            // dd($response, $text, $first_name, $last_name, $job_title, $phone, $email, $company, $location);

            $contact = new UserContacts();
            $contact->user_id = Auth()->user()->id;
            $contact->first_name = $first_name;
            $contact->last_name = $last_name;
            $contact->phone = $phone;
            $contact->email = $email;
            $contact->job_title = $job_title;
            $contact->company = $company;
            $contact->location = $location;
            $contact->save();

            return redirect()->route('user.contact.view', $contact->id);
        } else {
            return back()->withErrors(['business_card' => 'OCR processing failed. Please try again.']);
        }
    }

    // Helper method to send image to OCR.Space
    private function sendImageToOcrSpace($filePath, $apiKey)
    {
        $curl = curl_init();

        $postFields = [
            'apikey' => $apiKey,
            'language' => 'eng',
            'isOverlayRequired' => 'false',
            'file' => new \CURLFile($filePath),
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.ocr.space/parse/image",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postFields,
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return null;
        }

        return json_decode($response, true);
    }

    private function extractName($text)
    {
        $first_name = null;
        $last_name = null;
        $lines = array_values(array_filter(preg_split('/\r\n|\r|\n/', $text)));

        $prefixes = '(Mr\.?|Md\.?|Dr\.?|Mrs\.?|Ms\.?)';

        foreach ($lines as $index => $line) {
            $line = trim($line);

            // Skip lines that are likely job titles, emails, phones, or URLs
            if (
                preg_match('/@|www\.|http|\+?\d/', $line) ||
                preg_match('/\b(Director|Manager|Engineer|Developer|Officer|Lead|Consultant)\b/i', $line)
            ) {
                continue;
            }

            // Match name with optional prefix, 2 or 3 words capitalized
            $pattern = '/^' . $prefixes . '?\s*([A-Z][a-zA-Z\.]+)\s+([A-Z][a-zA-Z]+)(\s+([A-Z][a-zA-Z]+))?$/';

            if (preg_match($pattern, $line, $matches)) {
                if (isset($matches[4])) {
                    // 3-word name e.g. "Md. Alamgir Hossain"
                    $first_name = trim(($matches[1] ?? '') . ' ' . $matches[2]);
                    $last_name = $matches[4];
                } else {
                    // 2-word name e.g. "Mr John Smith"
                    $first_name = trim(($matches[1] ?? '') . ' ' . $matches[2]);
                    $last_name = $matches[3] ?? $matches[2];
                }
                break;
            }
        }

        return [$first_name, $last_name];
    }




    private function extractJobTitle($text)
    {
        $lines = array_values(array_filter(preg_split('/\r\n|\r|\n/', $text)));

        // List of common job-related keywords (you can expand this)
        $job_keywords = [
            'Developer', 'Engineer', 'Manager', 'Director', 'Consultant', 'Officer',
            'Supervisor', 'Designer', 'Architect', 'Coordinator', 'Specialist',
            'Analyst', 'Executive', 'Lead', 'Head', 'Controller', 'Administrator'
        ];

        foreach ($lines as $line) {
            $cleanLine = trim($line);

            // Skip lines with emails, phones, urls, or too short/long
            if (preg_match('/@|www\.|http|\d/', $cleanLine) || strlen($cleanLine) < 3 || strlen($cleanLine) > 50) {
                continue;
            }

            foreach ($job_keywords as $keyword) {
                if (stripos($cleanLine, $keyword) !== false) {
                    return $cleanLine;
                }
            }
        }

        // Try to detect a line after the name line if the above fails
        for ($i = 0; $i < count($lines) - 1; $i++) {
            $current = trim($lines[$i]);
            $next = trim($lines[$i + 1]);

            if (preg_match('/^[A-Z][a-z]+(?:\s+[A-Z][a-z]+)+$/', $current) && !preg_match('/@|www\.|http|\d/', $next)) {
                return $next;
            }
        }

        return '';
    }

    private function extractPhone($text)
    {
        // Supports +1-xxx-xxx-xxxx, (xxx) xxx-xxxx, 0xxx xxx xxx
        preg_match_all('/\+?\d[\d\s\-]{9,}/', $text, $matches);

        if (!empty($matches[0])) {
            // Get the first number and normalize spaces
            return trim(preg_replace('/\s+/', ' ', $matches[0][0]));
        }

        return '';
    }

    private function extractCompanyName($text)
    {
        $lines = explode("\n", $text);
        $lines = array_map('trim', $lines);
        $lines = array_filter($lines); // remove empty lines

        foreach ($lines as $index => $line) {
            // Skip obvious personal lines
            if (preg_match('/(Director|Manager|Engineer|Consultant|gmail\.com|@|^\+?\d+)/i', $line)) {
                continue;
            }

            // Heuristic: if it appears before name or title and not long, it's likely the company
            if ($index < 3 && strlen($line) <= 40 && preg_match('/[A-Za-z&]/', $line)) {
                return $line;
            }

            // Also check common company keywords
            if (preg_match('/(Fashion|Solutions|Services|Exports|Imports|Technologies|Studio|Group|Holdings)/i', $line)) {
                return $line;
            }
        }

        return '';
    }

    private function extractLocation($text)
    {
        $lines = explode("\n", $text);
        $locationLines = [];

        foreach ($lines as $line) {
            $line = trim($line);

            // Skip lines that likely contain phone numbers or email/web
            if (preg_match('/\d{4,}/', $line) && preg_match('/@|\.com|www/i', $line)) {
                continue;
            }

            if (
                preg_match('/(Road|Street|Avenue|Panthapath|Lane|Block|Sector|Town|Dhaka|House|Floor|Building)/i', $line)
                || preg_match('/\d+\/\d+/i', $line)
            ) {
                $locationLines[] = $line;
            }
        }

        return !empty($locationLines) ? implode(', ', $locationLines) : '';
    }







    // public function scanBusinessCard(Request $request)
    // {
    //     $request->validate([
    //         'business_card' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
    //     ]);

    //     $file = $request->file('business_card');
    //     $fileName = time() . '_' . $file->getClientOriginalName();
    //     // $filePath = public_path('uploads/business_cards/' . $fileName);

    //     // $image = Image::make($file->getRealPath())
    //     //     ->greyscale()
    //     //     ->contrast(20)
    //     //     ->sharpen(15)
    //     //     ->resize(1000, null, function ($constraint) {
    //     //         $constraint->aspectRatio();
    //     //     })
    //     //     ->save($filePath);
    //      $destinationPath = public_path('uploads/business_cards');

    //     if (!file_exists($destinationPath)) {
    //         mkdir($destinationPath, 0755, true);
    //     }

    //     // Move the uploaded file first
    //     $file->move($destinationPath, $fileName);

    //     $filePath = $destinationPath . '/' . $fileName;

    //     // Now use Intervention on the saved file
    //     $image = Image::make($filePath)
    //         ->greyscale()
    //         ->contrast(20)
    //         ->sharpen(15)
    //         ->resize(1000, null, function ($constraint) {
    //             $constraint->aspectRatio();
    //         })
    //         ->save($filePath);

    //     $ocr = new TesseractOCR($filePath);
    //     $text = $ocr->lang('eng')
    //         ->psm(6)
    //         ->config('tessedit_char_whitelist', 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@. ')
    //         ->run();
    //     // dd($text);

    //     list($first_name, $last_name) = $this->extractName($text);

    //     $job_title = $this->extractJobTitle($text);
    //     $phone = $this->extractPhone($text);
    //     $email = $this->extractEmail($text);
    //     $company = $this->extractCompanyName($text);
    //     $location = $this->extractLocation($text);


    //     // dd($first_name, $last_name, $job_title, $phone, $email, $company, $location, $text);

    //     $contact = new UserContacts();
    //     $contact->user_id = Auth()->user()->id;
    //     $contact->first_name = $first_name;
    //     $contact->last_name = $last_name;
    //     $contact->phone = $phone;
    //     $contact->email = $email;
    //     $contact->job_title = $job_title;
    //     $contact->save();

    //     return redirect()->route('user.contact.view', $contact->id);
    // }


    // private function extractName($text)
    // {
    //     $first_name = null;
    //     $last_name = null;
    //     $lines = array_values(array_filter(preg_split('/\r\n|\r|\n/', $text)));
    //     foreach ($lines as $index => $line) {
    //         $line = trim($line);
    //         if (preg_match('/^[A-Za-z]+(\s[A-Za-z]+)*$/', $line)) {
    //             if (!$first_name) {
    //                 $first_name = $line;
    //             } else if (!$last_name) {
    //                 $last_name = $line;
    //                 break;
    //             }
    //         }
    //         if ($index < count($lines) - 1 && !$first_name && !$last_name) {
    //             $combinedName = trim($line . ' ' . $lines[$index + 1]);
    //             if (preg_match('/^[A-Za-z]+(\s[A-Za-z]+)*$/', $combinedName)) {
    //                 $nameParts = explode(' ', $combinedName, 2);
    //                 $first_name = $nameParts[0];
    //                 $last_name = $nameParts[1] ?? null;
    //                 break;
    //             }
    //         }
    //     }
    //     if (!$last_name && $first_name) {
    //         $nameParts = explode(' ', $first_name, 2);
    //         $first_name = $nameParts[0];
    //         $last_name = $nameParts[1] ?? null;
    //     }

    //     return [$first_name, $last_name];
    // }


    // private function extractJobTitle($text)
    // {
    //     $lines = explode("\n", $text);

    //     foreach ($lines as $line) {
    //         if (preg_match('/(Developer|Engineer|Manager|Director|Consultant|Officer|Supervisor|Designer|Architect|Coordinator|Specialist)/i', $line)) {
    //             $titleParts = preg_split('/( at | in | - |,| @ | R | LTD | Co | Pvt )/i', $line);
    //             return trim($titleParts[0]);
    //         }
    //     }

    //     return '';
    // }

    // private function extractCompanyName($text)
    // {
    //     $lines = explode("\n", $text);
    //     $companyNames = [];

    //     foreach ($lines as $line) {
    //         $line = trim($line);
    //         if (preg_match('/(Inc\.|Ltd\.|Corp\.|Company|LLC|Co\.|Pvt\.|Sdn\.|Group|Associates|Limited|Traders|Holdings|Services|Solutions)/i', $line)) {
    //             $companyNames[] = $line;
    //             continue;
    //         }

    //         if (
    //             preg_match('/\b([A-Z][a-z]+(?:\s+[A-Z][a-z]+)*)\b/', $line) &&
    //             !preg_match('/\b[A-Z][a-z]*\s[A-Z][a-z]*\b/', $line) &&
    //             !preg_match('/(Developer|Engineer|Manager|Director|Consultant|Officer|Supervisor|Designer|Architect|Coordinator|Specialist)/i', $line)
    //         ) {
    //             $companyNames[] = $line;
    //         }
    //     }
    //     return !empty($companyNames) ? trim($companyNames[0]) : '';
    // }


    // private function extractLocation($text)
    // {
    //     $lines = explode("\n", $text);
    //     $location = '';

    //     $locationPatterns = [
    //         '/\d+\s+[A-Za-z0-9\s]+(?:Road|Street|Avenue|Boulevard|Lane|Way|Pkwy|Dr|Ct|Cir|Ter|Pl|Sq|Place|Terrace|Crescent|Highway|Expressway|Parkway)/i', // Common street patterns
    //         '/\b(?:[A-Z][a-z]*\s?)+,?\s*(?:[A-Z][a-z]*\s?)+,?\s*[A-Z]{2}\s*\d{5}(-\d{4})?\b/',
    //         '/[A-Z][a-z]+,\s*[A-Z]{2}/',
    //     ];

    //     foreach ($lines as $line) {
    //         $line = trim($line);
    //         if (!empty($line)) {
    //             $location .= ' ' . $line;
    //         }
    //         foreach ($locationPatterns as $pattern) {
    //             if (preg_match($pattern, trim($location), $matches)) {
    //                 return trim($matches[0]);
    //             }
    //         }
    //     }

    //     return '';
    // }


    // private function extractPhone($text)
    // {
    //     preg_match('/(?:\+?\d{1,3}[-.\s]?)?(0?\d{1,4}[-.\s]?\d{3}[-.\s]?\d{3})/', $text, $matches);

    //     if (isset($matches[1])) {
    //         $localNumber = preg_replace('/^(?:\+?\d{1,3}[-.\s]?)?|^0+/', '', $matches[0]);
    //         return $localNumber;
    //     }

    //     return '';
    // }

    private function extractEmail($text)
    {
        preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}/', $text, $matches);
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
