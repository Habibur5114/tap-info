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
<div class="digital-card-table-content pt-5">
    <div class="">
        <div class="pb-5">
            <p class="above-title">{{ $row->meta_title }}</p>
            <h2 class="heading-92">{{ $row->title }}</h2>
            <p class="subheading---esig">{{ $row->meta_description }}</p>
        </div>

        @if (isset($row->body))
            <div class="pb-8">
                <div class="container">
                    {!! nl2br($row->body) !!}
                </div>
            </div>
        @endif

        @if ($partners && count($partners) > 0)
            {{-- brand section --}}
            <div class="our_partner pt-5 pb-8">
                <div class="container">
                    <div class="heading text-center pb-5">
                        <h3>{{ __('main.our_partner') }}</h3>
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
