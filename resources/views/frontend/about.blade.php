@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $row->meta_title ?? $og_title }}" />
    <meta property="og:description" content="{{ $row->meta_description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($og_image) }}" />
    <meta name="description" content="{{ $row->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $row->meta_keywords ?? $meta_keywords }}">
@endsection

@push('style')
    <style>

    </style>
@endpush

@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.aboutus') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

{{-- <div class="about-section position-relative">
    <div>
        <img src="" alt="About Banner"
            class="about-banner-image img-fluid w-100">
        <div class="mission-text position-absolute">
            <h2 class="text-white text-center">{{ __('main.our_mission') }}</h2>
            <p class="text-white text-center">
                {{ __('main.we_aim_to_help_people_strengthen_relationships_and_amplify_the_power_of_their_network') }}
            </p>
        </div>
    </div>
</div>
<div class="pt-3 pb-3">
    <div class="container">
        {!! $row->body !!}
    </div>
</div> --}}

<section class="about-section mb-5"
    style="background-image: url('{{ asset('assets/front/images/about-banner.jpg') }}');">
    <div class="container">
        <div class="row justify-content-md-center align-items-center">
            <div class="col-12 col-md-11 col-lg-9 col-xl-8 position-relative z-3">
                <h2 class="text-white text-center">{{ __('main.our_mission') }}</h2>
                <p class="text-white text-center">
                    {{ __('main.we_aim_to_help_people_strengthen_relationships_and_amplify_the_power_of_their_network') }}
                </p>
            </div>
        </div>
    </div>
</section>



<div class="about_">
    <div class="container">
        <div class="">
            {!! $row->body !!}
        </div>
    </div>
</div>







@endsection

@push('script')
@endpush
