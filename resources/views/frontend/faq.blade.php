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
    $localLanguage = Session::get('languageName');
@endphp
@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.faq') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->
<!-- ======================= faq start  ============================ -->
<div class="faq_section faq_design pt-5 pb-5">
    <div class="container">

        <div class="row d-flex justify-content-center">
            <div class="col-xl-9">
                @foreach ($faq_categories as $faq_category)
                    <div class="section-header mb-4">
                        <h3 class="fw-bolder fs-5">
                            {{ $faq_category->name }}
                        </h3>
                        {{-- <p class="fs-6">
                            {{ __('main.answers_to_your_most_frequently_asked_questions_about_wave') }}
                        </p> --}}
                    </div>
                    <div class="accordion accordion-flush mb-5" id="accordionFlushExample">
                        @foreach ($faq_category->faqs as $key => $row)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading_{{ $row->id }}">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapse_{{ $row->id }}" aria-expanded="false"
                                        aria-controls="flush-collapse_{{ $row->id }}">
                                        {{ $row->title }}
                                    </button>
                                </h2>
                                <div id="flush-collapse_{{ $row->id }}" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body pt-0 ps-0 pe-0">
                                        {{ $row->body }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach

                {{-- <div class="section-header mb-4">
                    <h3 class="fw-bolder fs-5">
                        {{ __('main.general_questions') }}
                    </h3>
                    <p class="fs-6">
                        {{ __('main.answers_to_your_most_frequently_asked_questions_about_wave') }}
                    </p>
                </div>
                <div class="accordion accordion-flush mb-5" id="accordionFlushExample">
                    @foreach ($faqs as $key => $row)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading_{{ $key }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapse_{{ $key }}" aria-expanded="false"
                                    aria-controls="flush-collapse_{{ $key }}">
                                    {{ $row->title }}
                                </button>
                            </h2>
                            <div id="flush-collapse_{{ $key }}" class="accordion-collapse collapse"
                                data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body pt-0 ps-0 pe-0">
                                    {{ $row->body }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="section-header mb-4">
                    <h3 class="fw-bolder fs-5">
                        {{ __('main.about_digital_business_cards') }}
                    </h3>
                    <p class="fs-6">
                        {{ __('main.about_faq_section') }}
                    </p>
                </div>
                <div class="accordion accordion-flush" id="accordionFlushExampleAbout">
                    @foreach ($faq_others as $key => $item)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading_{{ $key }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapse_{{ $key }}" aria-expanded="false"
                                    aria-controls="flush-collapse_{{ $key }}">
                                    {{ $item->title }}
                                </button>
                            </h2>
                            <div id="flush-collapse_{{ $key }}" class="accordion-collapse collapse"
                                data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body pt-0 ps-0 pe-0">
                                    {{ $item->body }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div> --}}
            </div>
        </div>




    </div>
</div>
<!-- ======================= faq end  ============================ -->
@endsection

@push('script')
@endpush
