@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('background', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dropify.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .swiper-next{
            float: right;
        }
        .pre_next_btn{
            top: 96px;
            z-index: 1;
        }
        .swiper-next,.swiper-prev{
            height: 40px;
            width: 40px;
            border-radius: 100px;
            background: #000;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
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
                    <div class="swiper mySwiper position-relative">
                        @foreach ($categories as $category)
                        @if ($category->backgroundImages->isNotEmpty())  <!-- Check if the category has images -->
                            <h3>{{ $category->name }}</h3>
                            <div class="swiper-wrapper">
                                @foreach ($category->backgroundImages as $image)
                                    <div class="swiper-slide">
                                        <img src="{{ asset($image->image) }}" alt="{{ $category->name }}" class="img-fluid rounded">
                                    </div>
                                @endforeach
                            </div>
                            <div class="pre_next_btn position-absolute w-100">
                                <div class="swiper-next">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                         stroke-linejoin="round" class="lucide lucide-chevron-right">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </div>
                                <div class="swiper-prev">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                         stroke-linejoin="round" class="lucide lucide-chevron-left">
                                        <path d="m15 18-6-6 6-6" />
                                    </svg>
                                </div>
                            </div>
                        @endif
                    @endforeach
                        {{-- <div class="swiper-wrapper">
                          <div class="swiper-slide">Slide 1</div>
                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div> --}}
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('assets/js/dropify.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 6,
            spaceBetween: 30,
            freeMode: true,
            navigation: {
                nextEl: ".swiper-next",
                prevEl: ".swiper-prev",
            },
        });
    </script>
@endpush
