@extends('frontend.layouts2.master')
@section('title') {{ $data['title'] ?? __('auth.sign_in') }} @endsection
@section('meta')
<meta property="og:title" content="Sign In | {{ $setting->site_name }}" />
<meta property="og:description" content="{{$setting->seo_meta_description}}" />
<meta property="og:image" content="{{ asset($setting->site_logo) }}" />
<meta name="description" content="{{$setting->seo_meta_description}}">
<meta name="keywords" content="{{$setting->seo_keywords}}">
@endsection
@push('style')
<link type="text/css" href="{{ asset('assets/css/slim.min.css') }}" rel="stylesheet" />
<style>
    .card_login_form {
        max-width: 28rem;
        margin: auto;
        border-radius: 12px;
        padding: 29px;
    }
    .card_login_form .header .title {
        color: #171923;
        font-size: 25px;
        font-weight: 800;
        font-family: 'Nunito Sans', sans-serif;
    }
    .step{
        width: 35px;
        height: 10px;
        margin: 0 3px;
        border-radius: 50px;
        background: #1818e64d;
        display: inline-flex;
    }
    .step.active{
        width: 110px;
        background: #28448e;
    }
    
    /* .slim {
        border-radius: 200px;
        width: 150px;
        height: 150px;
    } */
</style>
@endpush

@section('content')
<div class="mb-5">
    <div class="container">
        <div class="step-div mt-5 d-flex justify-content-center">
            <div class="step">

            </div>
            <div class="step">

            </div>
            <div class="step active">

            </div>
            <div class="step">

            </div>
            <div class="step">

            </div>

        </div>
        <div class="card_login_form">
            <div class="header text-center mb-4">
                {{-- <div class="logo mb-4">
                    <img src="{{ asset($setting->site_logo) }}" alt="Hi Hello">
                </div> --}}
                <div class="mb-2 title">{{ __('main.upload_profile_image') }}</div>
                <div class="account">{{ __('main.Enter_the_information_you_be_sharing_with_others') }}</div>
            </div>
            <div class="mb-4">
                {{-- @dump(session('form3')) --}}
                <form action="{{route('user.onboarding.boarding.store-2')}}" method="post">
                    @csrf
                    <div class="upload_photo mb-5">
                        <div class="preview_logo_div">
                            <input id="photo" name="photo" type="file" @if(session('form3.photo')) data-src="{{session('form3.photo')}}" @endif>

                            {{-- @if(session('form3.photo'))
                            <img id="preview"
                            src="{{ session('form3.photo') }}"
                            alt="preview image">

                            @endif --}}
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-5">
                        <a href="{{route('user.onboarding.boarding1')}}" class="btn btn-outline-primary back-btn">
                            <i class="fa-solid fa-chevron-left"></i> {{ __('main.back') }}
                        </a>
                        <button type="submit" class="btn continue-btn">{{ __('main.continue') }}</button>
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

@if(session('form3.photo'))

<script>
    // $('#preview').attr('src', "{{ session('form3.photo') }}");
    // $('.profile_image_src').attr('src', "{{ session('form3.photo') }}");
    $('.slim-btn-group').show();
    $('.slim-btn-edit').hide();
    $('.slim-result').html(`<img class="out" src="{{ asset(session('form3.photo')) }}" style="opacity: 1; z-index: 1;"><img class="in" src="{{ asset(session('form3.photo')) }}" style="opacity: 1; z-index: 2;"><img style="opacity:0">`)
</script>

@endif
@endpush
