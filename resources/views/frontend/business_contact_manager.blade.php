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
@endsection
<!-- ======================= breadcrumb end  ============================ -->
<div class="sharing-card-content py-5">
    <div class="container">
        <div class="text-center pb-5">
            <h1 class="fs-6 fw-semibold mb-3 text-uppercase text-primary lh-sm">{{ $row->meta_title }}</h1>
            <h2 class="fs-3 fs-lg-1 mb-3  fw-bold lh-sm">{{ $row->title }}</h2>
            <p class="fs-6 text-muted">{{ $row->meta_description }}</p>
        </div>

        @if (!empty($row->body))
            <div>
                {!! nl2br($row->body) !!}
            </div>
        @endif
    </div>
</div>
@endsection

@push('script')
@endpush
