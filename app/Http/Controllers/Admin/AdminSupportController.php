<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportTicketDetail;
use App\Models\SupportTicketFile;
use Carbon\Carbon;
use Brian2694\Toastr\Facades\Toastr;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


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
        $data['row'] = SupportTicket::with('supportDetails.supportFiles', 'user')->findOrFail($id);
        // dd($data['row']);
        return view('admin.support.view', $data);
    }

    public function delete($id)
    {
        try {
            // Find the support ticket by ID or fail if not found
            $ticket = SupportTicket::findOrFail($id);

            // Check if there are associated support details and support files
            if ($ticket->supportDetails) {
                // Delete associated files first
                foreach ($ticket->supportDetails->supportFiles as $file) {
                    $filePath = public_path($file->file_path);
                    if (File::exists($filePath)) {
                        File::delete($filePath); // Delete the file
                    }
                    $file->delete(); // Delete the file record from the database
                }
                // Delete the support details (ticket detail)
                $ticket->supportDetails->delete();
            }

            // Delete the main support ticket
            $ticket->delete();
            return redirect()->route('admin.support.index');

        } catch (\Exception $e) {
            Toastr::error(__('main.delete_error'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.support.index');
        }

    }
}
