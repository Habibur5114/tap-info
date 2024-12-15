@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('exportContacts', 'active')

@push('style')
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.exportContacts') }}</li>
@endsection

@section('content')
    <!-- ======================= Setting start  ============================ -->
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-xl-3">
                    @include('user.setting_sidebar')
                </div>
                <div class="col-xl-9">
                    <div class="card export_contact">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('main.exportContacts') }}</h4>
                        </div>
                        <div class="col-xl-9">
                            <div class="card-body">
                                <div
                                    class="d-flex align-items-center justify-content-between border-light border-light-subtle border p-3 rounded">
                                    <div class="mb-3 mb-md-0 d-flex align-items-center">
                                        <div class="bg-light p-3 rounded">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h5 class="">{{ __('main.exportContacts') }}</h5>
                                            <p class="text-muted m-0">
                                                Export all 1 of your contacts to a file type of your choice.
                                            </p>
                                        </div>
                                    </div>
                                    <div>
                                        <div>
                                            <button class="btn btn-light rounded-pill pl-4" id="exportBtn">
                                                {{ __('main.export') }}
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-chevron-right">
                                                    <path d="m9 18 6-6-6-6" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exportModalLabel">{{ __('main.exportContacts') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('assets/images/icons/close.svg') }}" alt="close">
                    </button>

                </div>
                <div class="modal-body py-4 px-4">
                    <form id="exportForm">
                        <div class="form-group">
                            <label for="recipient-name" class="col-form-label">{{ __('main.email') }}</label>
                            <input type="text" class="form-control" name="user_email" value="{{ auth()->user()->email }}"
                                id="recipient-name">
                        </div>
                        <button id="sendExportBtn" class="btn btn-primary">{{ __('main.export') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- ======================= Setting end  ============================ -->
@endsection

@push('script')
    <style>
        /* Increase Toastr Box Width */
        .toast {
            width: 500px !important;
            /* Set the width to a larger size */
            font-size: 18px;
            /* Increase the font size */
            padding: 25px;
            /* Increase padding for more space inside */
            border-radius: 10px;
            /* Optional: Add rounded corners for a smooth look */
        }

        /* Success Message Specific Styling */
        .toast-success {
            background-color: #28a745 !important;
            /* Success color */
            color: white !important;
        }

        /* Toast Message Text Styling */
        .toast-message {
            line-height: 1.5;
        }
    </style>

    <script>
        $(document).ready(function() {

            // Configure Toastr
            toastr.options = {
                "positionClass": "toast-bottom-center", // Set position to bottom-center
                "closeButton": true,
                // "progressBar": true,
                "timeOut": "12000",
            };

            $('#exportBtn').on('click', function() {
                // Show the modal
                $('#exportModal').modal('show');
            });

            $('#exportForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission

                let submitButton = $("#sendExportBtn");
                let originalButtonText = submitButton.html(); // Store the original button text

                // Show spinner and disable the button
                submitButton.html(`
                <span>
                    <span class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="true"></span>
                    Exporting...
                </span>
            `).prop("disabled", true);

                // Get the email from the input field (if you want to allow editing)
                let email = $('#recipient-name').val();



                // Send a request to the server to export the contacts and send the email
                $.ajax({
                    url: '{{ route('user.export.contacts') }}', // Use your route here
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        email: email
                    }), // Send user's email
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // CSRF token for Laravel
                    },
                    success: function(data) {
                        if (data.success) {

                            // Toastr success message with heading and message
                            toastr.success(data.message, data.messageHeading);

                            $('#exportModal').modal('hide'); // Hide the modal
                        } else {
                            // Toastr error message
                            toastr.error(data.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        // Toastr general error message
                        toastr.error('An error occurred while exporting contacts.');
                    },
                    complete: function() {
                        // Restore button text and enable it
                        submitButton.html(originalButtonText).prop("disabled", false);
                    }
                });
            });
        });
    </script>
@endpush
