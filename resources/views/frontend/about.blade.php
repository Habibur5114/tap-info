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


<section class="about-section mb-5"
    style="background-image: url('{{ asset($row->meta_image) }}');">
    <div class="container">
        <div class="row justify-content-md-center align-items-center">
            <div class="col-12 col-md-11 col-lg-9 col-xl-8 position-relative z-3">
                <h2 class="text-white text-center">{{ __('main.our_mission') }}</h2>
                <p class="text-white text-center">
                    {{ $row->meta_title }}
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
