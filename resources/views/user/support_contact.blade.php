@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('support', 'active')

@push('style')
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.Support') }}</li>
@endsection

@section('content')

    <div class="content">
        <div class="container pt-3">
            <div class="row">
                <div class="col-12">
                    <div class="pt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card card_bg p-4 mb-3 mb-md-4">
                                    <div class="">
                                        <div>
                                            <p class="title_head mb-0">{{ __('main.have_a_question') }}</p>
                                            <p class="title_head">{{ __('main.check_out_our_help_center') }}</p>
                                        </div>
                                        <div>
                                            <a href="{{ route('frontend.help.center') }}" target="_blank"
                                                class="btn btn-primary">
                                                {{ __('main.open_help_center') }}
                                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card card_bg p-4">
                                    <div class="">
                                        <div>
                                            <p class="title_head mb-0">
                                                {{ __('main.want_to_get_the_most_out_of_taponline') }}</p>
                                            <p class="title_head">
                                                {{ __('main.explore_helpful_tips_and_tricks_in_our_blog') }}</p>
                                        </div>
                                        <div>
                                            <a href="{{ route('frontend.blogs') }}" target="_blank"
                                                class="btn btn-light border">
                                                {{ __('main.taponlink_blog') }} <i
                                                    class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row pt-3 pb-5">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <h4 class="card-title">{{ __('main.contact_taponlink') }}</h4>
                                
                                    <a class="btn btn-primary pull-right"
                                    href="{{ route('user.support.index') }}?type=create">Create New
                                    Ticket</a>

                             

                            </div>
                            <div class="card-body">
                                {{-- <div class="d-flex justify-content-center my-4">                       
                                <button class="btn btn-outline-secondary rounded-pill text-center" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#tableCollapse" aria-expanded="false"
                                    aria-controls="tableCollapse">
                                    {{ __('main.see_all_tickets') }} 
                                </button>
                            </div> --}}

                                @if (count($supports) == 0 || request()->get('type') == 'create')
                                    <div class="row">
                                        
                                        <div class="col-md-12">
                                        
                                            <p class="text-muted mb-0"><i class="fa-solid fa-circle-info"></i>
                                                {{ __('main.for_bugs_suggestions_feedback_and_other') }}</p>
                                            <p class="text-muted text-sm">{{ __('main.submit_an_issue') }}</h5>
                                            <form action="{{ route('user.support.store') }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf

                                                <div class="row">

                                                    <div class="col-md-6 mb-2">
                                                        <label for="subject" class="form-label">{{__('main.subject')}} <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="subject"
                                                            placeholder="{{__('main.subject')}}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label for="priority" class="form-label">{{__('main.priority')}} <span
                                                                class="text-danger">*</span></label>
                                                        <select name="priority" class="form-control">
                                                            <option value="Low">{{__('main.low')}}</option>
                                                            <option value="Medium">{{__('main.medium')}}</option>
                                                            <option value="High">{{__('main.high')}}</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-12 mb-2">
                                                        <label for="subject" class="form-label">{{__('main.message')}} <span
                                                                class="text-danger">*</span></label>
                                                        <textarea name="message" id="" class="form-control" cols="5" rows="5" name="message"
                                                            placeholder="{{ __('main.describe_your_issue_concern_or_suggestion_here_to_get_in_touch_with_our_support_team') }}"
                                                            required></textarea>

                                                    </div>

                                                    <div class="col-md-6 mb-2">
                                                        <label for="fileInputLabel" class="form-label">{{__('main.upload_file')}}</label>
                                                        <input type="file" class="form-control" name="files[]"
                                                            id="fileInput" accept="image/*, .pdf, .doc, .docx" multiple>
                                                        <ul id="fileList" class="mt-2 pl-0"></ul>
                                                    </div>
                                                </div>

                                                <div class="d-flex align-items-center justify-content-between mt-3">
                                                    <div>

                                                    </div>
                                                    <div>
                                                        <button class="btn btn-primary">
                                                            {{ __('main.Submit') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                    </div>
                                @else
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="cards table-responsive ml-2 mr-2 mb-2">
                                                <table id="dataTables" class="table">
                                                    <thead>
                                                   
                                                        <tr>
                                                            <th>{{ __('main.sl') }}</th>
                                                            <th>{{ __('main.number') }}</th>
                                                            <th>{{ __('main.subject') }}</th>
                                                            <th>{{ __('main.status') }}</th>
                                                            <th>{{ __('main.priority') }}</th>
                                                            <th>{{ __('main.date') }}</th>
                                                            <th>{{ __('main.action') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($supports as $key => $row)
                                                            <tr class="position-relative overflow-hidden">
                                                                <td>{{ $key + 1 }}</td>
                                                                <td>{{ $row->ticket_number ?? null }}</td>
                                                                <td>{{ $row->subject ?? null }}</td>
                                                                <td>
                                                                    @if ($row->status == '0')
                                                                        <span
                                                                            class="text-primary">{{ __('main.pending') }}</span>
                                                                    @elseif ($row->status == '1')
                                                                        <span
                                                                            class="text-warning">{{ __('main.open') }}</span>
                                                                    @elseif ($row->status == '2')
                                                                        <span
                                                                            class="text-danger">{{ __('main.reject') }}</span>
                                                                    @elseif ($row->status == '3')
                                                                        <span
                                                                            class="text-dark">{{ __('main.close') }}</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if ($row->priority == 'Low')
                                                                        <span
                                                                            class="text-primary">{{__('main.low')}}</span>
                                                                    @elseif ($row->priority == 'Medium')
                                                                        <span
                                                                            class="text-warning">{{__('main.medium')}}</span>
                                                                    @elseif ($row->priority == 'High')
                                                                        <span
                                                                            class="text-danger">{{__('main.high')}}</span>
                                                                    @endif
                                                                </td>

                                                                <td style="min-width: 110px">
                                                                    <span>{{ date('M d, Y', strtotime($row->created_at)) }}</span>
                                                                    <small
                                                                        style="display: block">{{ date('h:i A', strtotime($row->created_at)) }}</small>
                                                                </td>
                                                                <td>
                                                                    <a href="{{ route('user.support.view', $row->id) }}"
                                                                        class="btn btn-sm btn-outline-info">

                                                                        {{ __('main.view') }}
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>


                                @endif


                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        </div>

        <style>
            #fileList .file-card {
                display: flex;
                align-items: center;
                justify-content: space-between;
                background-color: #f8f9fa;
                border: 1px solid #ddd;
                border-radius: 5px;
                padding: 10px;
                margin-bottom: 10px;
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            }

            .file-card a {
                color: #007bff;
                text-decoration: none;
                font-weight: bold;
            }

            .file-card a:hover {
                color: #0056b3;
            }

            .file-card .remove-btn {
                /* background-color: #dc3545; */
                color: rgb(2, 2, 2);
                border: none;
                border-radius: 50%;
                padding: 5px 10px;
                cursor: pointer;
                font-size: 16px;
            }

            .file-card .remove-btn:hover {
                /* background-color: #c82333; */
            }
        </style>

    @endsection
    @push('script')
        <!-- Bootstrap Bundle (includes Popper) -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const fileInput = document.querySelector('#fileInput');
                const fileNamesList = document.querySelector('#fileList');

                // Ensure the file list is available
                if (!fileNamesList) {
                    console.error("Element #fileList not found!");
                    return;
                }

                // Handle file selection
                fileInput.addEventListener('change', function(event) {
                    const files = event.target.files;

                    // Loop through selected files and create list items dynamically
                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];

                        // Create a card container for each file
                        const card = document.createElement('div');
                        card.classList.add('file-card');

                        // Create a link for the file name
                        const fileLink = document.createElement('a');
                        fileLink.textContent = file.name;
                        fileLink.href = '#'; // Just for styling the link

                        // Add click event to open the file
                        fileLink.addEventListener('click', function() {
                            openFile(file);
                        });

                        // Create a cross button to remove the file from the list
                        const removeBtn = document.createElement('button');
                        removeBtn.classList.add('remove-btn');
                        removeBtn.textContent = '×';
                        removeBtn.addEventListener('click', function() {
                            removeFile(card, file);
                        });

                        // Append the link and remove button inside the card
                        card.appendChild(fileLink);
                        card.appendChild(removeBtn);

                        // Append the card to the file list
                        fileNamesList.appendChild(card);
                    }
                });

                // Function to open the file (image preview for images, download or view for others)
                function openFile(file) {
                    const fileExtension = file.name.split('.').pop().toLowerCase();

                    if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(fileExtension)) {
                        // For image files, open preview in a new tab
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const newTab = window.open();
                            newTab.document.body.innerHTML =
                                `<img src="${e.target.result}" style="max-width: 100%; height: auto;">`;
                        };
                        reader.readAsDataURL(file);
                    } else if (['pdf', 'txt', 'doc', 'docx', 'xls', 'xlsx'].includes(fileExtension)) {
                        // For other files like PDF, DOC, etc., open in a new tab if supported
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const newTab = window.open();
                            newTab.document.body.innerHTML = `
                        <iframe src="${e.target.result}" style="width: 100%; height: 100vh;" frameborder="0"></iframe>
                    `;
                        };
                        reader.readAsDataURL(file);
                    } else {
                        // For unsupported files, provide a download link
                        const downloadLink = document.createElement('a');
                        downloadLink.href = URL.createObjectURL(file);
                        downloadLink.download = file.name; // Provide file name for download
                        downloadLink.textContent = 'Download ' + file.name;
                        downloadLink.click();
                    }
                }

                // Function to remove the file card and update the input field
                function removeFile(card, file) {
                    // Remove the file card from the DOM
                    card.remove();

                    // Update the input element to reflect the change
                    const inputFiles = Array.from(fileInput.files);
                    const updatedFiles = inputFiles.filter(f => f !== file); // Remove the deleted file

                    // Create a new FileList object (FilePond or other file input systems may need this workaround)
                    const dataTransfer = new DataTransfer();
                    updatedFiles.forEach(f => dataTransfer.items.add(f));
                    fileInput.files = dataTransfer.files;
                }
            });
        </script>
    @endpush
