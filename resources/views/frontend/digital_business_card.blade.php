@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $seo->title ?? $og_title }}" />
    <meta property="og:description" content="{{ $seo->description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($seo->image ?? $og_image) }}" />
    <meta name="description" content="{{ $seo->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $seo->keywords ?? $meta_keywords }}">
@endsection

@push('style')
    <style>

    </style>
@endpush
@php
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.digital_business_cards') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ======================= pricing start  ============================ -->
<div class="digital-card-table-content">
    <div class="">

        <div class="container">
            <div class="py-5 text-center">
                <h1 class="fs-6 mb-3 fw-semibold text-uppercase text-primary lh-sm">{{ $row->meta_title }}</h1>
                <h2 class="fs-3 fs-lg-1 mb-3  fw-bold lh-sm">{{ $row->title }}</h2>
                <p class="fs-6 text-muted">{{ $row->meta_description }}</p>
            </div>
        </div>

        @if (!empty($row->body))
            <div>
                <div class="container">
                    {!! nl2br($row->body) !!}
                </div>
            </div>
        @endif

        @if ($partners && count($partners) > 0)
            <div class="our_partner py-5">
                <div class="container">
                    <div class="heading text-center pb-5">
                        <h3 class="m-0">{{ __('main.our_partner') }}</h3>
                    </div>
                    <div class="row d-flex justify-content-center">
                        <div class="col-xl-10">
                            <div
                                class="gy-2 gx-2 row row-cols-2 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 d-flex align-items-center text-center">
                                @foreach ($partners as $key => $partner)
                                    <div class="col">
                                        <div class="brand_logo">
                                            <img src="{{ asset($partner->logo) }}" class="img-fluid" width="100"
                                                alt="{{ $partner->title }}">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- ======================= pricing end  ============================ -->
@endsection

@push('script')
@endpush
