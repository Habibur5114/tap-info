@extends('admin.layouts.master')


@section('settings_menu', 'menu-open')
@section('home', 'active')

@section('title') {{ $data['title'] ?? '' }} @endsection

@push('style')
@endpush

@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ $data['title'] ?? 'Page Header' }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ __('Settings') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-4">
            <div class="content">
                <div class="container-fluid">
                    <div>
                        @if (Session::get('success'))
                            <div class="col-lg-12">
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ Session::get('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                        <div class="col-lg-12">
                            <form action="{{route('admin.settings.homeContent.update')}}" method="post"
                                enctype="multipart/form-data" id="settingUpdate">
                                @csrf
                                <div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">Banner Section</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <img src="{{($home->image ?? asset('assets/default.png'))}}" height="50px" />
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Banner image') }} <span
                                                                class="text-danger">
                                                                ({{ __('Recommended size : 500x450') }})</span>
                                                        </label>
                                                        <input type="file" class="form-control" name="image"
                                                            placeholder="{{ __('Banner image') }}..."
                                                            accept=".png,.jpg,.jpeg,.gif,.svg" />
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Banner Heading (en)') }}</label>
                                                        <input type="text" class="form-control" name="banner_heading_en"
                                                            value="{{$home->col1_en ?? ''}}"
                                                            placeholder="{{ __('Banner Heading in English') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Banner Heading (ger)') }}</label>
                                                        <input type="text" class="form-control" name="banner_heading_gr"
                                                            value="{{$home->col1_gr ?? ''}}"
                                                            placeholder="{{ __('Banner Heading in German') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Banner Sub Heading (en)') }}</label>
                                                        <input type="text" class="form-control" name="bannerSubheading_en"
                                                            value="{{$home->col2_en ?? ''}}"
                                                            placeholder="{{ __('Banner Sub Heading') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Banner Sub Heading (ger)') }}</label>
                                                        <input type="text" class="form-control" name="bannerSubheading_gr"
                                                            value="{{$home->col2_gr ?? ''}}"
                                                            placeholder="{{ __('Banner Sub Heading in German') }}..." required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- How It Work Section --}}
                                <div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">How It Work Section</h3>
                                        </div>
                                        <div class="card-body">
                                            <div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Heading (en)') }}</label>
                                                        <input type="text" class="form-control" name="hiws_heading_en"
                                                            value="{{$home->col3_en ?? ''}}"
                                                            placeholder="{{ __('Section Heading in English') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Heading (ger)') }}</label>
                                                        <input type="text" class="form-control" name="hiws_heading_gr"
                                                            value="{{$home->col3_gr ?? ''}}"
                                                            placeholder="{{ __('Section Heading in German') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Sub Heading (en)') }}</label>
                                                        <textarea class="form-control" name="hiws_subheading_en" rows="3" placeholder="{{ __('Section Sub Heading in English') }}"
                                                            style="height: 80px !important;" required>{{$home->col4_en ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Sub Heading (ger)') }}</label>
                                                        <textarea class="form-control" name="hiws_subheading_gr" rows="3" placeholder="{{ __('Section Sub Heading in German') }}"
                                                            style="height: 80px !important;" required>{{$home->col4_gr ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Title (en)') }}</label>
                                                        <input type="text" class="form-control" name="hiws_title_en"
                                                            value="{{$home->col5_en ?? ''}}"
                                                            placeholder="{{ __('Title in English') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Title (ger)') }}</label>
                                                        <input type="text" class="form-control" name="hiws_title_gr"
                                                            value="{{$home->col5_gr ?? ''}}"
                                                            placeholder="{{ __('Title in German') }}..." required>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Description (en)') }}</label>
                                                        <textarea class="form-control" name="hiws_description_en" rows="3" placeholder="{{ __('Description in English') }}"
                                                            style="height: 100px !important;" required>{{$home->col6_en ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Description (ger)') }}</label>
                                                        <textarea class="form-control" name="hiws_description_gr" rows="3" placeholder="{{ __('Description in German') }}"
                                                            style="height: 100px !important;" required>{{$home->col6_gr ?? ''}}</textarea>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 1 Title (en)') }}</label>
                                                        <input type="text" class="form-control" name="card1_title_en"
                                                            value="{{$home->col7_en ?? ''}}"
                                                            placeholder="{{ __('Crad Title in English') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 1 Title (ger)') }}</label>
                                                        <input type="text" class="form-control" name="card1_title_gr"
                                                            value="{{$home->col7_gr ?? ''}}"
                                                            placeholder="{{ __('Crad Title in German') }}..." required>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 1 Sub Title (en)') }}</label>
                                                        <textarea class="form-control" name="card1_subtitle_en" rows="3" placeholder="{{ __('Card 1 Sub Title in English') }}"
                                                            style="height: 80px !important;" required>{{$home->col8_en ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 1 Sub Title (ger)') }}</label>
                                                        <textarea class="form-control" name="card1_subtitle_gr" rows="3" placeholder="{{ __('Card 1 Sub Title in German') }}"
                                                            style="height: 80px !important;" required>{{$home->col8_gr ?? ''}}</textarea>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 2 Title (en)') }}</label>
                                                        <input type="text" class="form-control" name="card2_title_en"
                                                            value="{{$home->col9_en ?? ''}}"
                                                            placeholder="{{ __('Crad Title in English') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 2 Title (ger)') }}</label>
                                                        <input type="text" class="form-control" name="card2_title_gr"
                                                            value="{{$home->col9_gr ?? ''}}"
                                                            placeholder="{{ __('Crad Title in German') }}..." required>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 2 Sub Title (en)') }}</label>
                                                        <textarea class="form-control" name="card2_subtitle_en" rows="3" placeholder="{{ __('Card 2 Sub Title in English') }}"
                                                            style="height: 80px !important;" required>{{$home->col10_en ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 2 Sub Title (ger)') }}</label>
                                                        <textarea class="form-control" name="card2_subtitle_gr" rows="3" placeholder="{{ __('Card 2 Sub Title in German') }}"
                                                            style="height: 80px !important;" required>{{$home->col10_gr ?? ''}}</textarea>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 3 Title (en)') }}</label>
                                                        <input type="text" class="form-control" name="card3_title_en"
                                                            value="{{$home->col11_en ?? ''}}"
                                                            placeholder="{{ __('Crad 3 Title in English') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 3 Title (ger)') }}</label>
                                                        <input type="text" class="form-control" name="card3_title_gr"
                                                            value="{{$home->col11_gr ?? ''}}"
                                                            placeholder="{{ __('Crad 3 Title in German') }}..." required>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 3 Sub Title (en)') }}</label>
                                                        <textarea class="form-control" name="card3_subtitle_en" rows="3" placeholder="{{ __('Card 3 Sub Title in English') }}"
                                                            style="height: 80px !important;" required>{{$home->col12_en ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 3 Sub Title (ger)') }}</label>
                                                        <textarea class="form-control" name="card3_subtitle_gr" rows="3" placeholder="{{ __('Card 3 Sub Title in German') }}"
                                                            style="height: 80px !important;" required>{{$home->col12_gr ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 4 Title (en)') }}</label>
                                                        <input type="text" class="form-control" name="card4_title_en"
                                                            value="{{$home->col13_en ?? ''}}"
                                                            placeholder="{{ __('Crad 4 Title in English') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 4 Title (ger)') }}</label>
                                                        <input type="text" class="form-control" name="card4_title_gr"
                                                            value="{{$home->col13_gr ?? ''}}"
                                                            placeholder="{{ __('Crad 4 Title in German') }}..." required>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 4 Sub Title (en)') }}</label>
                                                        <textarea class="form-control" name="card4_subtitle_en" rows="3" placeholder="{{ __('Card 4 Sub Title in English') }}"
                                                            style="height: 80px !important;" required>{{$home->col14_en ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Card 4 Sub Title (ger)') }}</label>
                                                        <textarea class="form-control" name="card4_subtitle_gr" rows="3" placeholder="{{ __('Card 4 Sub Title in German') }}"
                                                            style="height: 80px !important;" required>{{$home->col14_gr ?? ''}}</textarea>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Pricing --}}
                                <div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">Pricing Section</h3>
                                        </div>
                                        <div class="card-body">
                                            <div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Heading (en)') }}</label>
                                                        <input type="text" class="form-control" name="price_heading_en"
                                                            value="{{$home->col15_en ?? ''}}"
                                                            placeholder="{{ __('Section Heading in English') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Heading (ger)') }}</label>
                                                        <input type="text" class="form-control" name="price_heading_gr"
                                                            value="{{$home->col15_gr ?? ''}}"
                                                            placeholder="{{ __('Section Heading in German') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Sub Heading (en)') }}</label>
                                                        <textarea class="form-control" name="price_subheading_en" rows="3" placeholder="{{ __('Section Sub Heading in English') }}"
                                                            style="height: 100px !important;" required>{{$home->col16_en ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Sub Heading (ger)') }}</label>
                                                        <textarea class="form-control" name="price_subheading_gr" rows="3" placeholder="{{ __('Section Sub Heading in German') }}"
                                                            style="height: 100px !important;" required>{{$home->col16_gr ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                 {{-- FAQ --}}
                                 <div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">FAQ Section</h3>
                                        </div>
                                        <div class="card-body">
                                            <div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Heading (en)') }}</label>
                                                        <input type="text" class="form-control" name="faq_heading_en"
                                                            value="{{$home->col17_en ?? ''}}"
                                                            placeholder="{{ __('Section Heading in English') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Heading (ger)') }}</label>
                                                        <input type="text" class="form-control" name="faq_heading_gr"
                                                            value="{{$home->col17_gr ?? ''}}"
                                                            placeholder="{{ __('Section Heading in German') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Sub Heading (en)') }}</label>
                                                        <textarea class="form-control" name="faq_subheading_en" rows="3" placeholder="{{ __('Section Sub Heading in English') }}"
                                                            style="height: 80px !important;" required>{{$home->col18_en ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Section Sub Heading (ger)') }}</label>
                                                        <textarea class="form-control" name="faq_subheading_gr" rows="3" placeholder="{{ __('Section Sub Heading in German') }}"
                                                            style="height: 80px !important;" required>{{$home->col18_gr ?? ''}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- FAQ --}}
                                <div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">Promotion Section</h3>
                                        </div>
                                        <div class="card-body">
                                            <div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Content (en)') }}</label>
                                                        <input type="text" class="form-control" name="hero_content_en"
                                                            value="{{$home->col19_en ?? ''}}"
                                                            placeholder="{{ __('Hero Content in English') }}..." required>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label
                                                            class="form-label required">{{ __('Content (ger)') }}</label>
                                                        <input type="text" class="form-control" name="hero_content_gr"
                                                            value="{{$home->col19_gr ?? ''}}"
                                                            placeholder="{{ __('Hero Content in German') }}..." required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card p-3">
                                    <div class="row">
                                        <div class="col-md-12 text-center">
                                            <button type="submit" class="btn btn-success"
                                                id="updateButton">{{__('messages.common.update')}}</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-8">
            <iframe src="{{route('home')}}" width="100%" height="100%" style="border: none;"></iframe>
        </div>
    </div>
</div>


@endsection

@push('script')
    <script>
        const form = document.getElementById("settingUpdate");
        const submitButton = form.querySelector("button[type='submit']");

        form.addEventListener("submit", function() {

            $("#updateButton").html(`
                <span id="">
                    <span class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="true"></span>
                    Updating Setting...
                </span>
            `);

            submitButton.disabled = true;

        });
    </script>
@endpush
