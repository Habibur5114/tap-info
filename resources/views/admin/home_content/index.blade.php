@extends('admin.layouts.master')


@section('settings_menu', 'menu-open')
@section('home', 'active')

@section('title') {{ $data['title'] ?? '' }} @endsection

@push('style')
@endpush

@section('content')
    <div class="content-wrapper overflow-hidden">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2" >
                    <div class="col-sm-6">
                        <h1 class="m-0">{{ $data['title'] ?? 'Page Header' }}</h1>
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
                                <form action="{{ route('admin.settings.homeContent.update') }}" method="post"
                                    enctype="multipart/form-data" id="settingUpdate">
                                    @csrf
                                    <div>
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h3 class="card-title">Banner Section</h3>
                                                    <button type="submit" class="btn btn-success"
                                                    id="updateButton">{{ __('main.update') }}</button>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <video
                                                            src="{{ asset($home->home_video) ?? asset('assets/default.png') }}"
                                                            width="400" height="200" controls autoplay muted loop
                                                            controls></video>
                                                        <div class="mb-3">
                                                            <label class="form-label">{{ __('main.banner_vedio') }}</label>
                                                            <input type="file" class="form-control" name="home_video"
                                                                placeholder="{{ __('main.banner_vedio') }}..."
                                                                accept=".mp4,.webm,.ogg" />
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label">{{ __('main.banner_Title') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" name="home_title"
                                                                value="{{ $home->home_title ?? '' }}"
                                                                placeholder="{{ __('main.banner_title') }}..." required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label">{{ __('main.banner_sub_title') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control"
                                                                name="home_description"
                                                                value="{{ $home->home_description ?? '' }}"
                                                                placeholder="{{ __('main.banner_sub_title') }}..." required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label">{{ __('main.banner_button1') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" name="home_btn1"
                                                                value="{{ $home->home_btn1 ?? '' }}"
                                                                placeholder="{{ __('main.banner_button1') }}..." required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label">{{ __('main.button1_link') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" name="banner_btn1_link"
                                                                value="{{ $home->banner_btn1_link ?? '' }}"
                                                                placeholder="{{ __('main.button1_link') }}..." required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label required">{{ __('main.banner_button2') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" name="home_btn2"
                                                                value="{{ $home->home_btn2 ?? '' }}"
                                                                placeholder="{{ __('main.banner_button2') }}..." required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label">{{ __('main.button2_link') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" name="banner_btn2_link"
                                                                value="{{ $home->banner_btn2_link ?? '' }}"
                                                                placeholder="{{ __('main.button2_link') }}..." required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Partenrs section --}}
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">{{ __('main.individuals_brands_section') }}</h3>
                                        </div>
                                        <div class="card-body">
                                            <p class="text-center"><a href="{{route('admin.brand.index')}}">{{__('main.coming_from_partners')}}</a></p>
                                        </div>
                                    </div>
                                    {{-- Slider section --}}
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">{{ __('main.slider_section') }}</h3>
                                        </div>
                                        <div class="card-body">
                                            <p class="text-center"><a href="{{route('admin.slider.index')}}">{{__('main.coming_from_slider')}}</a></p>
                                            <p class="text-center"><a href="{{route('admin.blog-post.index')}}">{{__('main.content_coming_from_blog')}}</a></p>
                                        </div>
                                    </div>
                                    {{-- Partenrs comment section --}}
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">{{ __('main.partners_comment_section') }}</h3>
                                        </div>
                                        <div class="card-body">
                                            <p class="text-center"><a href="{{route('admin.brand.index')}}">{{__('main.coming_from_partners')}}</a></p>
                                        </div>
                                    </div>

                                    {{-- Intro vedio Section --}}
                                    <div>
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">{{ __('main.intro_vedio_section') }}</h3>
                                            </div>
                                            <div class="card-body">
                                                <div>
                                                    <div class="col-lg-12 mt-5 mb-5">
                                                        <img src="{{ asset($home->intro_video_thumb) ?? asset('assets/default.png') }}"
                                                        height="50" width="350" />
                                                    <div class="mt-3">
                                                        <label
                                                            class="form-label">{{ __('main.intro_vedio_thumb') }}</label>
                                                        <input type="file" class="form-control" name="intro_video_thumb"
                                                            placeholder="{{ __('main.intro_vedio_thumb') }}..."
                                                            accept=".png,.jpg,.jpeg,.gif,.svg,.webp" />
                                                    </div>
                                                    </div>
                                                    <div class="col-lg-12 mt-5 mb-5">
                                                        <video
                                                            src="{{ asset($home->intro_video) ?? asset('assets/default.png') }}"
                                                            width="400" height="200" controls autoplay muted loop
                                                            controls></video>
                                                        <div class="mt-3">
                                                            <label class="form-label">{{ __('main.intro_vedio') }}</label>
                                                            <input type="file" class="form-control" name="intro_video"
                                                                placeholder="{{ __('main.intro_vedio') }}..."
                                                                accept=".mp4,.webm,.ogg" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Promotional Section --}}
                                    <div>
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">{{ __('main.promotional_section') }}</h3>
                                            </div>
                                            <div class="card-body">
                                                <div>
                                                    <div class="col-lg-12 mb-3">
                                                        <div class="">
                                                            <label
                                                                class="form-label required">{{ __('main.promotional_vedio_title') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" name="promotion_video_title"
                                                                value="{{ $home->promotion_video_title ?? '' }}"
                                                                placeholder="{{ __('main.promotional_vedio_title') }}..." required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 mt-5 mb-5">
                                                        <img src="{{ asset($home->promotion_video_thumb) ?? asset('assets/default.png') }}"
                                                            height="50" width="350" />
                                                        <div class="mt-3">
                                                            <label
                                                                class="form-label">{{ __('main.promotional_vedio_thumb') }}</label>
                                                            <input type="file" class="form-control"
                                                                name="promotion_video_thumb"
                                                                placeholder="{{ __('main.promotional_vedio_thumb') }}..."
                                                                accept=".png,.jpg,.jpeg,.gif,.svg,.webp" />
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 mt-5 mb-5">
                                                        <video
                                                            src="{{ asset($home->promotion_video) ?? asset('assets/default.png') }}"
                                                            width="400" height="200" controls autoplay muted loop
                                                            controls></video>
                                                        <div class="mt-3">
                                                            <label class="form-label">{{ __('main.promotional_vedio') }}</label>
                                                            <input type="file" class="form-control" name="promotion_video"
                                                                placeholder="{{ __('main.promotional_vedio') }}..."
                                                                accept=".mp4,.webm,.ogg" />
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
                                                <h3 class="card-title">{{__('main.smarter_contact_section')}}</h3>
                                            </div>
                                            <div class="card-body">
                                                <div>
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label required">{{ __('main.content1_title') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control"
                                                                name="cont1_title"
                                                                value="{{ $home->cont1_title ?? '' }}"
                                                                placeholder="{{ __('main.title') }}..."
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 mt-5 mb-5">
                                                        <img src="{{ asset($home->cont1_image1) ?? asset('assets/default.png') }}"
                                                            height="100" width="100" />
                                                        <div class="mt-3">
                                                            <label
                                                                class="form-label">{{ __('main.content1_image1') }}</label>
                                                            <input type="file" class="form-control"
                                                                name="cont1_image1"
                                                                placeholder="{{ __('main.cont1_image1') }}..."
                                                                accept=".png,.jpg,.jpeg,.gif,.svg,.webp" />
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 mt-5 mb-5">
                                                        <img src="{{ asset($home->cont1_image2) ?? asset('assets/default.png') }}"
                                                            height="100" width="100" />
                                                        <div class="mt-3">
                                                            <label
                                                                class="form-label">{{ __('main.content1_image2') }}</label>
                                                            <input type="file" class="form-control"
                                                                name="cont1_image2"
                                                                placeholder="{{ __('main.cont1_image2') }}..."
                                                                accept=".png,.jpg,.jpeg,.gif,.svg,.webp" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label required">{{ __('main.cont2_title') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control"
                                                                name="cont2_title"
                                                                value="{{ $home->cont2_title ?? '' }}"
                                                                placeholder="{{ __('main.cont2_title') }}..."
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 mt-5 mb-5">
                                                        <img src="{{ asset($home->cont2_image1) ?? asset('assets/default.png') }}"
                                                            height="100" width="100" />
                                                        <div class="mt-3">
                                                            <label
                                                                class="form-label">{{ __('main.cont2_image1') }}</label>
                                                            <input type="file" class="form-control"
                                                                name="cont2_image1"
                                                                placeholder="{{ __('main.cont2_image1') }}..."
                                                                accept=".png,.jpg,.jpeg,.gif,.svg,.webp" />
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 mt-5 mb-5">
                                                        <img src="{{ asset($home->cont2_image2) ?? asset('assets/default.png') }}"
                                                            height="100" width="100" />
                                                        <div class="mt-3">
                                                            <label
                                                                class="form-label">{{ __('main.cont2_image2') }}</label>
                                                            <input type="file" class="form-control"
                                                                name="cont2_image2"
                                                                placeholder="{{ __('main.cont2_image2') }}..."
                                                                accept=".png,.jpg,.jpeg,.gif,.svg,.webp" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Review Section --}}
                                    <div>
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">{{__('main.review_section')}}</h3>
                                            </div>
                                            <div class="card-body">
                                                <div>
                                                    <div class="col-lg-12 mb-5">
                                                        <img src="{{ asset($home->customer_review_image) ?? asset('assets/default.png') }}"
                                                            height="100" width="100" />
                                                        <div class="mt-3">
                                                            <label
                                                                class="form-label">{{ __('main.image') }}</label>
                                                            <input type="file" class="form-control"
                                                                name="customer_review_image"
                                                                placeholder="{{ __('main.image') }}..."
                                                                accept=".png,.jpg,.jpeg,.gif,.svg,.webp" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                     {{-- Review Section --}}
                                     <div>
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">{{__('main.customer_review_section')}}</h3>
                                            </div>
                                            <div class="card-body">
                                                <p class="text-center"><a href="{{route('admin.customer-review.index')}}">{{__('main.coming_from_customer_review')}}</a></p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- FAQ --}}
                                    <div>
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">{{__('main.hero_section')}}</h3>
                                            </div>
                                            <div class="card-body">
                                                <div>
                                                    <div class="col-lg-12 mb-5">
                                                        <img src="{{ asset($home->create_card_image) ?? asset('assets/default.png') }}"
                                                            height="100" width="100" />
                                                        <div class="mt-3">
                                                            <label
                                                                class="form-label">{{ __('main.image') }}</label>
                                                            <input type="file" class="form-control" name="create_card_image"
                                                                placeholder="{{ __('main.image') }}..." accept=".png,.jpg,.jpeg,.gif,.svg,.webp" />
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label required">{{ __('main.title') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control"
                                                                name="create_card_title" value="{{ $home->create_card_title ?? '' }}"
                                                                placeholder="{{ __('main.title') }}..." required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label required">{{ __('main.sub_title') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control"
                                                                name="create_card_subtitle" value="{{ $home->create_card_subtitle ?? '' }}"
                                                                placeholder="{{ __('main.sub_title') }}..." required>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label required">{{ __('main.link') }} <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control"
                                                                name="create_card_link" value="{{ $home->create_card_link ?? '' }}"
                                                                placeholder="{{ __('main.link') }}..." required>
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
                                                    id="updateButton">{{ __('main.update') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-8" style="overflow: hidden;">
                <iframe src="{{ route('home') }}" width="110%" height="100%" style="border: none; transform: scale(0.9); transform-origin: 0 0;"></iframe>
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
