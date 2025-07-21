<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\TicketMail;
use App\Models\Setting;
use App\Models\SupportTicket;
use App\Models\SupportTicketDetail;
use App\Models\SupportTicketFile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class SupportController extends Controller
{
    public function index()
    {
        $title = __('main.Support');
        $supports = SupportTicket::where('user_id', auth()->user()->id)->latest()->get();
        return view('user.support_contact', compact('title', 'supports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'files.*' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:10240', // max size 10MB
        ]);

        try {
            $support_ticket = new SupportTicket();
            $support_ticket->user_id = Auth()->user()->id;
            $support_ticket->created_by = Auth()->user()->id;
            $support_ticket->ticket_number = SupportTicket::generateNumber(1000); // Generate order number
            $support_ticket->subject = $request->subject;
            $support_ticket->date = Carbon::now()->today();
            $support_ticket->status = 0;
            $support_ticket->priority = $request->priority;
            $support_ticket->save();

            $support_ticket_details = new SupportTicketDetail();
            $support_ticket_details->ticket_id = $support_ticket->id;
            $support_ticket_details->user_id = Auth()->user()->id;
            $support_ticket_details->created_by = Auth()->user()->id;
            $support_ticket_details->message = $request->message;
            $support_ticket_details->save();

            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $support_ticket_file = new SupportTicketFile();
                    $support_ticket_file->support_ticket_detail_id = $support_ticket_details->id;
                    $support_ticket_file->created_by = Auth()->user()->id;

                    // Upload and save the new files
                    $original_file_name = $file->getClientOriginalName();
                    $formatted_file_name = ucwords(str_replace('-', ' ', $original_file_name));

                    $fileName = time() . '-' . $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $file_path = 'uploads/ticket_files';
                    $file->move(public_path($file_path), $fileName);
                    $filePath = $file_path . '/' . $fileName;

                    $support_ticket_file->file_name = $formatted_file_name;
                    $support_ticket_file->file_path = $filePath;
                    $support_ticket_file->file_ext = $extension;

                    $support_ticket_file->save();
                }
            }


            $setting = Setting::first();

            $logoPath = public_path($setting->site_logo); // Full server path
            $logoMimeType = mime_content_type($logoPath); // e.g., "image/png"
            $logoData = base64_encode(file_get_contents($logoPath));
            $base64Image = "data:{$logoMimeType};base64,{$logoData}";
            $body = "A support ticket has been created #{$support_ticket->ticket_number}. Please check the ticket for further details.";

            $data = [
                'greeting' => 'Hi',
                'body' => $body,
                'msg' => $request->message,
                'link' => "Click here to view to the message: <a href='" . route('admin.support.view', $support_ticket->id) . "'>View Ticket</a>",
                'site_name' => $setting->site_name ?? config('app.name'),
                'site_url' => url('/'),
                'site_logo' => $base64Image, // Now using base64 embedded image
                'footer' => 1,
            ];

            try {
                Mail::to($setting->email)->send(new TicketMail($data));
            } catch (\Exception $e) {
                // dd($e);
                Log::alert('Support mail not sent. Error: ' . $e->getMessage());
            }
        } catch (\Throwable $th) {
            dd($th); // In production, you'd want to log this error.
            Toastr::error(trans('Failed to store Support Ticket'));
            return redirect()->back();
        }

        Toastr::success(trans('Support Ticket Saved Successfully'));
        return redirect()->route('user.support.index');
    }


    public function view($id)
    {
        $title = __('main.support_ticket');
        $support = SupportTicket::with('user', 'supportDetails.supportFiles')->find($id);
        // dd($support);
        return view('user.support.message', compact('title', 'support'));
    }

    public function messageStore(Request $request)
    {
        // Find the support ticket
        $support_ticket = SupportTicket::find($request->ticket_id);

        // Check if the ticket status is 3 or 4
        if (in_array($support_ticket->status, [2, 3])) {
            Toastr::error(trans('This support ticket is closed, cannot accept messages.'));
            return redirect()->back();
        }

        // dd($request->all());
        $validated = $request->validate([
            'files.*' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:10240', // max size 10MB
            'message' => 'required_without:files|nullable', // Required if no files are uploaded
        ]);

        try {

            // $support_ticket = SupportTicket::find($request->ticket_id);
            // $support_ticket->status = 0;
            // $support_ticket->save();

            $support_ticket_details = new SupportTicketDetail();
            $support_ticket_details->ticket_id = $request->ticket_id;
            $support_ticket_details->user_id = Auth()->user()->id;
            $support_ticket_details->created_by = Auth()->user()->id;
            $support_ticket_details->message = $request->message;
            $support_ticket_details->save();

            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $support_ticket_file = new SupportTicketFile();
                    $support_ticket_file->support_ticket_detail_id = $support_ticket_details->id;
                    $support_ticket_file->created_by = Auth()->user()->id;

                    // Upload and save the new files
                    $original_file_name = $file->getClientOriginalName();
                    $formatted_file_name = ucwords(str_replace('-', ' ', $original_file_name));

                    $fileName = time() . '-' . $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $file_path = 'uploads/ticket_files';
                    $file->move(public_path($file_path), $fileName);
                    $filePath = $file_path . '/' . $fileName;

                    $support_ticket_file->file_name = $formatted_file_name;
                    $support_ticket_file->file_path = $filePath;
                    $support_ticket_file->file_ext = $extension;

                    $support_ticket_file->save();
                }
            }


        } catch (\Throwable $th) {
            dd($th); // In production, you'd want to log this error.
            Toastr::error(trans('Failed to store Support Ticket'));
            return redirect()->back();
        }

        Toastr::success(trans('Support Ticket Saved Successfully'));
        return redirect()->back();
    }

}
