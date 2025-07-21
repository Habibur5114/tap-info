@extends('frontend.layouts2.master')
@section('title')
    {{ $data['title'] ?? __('auth.sign_in') }}
@endsection
@section('meta')
    <meta property="og:title" content="Sign In | {{ $setting->site_name }}" />
    <meta property="og:description" content="{{ $setting->seo_meta_description }}" />
    <meta property="og:image" content="{{ asset($setting->site_logo) }}" />
    <meta name="description" content="{{ $setting->seo_meta_description }}">
    <meta name="keywords" content="{{ $setting->seo_keywords }}">
@endsection
@push('style')
    <link type="text/css" href="{{ asset('assets/css/slim.min.css') }}" rel="stylesheet" />
    <style>
        .slim .slim-file-hopper {
            cursor: pointer !important;
        }

        .slim-result img {
            width: 200px !important;
            height: 200px !important;
            border-radius: 100px;
            margin: auto;
            display: flex;
            justify-content: center;
            align-items: center;
            position: absolute;
            left: 0;
            top: 17% !important;
            right: 0;
            z-index: 999 !important;
        }

        .slim-label {
            color: #000000 !important;
            position: relative;
            z-index: 5;
            font-size: 16px;
            z-index: 0;
        }



        .slim .slim-file-hopper {
            border: 1px dashed #EEE !important;
        }

        .spinner-border {
            display: inline-block;
        }

        .slim-label:before {
            content: "\f0ee";
            position: absolute;
            z-index: 999;
            font-family: 'FontAwesome';
            font-size: 38px;
            top: -25px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .slim-label {
            position: relative;
            font-size: 0;
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="card_steps mt-5 mb-5">
            <div class="step-div pt-0 pt-sm-5 d-flex justify-content-center">
                <div class="step"></div>
                <div class="step"></div>
                <div class="step active"></div>
                <div class="step"></div>
                <div class="step"></div>
            </div>
            <div class="card_form">
                <div class="header text-center mb-4 pt-4">
                    {{-- <div class="logo mb-4">
                    <img src="{{ asset($setting->site_logo) }}" alt="Hi Hello">
                </div> --}}
                    <div class="title">{{ __('main.upload_profile_image') }}</div>
                    <div class="account">{{ __('main.Enter_the_information_you_be_sharing_with_others') }}</div>
                </div>
                <div class="mb-4">
                    {{-- @dump(session('form3')) --}}
                    <form action="{{ route('user.onboarding.boarding.store-2') }}" id="onboarding" method="post">
                        @csrf
                        <div class="upload_photo mb-5">
                            <div class="preview_logo_div">
                                <input id="photo" name="photo" type="file"
                                    @if (session('form3.photo')) data-src="{{ session('form3.photo') }}" @endif>
                                {{--
                                    @if (session('form3.photo'))
                                        <img id="preview" src="{{ session('form3.photo') }}" alt="preview image">
                                    @endif
                                --}}
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-5">
                            <a href="{{ route('user.onboarding.boarding1') }}"
                                class="btn btn-light d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-chevron-left">
                                    <path d="m15 18-6-6 6-6">
                                </svg>
                                <span>{{ __('main.back') }}</span>
                            </a>
                            <button type="submit"
                                class="btn continue-btn d-flex align-items-center justify-content-center">
                                <span id="continueButton">{{ __('main.continue') }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-chevron-right">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script type="text/javascript" src="{{ asset('assets/js/slim.kickstart.min.js') }}"></script>
    <script>
        var cropper = new Slim(document.getElementById('photo'), {
            ratio: '1:1',
            minSize: {
                width: 20,
                height: 20,
            },
            size: {
                width: 600,
                height: 600,
            },
            willSave: function(data, ready) {
                $('#preview').attr('src', data.output.image);
                $('.profile_image_src').attr('src', data.output.image);
                ready(data);
            },
            meta: {
                viewid: 1
            },
            download: false,
            instantEdit: true,
            label: 'Upload your profile picture',
            // buttonConfirmLabel: 'Crop',
            // buttonConfirmTitle: 'Crop',
            // buttonCancelLabel: 'Cancel',
            // buttonCancelTitle: 'Cancel',
            // buttonEditTitle: 'Edit',
            // buttonRemoveTitle: 'Remove',
            // buttonDownloadTitle: 'Download',
            // buttonRotateTitle: 'Rotate',
            // buttonUploadTitle: 'Upload',
            statusImageTooSmall: 'This photo is too small. The minimum size is 360 * 240 pixels.'
        });



    </script>
    <script>
        $(document).ready(function() {
            const $form = $("#onboarding"); // Replace with your form's ID
            const $submitButton = $("#continueButton");

            $form.on("submit", function() {
                $submitButton.html(`
                    <span aria-live="polite">
                        <span class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="false"></span>
                        Loading...
                    </span>
                `);
                $submitButton.prop("disabled", true);
            });
        });
    </script>

    @if (session('form3.photo'))
        <script>
            // $('#preview').attr('src', "{{ session('form3.photo') }}");
            // $('.profile_image_src').attr('src', "{{ session('form3.photo') }}");
            $('.slim-btn-group').show();
            $('.slim-btn-edit').hide();
            $('.slim-result').html(
                `<img class="out" src="{{ asset(session('form3.photo')) }}" style="opacity: 1; z-index: 1;"><img class="in" src="{{ asset(session('form3.photo')) }}" style="opacity: 1; z-index: 2;"><img style="opacity:0">`
            )
        </script>
    @endif
@endpush
