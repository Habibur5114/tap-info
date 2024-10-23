@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('exportContacts', 'active')

@push('style')
    <style>
        span.input-group-text {
            border-top-left-radius: 0px !important;
            border-bottom-left-radius: 0px !important;
        }

        .profile-user-img {
            height: 100px;
            object-fit: cover;
        }

        .card_title {
            font-size: 30px;
            font-weight: 600;
        }

        .card_integration {
            font-size: 20px;
            font-weight: 600;
        }

        .icon-container {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            background-color: #f7fafc;
            border-radius: 20%;
        }

        .icon_title {
            font-size: 16px;
            margin-bottom: 0px;

        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.exportContacts') }}</li>
@endsection

@section('content')
    <!-- ======================= Setting start  ============================ -->
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-lg-3">
                    @include('user.setting_sidebar')
                </div>
                <div class="col-lg-9">
                    <div class="p-3 bg-transparent">
                        <div class="card-header border-0 pb-0">
                            <div class="d-flex aling-item-center justify-content-between">
                                <div>
                                    <p class="card_title">{{ __('main.exportContacts') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-8">
                            <div class="card p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-container">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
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
                                            <h5 class="icon_title">{{ __('main.exportContacts') }}</h5>
                                            <p class="text-muted m-0">Export all 1 of your contacts to a file type of your
                                                choice.</p>
                                        </div>
                                    </div>
                                    <div>
                                        <div>
                                            <button class="btn btn-outline-light border-1 text-dark" id="exportBtn">
                                                {{ __('main.export') }} <i class="fa-solid fa-chevron-right"></i>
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
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>
                <div class="modal-body">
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
    <script>
        $(document).ready(function() {
            $('#exportBtn').on('click', function() {
                // Show the modal
                $('#exportModal').modal('show');
            });

            $('#exportForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission

                // Get the email from the input field (if you want to allow editing)
                let email = $('#recipient-name').val();
                console.log(email);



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
                            alert(data.message); // Show success message
                            $('#exportModal').modal('hide'); // Hide the modal
                        } else {
                            alert(data.message); // Show error message
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        alert(
                        'An error occurred while exporting contacts.'); // Show error message
                    }
                });
            });
        });
    </script>
@endpush
