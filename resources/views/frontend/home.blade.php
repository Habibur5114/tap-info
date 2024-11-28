@extends('frontend.layouts2.master')
@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('meta')
    <meta property="og:title" content="{{ $og_title ?? '' }}" />
    <meta property="og:description" content="{{ $og_description ?? '' }}" />
    <meta property="og:image" content="{{ asset($og_image) }}" />
    <meta name="description" content="{{ $row->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $row->meta_keywords ?? $meta_keywords }}">
@endsection

@section('content')
    <div class="banner_sec bg-dark position-relative overflow-hidden">
        <div class="banner_wrap">
            <div class="container">
                <div class="banner_content text-center text-lg-start">
                    <h1 class="text-white mb-4">{{ $home->home_title }}</h1>
                    <p class="text-white mb-4">{{ $home->home_description }}</p>
                    @if ($home->home_btn1)
                        <a href="{{ $home->banner_btn1_link ?? '' }}"
                            class="btn btn-primary m-2 ms-0">{{ $home->home_btn1 }}</a>
                    @endif
                    @if ($home->home_btn2)
                        <a href="{{ route('frontend.contact-sales') }}"
                            class="btn btn-outline-light m-2">{{ $home->home_btn2 }}</a>
                    @endif
                </div>
            </div>
        </div>

        <video autoplay muted loop>
            <source src="{{ asset($home->home_video) }}" type="video/mp4">
        </video>
        <div class="shape_divider position-absolute w-100 z-3" style="bottom: -2px !important;">
            <svg class="section-divider section-divider-auto" fill="#f8fafc" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1200 70">
                <path
                    d="M21 65c21.5 0 119-17.12 221-19.634 102-2.513 149 10.558 223 10.558S575 49.89 678 36.82c103-13.071 255-3.016 430 19.104 27.85 3.52 70 9.551 92 14.076H0s-.5-5 21-5Z">
                </path>
            </svg>

        </div>
    </div>

    @if ($partners && count($partners) > 0)
        {{-- brand section --}}
        <div class="our_partner pt-5 pb-8">
            <div class="container">
                <div class="heading text-center pb-5">
                    <h3>{{ __('main.taponlink is loved by individuals at brands like') }}</h3>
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
    @if ($sliders && count($sliders) > 0)
        <div class="about_sec overflow-hidden position-relative">
            <div class="container">
                <div class="row d-flex justify-content-center">
                    <div class="col-xl-9">
                        <div class="position-relative">
                            <div class="mb-5 mb-lg-0">
                                <div class="swiper mySwiper card_carousel">
                                    <div class="swiper-wrapper">
                                        @foreach ($sliders as $key => $slider)
                                            <div class="swiper-slide">
                                                <div class="card text-center">
                                                    <div class="dbc-video-wrapper swoosh">
                                                        <video autoplay loop muted>
                                                            <source src="{{ asset($slider->video) }}">
                                                        </video>
                                                    </div>
                                                    <img src="{{ asset($slider->thumbnail) }}" class="img-fluid"
                                                        alt="{{ $slider->title }}">
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                            <div class="about_content">
                                <div class="row">
                                    <div class="col-lg-5"></div>
                                    <div class="col-lg-7">
                                        <h3>{{ $blog->title ?? '' }}</h3>
                                        <p>{!! $blog->short_description ?? '' !!}</p>
                                        <a
                                            href="{{ route('frontend.blogs.details', ['cat_slug' => $blog->cat_slug, 'slug' => $blog->slug]) }}">{{ __('Learn more') }}
                                            → </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif


    @if ($partners && count($partners) > 0)
        <div class="reviews-section pt-5 pb-5">
            <div class="reviews_wrapper">
                <h4 class="text-center">{{ __('main.our_partner_comments') }}</h4>
                <div id="carouselTicker-destructor-example" class="carouselTicker">
                    <ul class="carouselTicker__list">
                        @foreach ($partners as $key => $partner)
                            <li class="carouselTicker__item">
                                <div class="review_item card h-100 border-0 rounded-4">
                                    <p>{{ $partner->comment }}</p>
                                    <a href="#">
                                        <img src="{{ asset($partner->logo) }}" class="img-fluid"
                                            alt="{{ $partner->title }}">
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="email_signatures pt-8 pb-8 position-relative overflow-hidden bg-white">
        <div class="container">
            <div class="row gy-4 gy-xl-0 pb-xl-8 d-flex justify-content-center">
                <div class="col-xl-9">
                    <div class="row gy-4 gy-lg-0 mb_xl_8 d-flex align-items-center">
                        <div class="col-lg-6 order-lg-2">
                            <div class="image-wrapper email-feature">
                                <img src="{{ asset('assets/front/images/email-resized.webp') }}"
                                    class="img-fluid feature_img" alt="email-resized" data-aos="fadeIn">
                                <img src="{{ asset('assets/front/images/qr-code.webp') }}" class="img-fluid signature_2"
                                    alt="qr code" data-aos="fade-up" data-aos-duration="2000">
                                <img src="{{ asset('assets/front/images/email-signature-squares.webp') }}"
                                    class="signature_1 img-fluid" alt="email-signature-squares" data-aos="fade-up"
                                    data-aos-duration="1500">
                                <img src="{{ asset('assets/front/images/email-signature.webp') }}"
                                    class="img-fluid signature_3" alt="signature" data-aos="fade-up">
                            </div>
                        </div>
                        <div class="col-lg-6 order-lg-1">
                            <div class="about_content">
                                <h3>{{ $blog2->title ?? '' }}</h3>
                                <p> {!! $blog2->short_description ?? '' !!}
                                </p>
                                <a
                                    href="{{ route('frontend.blogs.details', ['cat_slug' => $blog2->cat_slug, 'slug' => $blog2->slug]) }}">
                                    {{ __('Learn more') }}
                                    →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="shape_divider position-absolute w-100 z-3 bottom-0">
            <svg class="section-divider section-divider-auto" fill="#f8fafc" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1200 70">
                <path
                    d="M1180 25.5c0-8.525-6.98-15.5-15.5-15.5-8.53 0-15.5 6.975-15.5 15.5s6.97 15.5 15.5 15.5c8.52 0 15.5-6.975 15.5-15.5ZM103 19c0-10.47-8.53-19-19-19S65 8.53 65 19s8.53 19 19 19 19-8.53 19-19Zm247-1c0-6.1-4.9-11-11-11s-11 4.9-11 11 4.9 11 11 11 11-4.9 11-11ZM21 65c21.5 0 119-17.12 221-19.634 102-2.513 149 10.558 223 10.558S575 49.89 678 36.82c103-13.071 255-3.016 430 19.104 27.85 3.52 70 9.551 92 14.076H0s-.5-5 21-5Zm0 0c21.5 0 119-17.12 221-19.634 102-2.513 149 10.558 223 10.558S575 49.89 678 36.82c103-13.071 255-3.016 430 19.104M21 65c21.5 0 119-17.12 221-19.634 102-2.513 149 10.558 223 10.558S575 49.89 678 36.82c103-13.071 255-3.016 430 19.104M21 65c21.5 0 119-17.12 221-19.634 102-2.513 149 10.558 223 10.558S575 49.89 678 36.82c103-13.071 255-3.016 430 19.104">
                </path>
            </svg>
        </div>
    </div>

    <div class="virtual_back position-relative pb-8 mb-5">
        <div class="container">
            <div class="row gy-4 gy-xl-0 d-flex justify-content-center">
                <div class="col-xl-9">
                    <div class="d-lg-flex align-items-center mb-5">
                        <div class="left_content mb-3 mb-lg-0">
                            <h3>{{ $blog3->title ?? '' }}</h3>
                            <a
                                href="{{ route('frontend.blogs.details', ['cat_slug' => $blog3->cat_slug, 'slug' => $blog3->slug]) }}">{{ __('Learn more') }}
                                →</a>
                        </div>
                        <div class="right_desc">
                            <p>
                                {!! $blog3->short_description ?? '' !!}
                            </p>
                        </div>
                    </div>

                    <div class="text-center">
                        <video autoplay muted loop class="w-100 rounded-4 shadow-lg"
                            poster="{{ asset($home->intro_video_thumb) }}">
                            <source src="{{ asset($home->intro_video) }}" type="video/mp4">
                        </video>
                    </div>


                </div>
            </div>
        </div>
    </div>



    <div class="home-feature-section pb-8">
        <div class="container">
            <div class="row gy-4 gy-xl-0 d-flex justify-content-center">
                <div class="col-xl-9">
                    <div class="row gy-4 gy-lg-0">
                        <div class="col-lg-6 col-xl-7">
                            <div class="bento-text-box feature-image">
                                <div class="feature-image-overlay"></div>
                                <h2 class="bento-header white">{{ $home->promotion_video_title }}</h2>
                                <div class="background-video-4">
                                    <video autoplay muted="" loop playsinline="" data-object-fit="cover"
                                        poster="{{ asset($home->promotion_video_thumb ?? '') }}">
                                        <source src="{{ asset($home->promotion_video ?? '') }}">
                                    </video>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-xl-5">
                            <div class="bento-text-box grid-1-2 mb-4">
                                <h2 class="above-title bento">{{ $blog4->title ?? '' }}</h2>

                                <div class="bento-text">
                                    <p>
                                        {!! $blog4->short_description ?? '' !!}
                                    </p>
                                    <a
                                        href="{{ route('frontend.blogs.details', ['cat_slug' => $blog4->cat_slug, 'slug' => $blog4->slug]) }}">{{ __('Learn more') }}
                                        → </a>
                                </div>
                            </div>
                            <div class="about_content shadow-none">
                                <h2 class="">{{ $blog5->title ?? '' }} </h2>
                                <p>{!! $blog5->short_description ?? '' !!}</p>
                                <a
                                    href="{{ route('frontend.blogs.details', ['cat_slug' => $blog5->cat_slug, 'slug' => $blog5->slug]) }}">{{ __('Learn more') }}
                                    → </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>





    <div class="home-feature-section  position-relative">
        <div class="container">
            <div class="row gy-4 gy-xl-0 d-flex mb-5 justify-content-center">
                <div class="col-xl-9">
                    <div class="d-lg-flex align-items-center mb-5">
                        <div class="left_content mb-3 mb-lg-0">
                            <h3>{{ $blog6->title ?? '' }}</h3>
                            <a href="{{ route('frontend.pricing') }}">{{ __('main.view_pricing') }} →</a>
                        </div>
                        <div class="right_desc">
                            <p>{!! $blog6->short_description ?? '' !!}</p>
                        </div>
                    </div>

                    <div class="row gy-4 gy-md-0">
                        <div class="col-md-4">
                            <div class="about_card h-100 card">
                                <div class="">
                                    <img class="mb-2" src="{{ asset('assets/front/images/icons/user.svg') }}"
                                        alt="Admin Controls">
                                    <h4>
                                        {{ __('main.admin_controls') }}
                                    </h4>
                                    <p>
                                        {{ __('main.set_field-level_permissions_and_push_out_live_updates') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="about_card h-100 card">
                                <div class="">
                                    <img class="mb-2" src="{{ asset('assets/front/images/icons/scale.svg') }}"
                                        alt="Measure and Scale">
                                    <h4>
                                        {{ __('main.measure_and_scale') }}
                                    </h4>
                                    <p>
                                        {{ __('main.Utilize_powerful_analytics_and_integrations') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="about_card h-100 card">
                                <div class="">
                                    <img class="mb-2" src="{{ asset('assets/front/images/icons/trust.svg') }}"
                                        alt="Trusted Security">
                                    <h4>
                                        {{ __('main.trusted_security') }}
                                    </h4>
                                    <p>
                                        {{ __('main.Taponlink_is_SOC_2_compliant_and_GDPR-ready') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="home-feature-section pb-5 pb-xl-0">
        <div class="container">
            <div class="row gy-4 gy-xl-0 d-flex justify-content-center">
                <div class="col-xl-9">
                    <div class="row gy-4 gy-lg-0">
                        <div class="col-lg-6">
                            <div class="card_box pt-5" style="background-color: #4ac9ba;">
                                <h5 class="text-start ps-4">{{ $home->cont1_title }}</h5>
                                <div class="div_block">
                                    <img src="{{ asset($home->cont1_image1) }}" class="address_book1 img-fluid"
                                        alt="{{ $home->cont1_title }}">
                                    <img src="{{ asset($home->cont1_image2) }}" class="address_book2 img-fluid"
                                        alt="{{ $home->cont1_title }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card_box" style="background-color: #a3dfbf;">
                                <p class="pt-5 ps-4 pe-4">{{ $home->cont2_title }}</p>
                                <div class="div_block">
                                    <img src="{{ asset($home->cont2_image1) }}" class="address_book3 img-fluid"
                                        alt="{{ $home->cont2_title }}">
                                    <img src="{{ asset($home->cont2_image2) }}" class="address_book4 img-fluid"
                                        alt="{{ $home->cont2_title }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="about_content mt-4 shadow-none  position-relative overflow-hidden"
                                style="background: #e0f4ea !important; background-color:none !important;">
                                <div class="">
                                    <div class="">
                                        <div class="">
                                            <h3 class="text-black">{{ $blog7->title ?? '' }}</h3>
                                            <p class="text-dark">{!! $blog7->short_description ?? '' !!}</p>
                                            <a href="{{ route('frontend.blogs.details', ['cat_slug' => $blog7->cat_slug, 'slug' => $blog7->slug]) }}"
                                                style="color:#8f60de;"> {{ __('main.learn_more') }} →</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($reviews && count($reviews) > 0)
        <div class="">
            <svg class="section-divider section-divider-auto" fill="#f8f8f8" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1920 80">
                <path d="M1920,80 L0,80 L0,0 C0,0 387,59 960,59 C1533,59 1920,0 1920,0 L1920,80 Z"></path>
            </svg>
        </div>
        <div class="testimonial_sec pt-3 pt-xl-5 pb-xl-5 pb-xl-0">
            <div class="container">
                <div class="row gy-4 gy-xl-0 d-flex justify-content-center">
                    <div class="col-xl-9">
                        <div class="heading_sec mb-xl-5 text-center z-2 position-relative">
                            <h3>{{ __('main.customer_reviews') }}</h3>
                        </div>
                        <div class="row position-relative z-1">

                            <div id="carouselTicker" class="carouselTicker">
                                <ul class="carouselTicker__list">
                                    @foreach ($reviews as $key => $review)
                                        <li class="carouselTicker__item">
                                            <div class="customer-reviews">
                                                <div class="review-text-wrapper">
                                                    <img src="{{ asset('assets/front/images/icons/start.svg') }}"
                                                        alt="star">
                                                    <div class="review">{!! $review->body !!}</div>
                                                </div>
                                                <div class="customer-review-source">
                                                    <div><em> {{ $review->platform }} </em></div>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach

                                </ul>
                            </div>
                            <div class="col-12 d-none d-xl-block">
                                <div class="review_bg float-end">
                                    <img src="{{ asset($home->customer_review_image) }}" class="img-fluid"
                                        alt="Review from customer in various platform">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="contact_sec pt-5 pb-5">
        <div class="container">
            <div class="row gy-4 gy-xl-0 d-flex justify-content-center">
                <div class="col-xl-9 position-relative m-0">
                    <div class="heading_sec pb-5 text-center">
                        <h3>{{ __('main.get_in_touch_with_our_sales_team') }}</h3>
                        <p> {{ __('main.have_a_general_question_about_our_product_plans_or_something_else') }} </p>
                        <span>‍{{ __('main.contact_support') }}</span>
                    </div>
                    <div class="contact_form">
                        <form action="{{ route('frontend.contact.submit') }}" method="post">
                            @csrf
                            <div class="row gx-xl-5">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="firstname" class="form-label">{{ __('main.first_name') }} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="firstname" id="firstname" class="form-control"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="lastname" class="form-label">{{ __('main.last_name') }} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="lastname" id="lastname" class="form-control"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">{{ __('main.work_email') }}
                                            <span class="text-danger">*</span> <br>
                                            <small>{{ __('main.please_provide_your_company_email_address') }}</small>
                                        </label>
                                        <input type="email" name="email" id="email" class="form-control"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="country_name" class="form-label">{{ __('main.phone_number') }}
                                            <span class="text-danger">*</span><br>
                                            <small>{{ __('main.please_include_your_country_code') }}</small>
                                        </label>
                                        <div class="input-group">
                                            <input type="tel" class="form-control bg-transparent" id="phone"
                                                name="phone" required>
                                            <input type="hidden" id="country_code" name="country_code">
                                            <input type="hidden" id="country_name" name="country_name">
                                        </div>
                                        {{-- <div class="row g-1">
                                        <div class="col-4">
                                            <select id="country_name" name="country_name" class="form-select form-control me-2" required>
                                                <option value="BN" data-code="+880" selected>Bangladesh</option>
                                                <option value="AF" data-code="+93">Afghanistan</option>
                                                <option value="AL" data-code="+355">Albania</option>
                                                <option value="DZ" data-code="+213">Algeria</option>
                                                <option value="AS" data-code="+1684">American Samoa</option>
                                                <option value="AD" data-code="+376">Andorra</option>
                                                <option value="AO" data-code="+244">Angola</option>
                                                <option value="AI" data-code="+1264">Anguilla</option>
                                                <option value="AG" data-code="+1268">Antigua and Barbuda
                                                </option>
                                                <option value="AR" data-code="+54">Argentina</option>
                                                <option value="AM" data-code="+374">Armenia</option>
                                                <option value="AW" data-code="+297">Aruba</option>
                                                <option value="AU" data-code="+61">Australia</option>
                                                <option value="AT" data-code="+43">Austria</option>
                                                <option value="AZ" data-code="+994">Azerbaijan</option>
                                                <option value="BS" data-code="+1242">Bahamas</option>
                                                <option value="BH" data-code="+973">Bahrain</option>
                                                <option value="BD" data-code="+880">Bangladesh</option>
                                                <option value="BB" data-code="+1246">Barbados</option>
                                                <option value="BY" data-code="+375">Belarus</option>
                                                <option value="BE" data-code="+32">Belgium</option>
                                                <option value="BZ" data-code="+501">Belize</option>
                                                <option value="BJ" data-code="+229">Benin</option>
                                                <option value="BM" data-code="+1441">Bermuda</option>
                                                <option value="BT" data-code="+975">Bhutan</option>
                                                <option value="BO" data-code="+591">Bolivia</option>
                                                <option value="BA" data-code="+387">Bosnia and Herzegovina
                                                </option>
                                                <option value="BW" data-code="+267">Botswana</option>
                                                <option value="BR" data-code="+55">Brazil</option>
                                                <option value="IO" data-code="+246">British Indian Ocean
                                                    Territory
                                                </option>
                                                <option value="VG" data-code="+1284">British Virgin Islands
                                                </option>
                                                <option value="BN" data-code="+673">Brunei</option>
                                                <option value="BG" data-code="+359">Bulgaria</option>
                                                <option value="BF" data-code="+226">Burkina Faso</option>
                                                <option value="BI" data-code="+257">Burundi</option>
                                            </select>
                                        </div>
                                        <div class="col-8">
                                            <div class="input-group">
                                                <input id="country_code" name="country_code" class="form-control rounded-end-0 input-group-text text-start border-end-0" value="+880" readonly>
                                                <input type="text" name="phone_number" id="phone_number" class="form-control border-start-0 ps-1" required>
                                            </div>
                                        </div>
                                    </div> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="jobtitle" class="form-label">{{ __('main.job_title') }} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="jobtitle" id="jobtitle" class="form-control"
                                            required>
                                    </div>
                                </div>

                                <div class="col-12 text-center">
                                    <button type="submit"
                                        class="btn btn-primary">{{ __('main.schedule_a_demo') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="hero_section pt-5 mt-3">
        <div class="container">
            <div class="row gy-4 gy-xl-0 d-flex justify-content-center">
                <div class="col-xl-9 position-relative">
                    <div class="heading_sec mb-5 text-center">
                        <h3 class="text-white m-0">{{ $home->create_card_title }}</h3>
                        <p>{{ $home->create_card_subtitle }}</p>
                        <a href="{{ $home->create_card_link }}" class="btn btn-primary">{{ __('Get Started') }}</a>
                    </div>
                    <div class="text-center">
                        <img src="{{ asset($home->create_card_image) }}" class="img-fluid"
                            alt="{{ $home->create_card_title }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($faqs && count($faqs) > 0)
        <div class="faq_section pt-5 pb-5">
            <div class="container">
                <div class="row gy-4 gy-xl-0 d-flex justify-content-center">
                    <div class="col-xl-9 position-relative">
                        <div class="heading_sec mb-5 text-center">
                            <h3 class="m-0">{{ __('main.frequently_asked_questions') }}</h3>
                        </div>
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            @foreach ($faqs as $key => $faq)
                                <div class="accordion-item mb-2">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button px-3 collapsed" type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseOne{{ $key }}" aria-expanded="false"
                                            aria-controls="flush-collapseOne{{ $key }}">
                                            {{ $faq->title }}
                                        </button>
                                    </h2>
                                    <div id="flush-collapseOne{{ $key }}" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">{{ $faq->body }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
@push('script')
    <script>
        $('#brandcarouselTicker').carouselTicker({
            delay: 15
        });
        document.addEventListener("DOMContentLoaded", function() {
            const input = document.querySelector("#phone");
            const countryCodeInput = document.querySelector("#country_code");
            const countryNameInput = document.querySelector("#country_name");

            // Initialize intl-tel-input with user's location-based initial country
            const iti = window.intlTelInput(input, {
                initialCountry: "auto",
                separateDialCode: true,
                autoPlaceholder: false,
                geoIpLookup: function(callback) {
                    fetch('https://ipinfo.io?token=004e35e9856277') // Replace with your IPInfo token
                        .then(response => response.json())
                        .then(data => {
                            const countryCode = data && data.country ? data.country.toLowerCase() :
                                'us';
                            callback(countryCode);
                        })
                        .catch(() => {
                            callback('us'); // Default to 'us' if there's an error
                        });
                },
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
            });

            // Populate hidden inputs on load if a country is selected
            if (iti.getSelectedCountryData()) {
                const selectedCountryData = iti.getSelectedCountryData();
                countryCodeInput.value = selectedCountryData.dialCode;
                countryNameInput.value = selectedCountryData.iso2;
            }

            // Update hidden inputs whenever the country changes
            input.addEventListener("countrychange", function() {
                const selectedCountryData = iti.getSelectedCountryData();
                countryCodeInput.value = selectedCountryData.dialCode;
                countryNameInput.value = selectedCountryData.iso2;
            });
        });
    </script>
@endpush
