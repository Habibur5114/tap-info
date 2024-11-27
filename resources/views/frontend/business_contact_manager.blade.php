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
<div class="sharing-card-content pt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="mt-5">
                    <p class="above-title">{{ $row->meta_title }}</p>
                    <h2 class="heading-92">{{ $row->title }}</h2>
                    
                    <p class="subheading---esig">{{ $row->meta_description }}</p>
                </div>
        
                <div class="pt-5 pb-8 mt-3">
                    <div class="container">
                        {!! nl2br($row->body) !!}
                    </div>
                </div>
               
            </div>
        </div>
    </div>
</div>



@endsection

@push('script')
@endpush
