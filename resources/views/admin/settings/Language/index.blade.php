@extends('admin.layouts.master')
@section('settings_menu', 'menu-open')
@section('language', 'active')
@section('title') {{ $data['title'] ?? '' }} @endsection
@push('style')
    <style>
        .file-upload {
            position: relative;
            display: flex;
            align-items: center;
            border: 2px dashed #007bff;
            border-radius: 5px;
            /* padding: 12px; */
            cursor: pointer;
            transition: background-color 0.3s, border-color 0.3s;
            margin-top: 10px;
        }

        .file-upload:hover {
            background-color: #f0f8ff;
            border-color: #0056b3;
        }

        .file-input {
            display: none;
            /* Hide the original file input */
        }

        .file-label {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #007bff;
            font-weight: bold;
            padding: 25px;
        }

        .file-label-text {
            flex-grow: 1;
        }

        .file-label-icon {
            margin-left: 10px;
            color: #007bff;
        }

        #file-name {
            font-weight: bold;
            /* Make it stand out */
            color: #28a745;
            /* Change color to green to indicate success */
        }

        /* Optional: style for the modal */
        .modal-body {
            padding: 20px;
        }
    </style>
@endpush
@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-8 col-sm-10">
                                        <h3 class="card-title mr-2">{{ __('main.manage') }} {{ $data['title'] ?? '' }} </h3>
                                        (<span class="text-muted">
                                            {{ __('main.after_create_language_note') }}
                                        </span>)
                                    </div>
                                    <div class="col-4 col-sm-2">
                                        <div class="float-right">
                                            @if (Auth::user()->can('admin.blog-category.index'))
                                                <a href="javascript:void(0)" data-toggle="modal"
                                                    data-target="#addLanguageModal"
                                                    class="btn btn-primary btn-sm">{{ __('main.add_new') }}</a>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th width='5%'>SL</th>
                                            <th width='20%'>{{ __('main.name') }}</th>
                                            <th width='20%'>{{ __('main.code') }}</th>
                                            <th width='20%'>{{ __('main.flag') }}</th>
                                            <th width='20%'>{{ __('main.direction') }}</th>
                                            <th width='20%'>{{ __('main.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data['rows']) && count($data['rows']) > 0)
                                            @foreach ($data['rows'] as $key => $row)
                                                <tr>
                                                    <td class=" py-0">{{ $key + 1 }}</td>
                                                    <td class="px-3 py-0">{{ $row->name }}</td>
                                                    <td class="px-3 py-0">{{ $row->iso_code }}</td>
                                                    <td class="px-3 py-0">
                                                        <img src="{{ asset($row->icon) }}" class="img-fluid" alt="" width="50">
                                                        {{-- <span class="flag-icon flag-icon-{{ $row->icon }} flag-icon-squared"></span> --}}
                                                    </td>
                                                    <td class="px-3 py-0">
                                                        {{ $row->direction }}

                                                    </td>
                                                    <td class="px-3 py-0">
                                                        <div class="dropdown ml-1">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                                type="button" data-toggle="dropdown" aria-expanded="false">
                                                                {{ __('main.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                @if (Auth::user()->can('admin.settings.language.edit'))
                                                                    <a href="javascript:void(0)" class="dropdown-item edit"
                                                                        data-id="{{ $row->id }}">
                                                                        <i class="fa-regular fa-pen-to-square"></i>
                                                                        {{ __('main.edit') }}
                                                                    </a>
                                                                @endif

                                                                @if (Auth::user()->can('admin.settings.language.delete'))
                                                                    <a href="{{ route('admin.settings.language.delete', $row->id) }}"
                                                                        id="deleteData" class="dropdown-item">
                                                                        <i class="fa-solid fa-trash-can"></i>
                                                                        {{ __('main.delete') }}
                                                                    </a>
                                                                @endif
                                                                @if (Auth::user()->can('admin.settings.language.edit'))
                                                                    {{-- @if ($row->iso_code != 'en') --}}
                                                                        <a href="javascript:void(0)"
                                                                            class="dropdown-item upload-lang-file-btn"
                                                                            data-id="{{ $row->id }}">
                                                                            <i class="fa-solid fa-file-arrow-up"></i>
                                                                            {{ __('main.upload_lang_file') }}
                                                                        </a>
                                                                    {{-- @endif --}}
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- create modal --}}
    <div class="modal fade" id="addLanguageModal" tabindex="-1" aria-labelledby="addLanguageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addLanguageModalLabel">{{ __('main.add_language') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.settings.language.store') }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="name" class="form-label">{{ __('main.language_name') }} <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                class="form-control" placeholder="{{ __('main.language_name') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="code" class="form-label">{{ __('main.language_code') }} <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="code" id="code" value="{{ old('code') }}"
                                class="form-control" placeholder="{{ __('main.language_code') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="direction" class="form-label">{{ __('main.direction') }} <span
                                    class="text-danger">*</span></label>
                            <select name="direction" id="direction" class="form-control">
                                <option value="" class="d-none">--Select Direction--</option>
                                <option value="ltr">ltr</option>
                                <option value="rtl">rtl</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="icon" class="form-label">{{ __('main.flag') }} <span
                                    class="text-danger">(recommend size: 50*50)</span></label>
                            <input type="file" name="icon" id="icon" value="{{ old('icon') }}"
                                class="form-control" placeholder="{{ __('main.flag') }}" accept="image/*" required>
                        </div>
                        <div class="form-group float-right">
                            <button type="button" class="btn btn-danger"
                                data-dismiss="modal">{{ __('main.cancel') }}</button>
                            <button type="submit" class="btn btn-success">{{ __('main.add_language') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- edit modal --}}
    <div class="modal fade" id="editLanguageModal" tabindex="-1" aria-labelledby="editLanguageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editLanguageModalLabel">Edit Language</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div id="modal_body"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- upload language File --}}
    <!-- Language File Upload Modal -->
    <div class="modal fade" id="uploadLangFileModal" tabindex="-1" role="dialog"
        aria-labelledby="uploadLangFileLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.settings.language.upload') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="language_id" id="language_id">
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadLangFileLabel">{{ __('main.upload_lang_file') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Close">
                        </button>
                    </div>
                    <div class="modal-body pt-5 pb-5">
                        <div class="form-group">
                            <label for="lang_file" class="form-label">{{ __('main.choose_file') }}</label>
                            <div class="file-upload">
                                <input type="file" name="lang_file" id="lang_file" class="file-input" required>
                                <label class="file-label" for="lang_file">
                                    <span class="file-label-text">Choose file</span>
                                    <span class="file-label-icon"><i class="fas fa-upload"></i></span>
                                </label>
                            </div>
                            <small class="form-text text-muted">Accepted formats: .php</small>
                            {{-- <label for="lang_file">{{ __('main.choose_file') }}</label>
                            <input type="file" name="lang_file" id="lang_file" class="form-control" required> --}}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('main.cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('main.upload') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection
@push('script')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.5.0/css/flag-icon.min.css">
    <script type="text/javascript">
        $(document).on('click', '.edit', function() {
            let cat_id = $(this).data('id');
            $.get('language/' + cat_id + '/edit', function(data) {
                console.log(data);
                $('#editLanguageModal').modal('show');
                $('#modal_body').html(data);
            });
        });

        $(document).ready(function() {
            $('.upload-lang-file-btn').on('click', function() {
                var languageId = $(this).data('id');
                $('#language_id').val(languageId); // Set the language ID in the modal's form
                $('#uploadLangFileModal').modal('show'); // Open the modal
            });
        });
        $(document).ready(function() {
            $('#lang_file').on('change', function() {
                // Get the file name
                var fileName = $(this).val().split('\\').pop(); // For Windows support
                // Update the label text and file name display
                $('.file-label-text').text(fileName);
                $('#file-name').text(fileName);
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            @if (session('download_url'))
                // Show alert
                alert("Language added successfully. Downloading the language file...");

                // Trigger file download
                window.location.href = "{{ session('download_url') }}";
            @endif
        });
    </script>
@endpush
