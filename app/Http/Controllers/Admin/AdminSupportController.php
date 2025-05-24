<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TicketMail;
use App\Models\Setting;
use App\Models\SupportTicket;
use App\Models\SupportTicketDetail;
use App\Models\SupportTicketFile;
use Carbon\Carbon;
use Brian2694\Toastr\Facades\Toastr;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;


class AdminSupportController extends Controller
{
    public function index()
    {
        $data['title'] = __('main.Support');
        $data['supports'] = SupportTicket::latest()->get();
        return view('admin.support.index', $data);
    }

    public function view($id)
    {
        $data['title'] = __('main.support_details');
        $data['support'] = SupportTicket::with('supportDetails.supportFiles', 'user', 'supportDetails.admin')->findOrFail($id);
        // dd($data['row']);
        return view('admin.support.view', $data);
    }

    public function delete($id)
    {
        try {
            // Find the support ticket by ID or fail if not found
            $ticket = SupportTicket::with('supportDetails.supportFiles', 'user')->findOrFail($id);

            // Check if there are associated support details and support files
            if ($ticket->supportDetails) {
                foreach ($ticket->supportDetails as $supportDetail) {
                    // Check if there are associated files for each supportDetail
                    if ($supportDetail->supportFiles) {
                        // Delete associated files first
                        foreach ($supportDetail->supportFiles as $file) {
                            $filePath = public_path($file->file_path);
                            if (File::exists($filePath)) {
                                File::delete($filePath); // Delete the file
                            }
                            $file->delete(); // Delete the file record from the database
                        }
                    }
                    // Delete the support detail (ticket detail)
                    $supportDetail->delete();
                }
            }

            // Delete the main support ticket
            $ticket->delete();
            Toastr::error(__('Deleted Successfully'), 'Success', ["positionClass" => "toast-top-end"]);
            return redirect()->route('admin.support.index');

        } catch (\Exception $e) {
            // dd($e);
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.support.index');
        }
    }

    public function messageStore(Request $request)
    {
        $validated = $request->validate([
            'files.*' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:10240', // max size 10MB
            'message' => 'required_without:files|nullable', // Required if no files are uploaded
        ]);
        try {

            $support_ticket = SupportTicket::find($request->ticket_id);
            $support_ticket->status = 1;
            $support_ticket->save();

            $support_ticket_details = new SupportTicketDetail();
            $support_ticket_details->ticket_id = $support_ticket->id;
            $support_ticket_details->admin_id = $request->admin_id;
            $support_ticket_details->user_id = $support_ticket->user_id;
            $support_ticket_details->created_by = $request->admin_id;
            $support_ticket_details->message = $request->message;
            $support_ticket_details->save();


            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $support_ticket_file = new SupportTicketFile();
                    $support_ticket_file->support_ticket_detail_id = $support_ticket_details->id;
                    $support_ticket_file->created_by = $request->admin_id;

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
            $body = "Admin has replied to your support ticket #{$support_ticket->ticket_number}. Please check the ticket for further details.";

            $data = [
                'greeting' => 'Hi, ' . $support_ticket->user->name . ' ' . $support_ticket->user->last_name,
                'body' => $body,
                'msg' => $request->message,
                'link' => "Click here to view to the message: <a href='" . route('user.support.view', $support_ticket->id) . "'>View Ticket</a>",
                'site_name' => $setting->site_name ?? config('app.name'),
                'site_url' => url('/'),
                'site_logo' => $base64Image, // Now using base64 embedded image
                'footer' => 1,
            ];

            try {
                Mail::to($support_ticket->user->email)->send(new TicketMail($data));
            } catch (\Exception $e) {
                Log::alert('Support mail not sent. Error: ' . $e->getMessage());
            }
        } catch (\Throwable $th) {
            dd($th); // In production, you'd want to log this error.
            Toastr::error(trans('Failed to send message'));
            return redirect()->back();
        }

        Toastr::success(trans('Message Sent'));
        return redirect()->back();
    }

    public function updateStatus(Request $request)
    {
        $support = SupportTicket::findOrFail($request->id);
        $support->status = $request->status;
        $support->save();

        return response()->json([
            'success' => true,
            'status' => $support->status,
            'message' => 'Status updated successfully!',
        ]);
    }

}
