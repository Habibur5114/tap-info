<?php

namespace App\Http\Controllers\Admin;

use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{

    protected $lang;
    public $user;

    public function __construct(Language $lang)
    {
        $this->lang     = $lang;
        $this->middleware(function ($request, $next) {
            $this->user = Auth::guard('admin')->user();
            return $next($request);
        });
    }


    public function index()
    {
        if (is_null($this->user) || !$this->user->can('admin.settings.language')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $data['title']  = __('main.language_list');
        $data['rows']   = Language::all();

        return view('admin.settings.language.index', compact('data'));
    }

    public function store(Request $request)
    {
        if (is_null($this->user) || !$this->user->can('admin.settings.language.store')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $this->validate($request, [
            'name'          => 'required|unique:languages',
            'code'          => 'required|max:10',
            'direction'     => 'required',
            'icon'          => 'required|file|image',
        ]);
        // dd($request->all());

        DB::beginTransaction();
        try {

            $language = new Language();
            $language->name         = $request->name;
            $language->iso_code     = $request->code;
            // $language->icon         = $request->icon;
            $language->direction    = $request->direction;

            if ($request->hasFile('icon')) {
                $file = $request->file('icon');
                $filename = time() . '-' . $file->getClientOriginalName();
                $file->move(public_path('uploads/languages'), $filename);
                $language->icon = 'uploads/languages/' . $filename;
            }

            $language->save();

            DB::commit();


            $langFolder = resource_path('lang/' . $request->code);

            if (!File::exists($langFolder)) {
                File::makeDirectory($langFolder, 0755, true);
            }

            // Prepare the file for download (main.php from resources/lang/en/)
            $sourceFile = resource_path('lang/en/main.php');
            if (File::exists($sourceFile)) {
                return redirect()->back()->with([
                    'download_url' => route('admin.settings.language.download', ['file' => 'main.php']),
                    'success' => __('main.language_added_successfully'),
                ]);
            }
        } catch (\Exception $e) {
            DB::rollback();
            // dd($e);
            Toastr::error(trans('Language not Created !'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->back();
        }

        Toastr::success(trans('Language Added Successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        returnredirect()->back();
    }

    public function downloadMainFile($file)
    {
        $sourceFile = resource_path("lang/en/{$file}");
        return response()->download($sourceFile, $file);
    }
    

    public function edit($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.settings.language.edit')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $language = Language::find($id);
        $html = view('admin.settings.language.edit', compact('language'))->render();
        return response()->json($html);
    }


    public function update(Request $request, $id)
    {
        if (is_null($this->user) || !$this->user->can('admin.settings.language.edit')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $this->validate($request, [
            'name'   => 'unique:languages,name,' . $id,
        ]);

        DB::beginTransaction();
        try {
            $language = Language::find($id);
            $language->name         = $request->name;
            $language->iso_code     = $request->code;
            $language->direction    = $request->direction;
            if ($request->hasFile('icon')) {
                // Remove old icon if it exists
                if ($language->icon && File::exists(public_path($language->icon))) {
                    File::delete(public_path($language->icon));
                }

                // Upload new icon
                $file = $request->file('icon');
                $filename = time() . '-' . $file->getClientOriginalName();
                $file->move(public_path('uploads/languages'), $filename);

                // Save the path with the filename
                $iconPath = 'uploads/languages/' . $filename;
                $language->icon = $iconPath;
            }
            $language->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            // dd($e);
            Toastr::error(trans('Language not Created !'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->back();
        }
        Toastr::success(trans('Language Updated Successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->back();
    }


    public function delete($id)
    {
        if (is_null($this->user) || !$this->user->can('admin.settings.language.delete')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        DB::beginTransaction();
        try {
            $language = Language::find($id);

            if ($language->icon && File::exists(public_path($language->icon))) {
                File::delete(public_path($language->icon));
            }

            $langFolder = resource_path('lang/' . $language->iso_code);
            if (File::exists($langFolder)) {
                File::deleteDirectory($langFolder); // Delete the entire language folder
            }

            $language->delete();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(trans('Language not Deleted !'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.settings.language');
        }
        DB::commit();
        Toastr::success(trans('Language Deleted Successfully !'), 'Success', ["positionClass" => "toast-top-center"]);
        return redirect()->route('admin.settings.language');
    }

    public function upload(Request $request)
    {
        if (is_null($this->user) || !$this->user->can('admin.settings.language.edit')) {
            abort(403, 'Sorry !! You are Unauthorized.');
        }

        $this->validate($request, [
            'language_id' => 'required|exists:languages,id',
            'lang_file'   => 'required|file',
        ]);

        DB::beginTransaction();
        try {
            $language = Language::findOrFail($request->language_id);
            $langFolder = resource_path('lang/' . $language->iso_code);

            // Check if the language folder exists
            if (!File::exists($langFolder)) {
                Toastr::error(trans('The language folder does not exist!'), 'Error', ["positionClass" => "toast-top-center"]);
                return redirect()->route('admin.settings.language');
            }


            $existingFile = $langFolder . '/main.php';
            if (File::exists($existingFile)) {
                File::delete($existingFile); // Delete the existing main.php file
            }
            // Handle the file upload
            $file = $request->file('lang_file');
            $filename = 'main.php';
            $file->move($langFolder, $filename);

            DB::commit();
            Toastr::success(trans('Language File Uploaded Successfully!'), 'Success', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.settings.language');
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error(trans('Language File Upload Failed!'), 'Error', ["positionClass" => "toast-top-center"]);
            return redirect()->route('admin.settings.language');
        }
    }
}
