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
<div class="sharing-card-content pt-2">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-8">
                <div class="row">
                    <div class="col-md-8 p-3">
                        <div class="mt-2">
                            <p class="above-title text-start">NOT YOUR AVERAGE ADDRESS BOOK</p>
                            <h2 class="heading-92 text-start">{{__('main.business_contact_manager')}}</h2>
                            <p class="subheading---esig text-start">Treat your business contacts like business contacts
                                with a contact manager made for professionals.</p>
                        </div>
                        <div class="pb-3">
                            <button class="btn btn-lg btn-primary px-5">
                                {{__('main.create_card')}}
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center text-lg-start">
                            <img src="{{ asset('assets/front/images/sharing-banner.png') }}" class="img-fluid" alt=""
                                width="300">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="our_partner pt-5 pb-8 mt-5">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-10">
                <div class="row">
                    <div class="col-md-6 text-start">
                        <h2 class="fw-bold">
                            Track and nurture your professional relationships with a smart address book
                        </h2>
                    </div>
                    <div class="col-md-6 text-start">
                        <p class="fs-6">
                            HiHello’s smart address book is your free professional customer relationship management
                            tool. Effortlessly manage business contacts with custom organization tools, seamless contact
                            syncing, built-in notes, and more. All while keeping your personal contacts personal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="pt-5 pb-8 mt-5">
    <div class="container">
        <div class="heading text-center">
            <h2>{{__('main.discover_more_about_your_contact_manager')}}</h2>
            <p class="fs-6">{{__('main.get_the_most_out_of_your_Taponlink_address_book_with_these_in-depth_resources_and_guides')}}</p>
        </div>
        <div class="row d-flex justify-content-center">
            <div class="col-xl-10">
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="card border-0 h-100">
                            <img src="{{asset('assets/front/images/poster2.jpg')}}" alt="">
                            <div class="card-body text-center">
                                <h5 class="card-title">Master Your Contacts: Tips and Tricks for Using HiHello's Business Contact Manager</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="card border-0 h-100">
                            <img src="{{asset('assets/front/images/poster2.jpg')}}" alt="">
                            <div class="card-body text-center">
                                <h5 class="card-title">Master Your Contacts: Tips and Tricks for Using HiHello's Business Contact Manager</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="card border-0 h-100">
                            <img src="{{asset('assets/front/images/poster2.jpg')}}" alt="">
                            <div class="card-body text-center">
                                <h5 class="card-title">Master Your Contacts: Tips and Tricks for Using HiHello's Business Contact Manager</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <button class="btn btn-primary">{{__('main.learn_more')}}</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
@endpush
