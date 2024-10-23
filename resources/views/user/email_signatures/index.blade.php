@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('email_signatures', 'active')

@push('style')
    <style>
        .card-carousel {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .mini-card {
            width: 120px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            cursor: pointer;
            text-align: center;
            transition: transform 0.3s ease-in-out;
        }

        .mini-card:hover {
            transform: translateY(-5px);
        }

        .mini-card .media {
            position: relative;
            background-size: cover;
            background-position: center;
        }

        .mini-card img {
            width: 100%;
            border-bottom: 5px solid #8F60DE;
        }

        .mini-card svg {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: auto;
            z-index: 1;
        }

        .mini-card h1 {
            font-family: 'Nunito', sans-serif;
            font-size: 18px;
            font-weight: 600;
            margin: 10px 0;
            color: #333;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mini-card.personal .media {
            background-color: #628AF8;
            height: 125px;
        }

        .mini-card.personal img {
            display: none;
        }

        .card_info::before {
            content: '';
            position: absolute;
            left: 2px;
            top: 15px;
            bottom: 17px;
            width: 2px;
            border-left: 1px dashed #fff;
        }

        .background-image-container {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
        }

        .background-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sqaure_preview_image {
            -webkit-box-align: center;
            align-items: center;
            background-color: rgb(143, 96, 222);
            border-radius: 1rem;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            height: 12.5rem;
            padding: 1rem;
            position: relative;
            width: 12.5rem;
            background-position: 50% 50%;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .card_info {
            position: absolute;
            bottom: 0px;
            left: 8px;
            color: #fff;
            padding: 9px;
            font-size: 11px;
        }

        .create_section {
            position: absolute;
            bottom: 5px;
            right: 6px;
            color: #fff;
            padding: 3px 6px;
            font-size: 9px;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.backgrounds') }}</li>
@endsection

@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-12">
                    {{-- ----------------------- Preview Section  ----------------------- --}}
                    <div class="preview_background_section">
                        <div class="card-carousel justify-content-center mb-3">
                            <!-- First Card -->
                            @foreach ($cards as $card)
                                <div class="mini-card {{ $card->profile_image == null ? 'personal' : '' }}">
                                    <div class="media">
                                        @if (isset($card->profile_image))
                                            <img src="{{ asset($card->profile_image) }}" alt="sh shuvo">
                                            <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                                    fill="#ffffff" clip-rule="evenodd" fill-rule="evenodd"></path>
                                                <path
                                                    d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                                    fill="#ffffff" clip-rule="evenodd" fill-rule="evenodd"></path>
                                                <path fill="#8F60DE" clip-rule="evenodd" fill-rule="evenodd"
                                                    d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z ">
                                                </path>
                                            </svg>
                                        @else
                                            <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                                    fill="#ffffff" clip-rule="evenodd" fill-rule="evenodd"></path>
                                                <path
                                                    d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                                    fill="#ffffff" clip-rule="evenodd" fill-rule="evenodd"></path>
                                                <path fill="#628AF8" clip-rule="evenodd" fill-rule="evenodd"
                                                    d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z ">
                                                </path>
                                            </svg>
                                        @endif
                                        <input type="hidden" name="name"
                                            value="{{ $card->first_name }} {{ $card->last_name }}">
                                        <input type="hidden" name="address" value="{{ $card->location }}">
                                        <input type="hidden" name="company" value="{{ $card->company }}">
                                        <input type="hidden" name="job_title" value="{{ $card->job_title }}">
                                    </div>
                                    <h1>Work</h1>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    {{-- -----------------email signatures Templates----------------------- --}}
                    <div class="">
                        <ul class="nav nav-pills mb-3 justify-content-center" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" data-toggle="pill"
                                    data-target="#pills-square" type="button" role="tab" aria-controls="pills-square"
                                    aria-selected="true">Square</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-profile-tab" data-toggle="pill"
                                    data-target="#pills-qrcode" type="button" role="tab" aria-controls="pills-qrcode"
                                    aria-selected="false">QR Code</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-contact-tab" data-toggle="pill"
                                    data-target="#pills-image" type="button" role="tab" aria-controls="pills-image"
                                    aria-selected="false">Image + Logo</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-contact-tab" data-toggle="pill" data-target="#pills-logo"
                                    type="button" role="tab" aria-controls="pills-logo"
                                    aria-selected="false">Logo</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-contact-tab" data-toggle="pill" data-target="#pills-text"
                                    type="button" role="tab" aria-controls="pills-text"
                                    aria-selected="false">Text</button>
                            </li>
                        </ul>
                        <div class="tab-content text-center" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-square" role="tabpanel"
                                aria-labelledby="pills-square-tab">
                                <div class="d-flex justify-content-center">
                                    <div class="sqaure_preview">
                                        <div class="sqaure_preview_image"
                                            style="background-image:url('{{ asset('assets/front/images/poster.jpg') }}')">
                                            {{-- <img src="{{asset('assets/front/images/poster.jpg')}}" class="img-fluid" alt=""> --}}
                                            <div class="card_info">
                                                <div class="name font-weight-bold">name</div>
                                                <div class="accreditations">Gulshan-2,Dhaka</div>
                                                <div class="title">Arobil ltd</div>
                                                <div class="department">Software Developer</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div></div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-qrcode" role="tabpanel"
                                aria-labelledby="pills-qrcode-tab">...2</div>
                            <div class="tab-pane fade" id="pills-image" role="tabpanel"
                                aria-labelledby="pills-image-tab">...3</div>
                            <div class="tab-pane fade" id="pills-logo" role="tabpanel" aria-labelledby="pills-logo-tab">
                                ...4</div>
                            <div class="tab-pane fade" id="pills-text" role="tabpanel" aria-labelledby="pills-text-tab">
                                ...5</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
        $(document).ready(function() {
            $('.download_btn').on('click', function(event) {
                event.preventDefault(); // Prevent the default behavior of the link

                html2canvas($('.background-image-container')[0]).then(function(canvas) {
                    // Convert the canvas to a Blob and download it as a .jpg file
                    canvas.toBlob(function(blob) {
                        const link = document.createElement('a');
                        link.href = URL.createObjectURL(blob);
                        link.download = 'custom-background.jpg';
                        link.click();

                        // Release the object URL after the download
                        URL.revokeObjectURL(link.href);
                    }, 'image/jpeg', 0.95); // 'image/jpeg' for JPEG format, 0.95 for quality
                });
            });
        });


        $(document).ready(function() {
            // Function to update card_info based on given card element
            function updateCardInfo(card) {
                var name = card.find('input[name="name"]').val();
                var address = card.find('input[name="address"]').val();
                var company = card.find('input[name="company"]').val();
                var jobTitle = card.find('input[name="job_title"]').val();

                // Update the card_info section with the retrieved values
                $('.card_info .name').text(name);
                $('.card_info .accreditations').text(address);
                $('.card_info .title').text(company);
                $('.card_info .department').text(jobTitle);
            }

            // Set default values from the first mini-card
            var firstCard = $('.mini-card').first();
            updateCardInfo(firstCard);

            // Handle the click event on each mini-card
            $(document).on('click', '.mini-card', function() {
                updateCardInfo($(this));
            });
        });
    </script>
@endpush
