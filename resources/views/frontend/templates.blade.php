@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection

{{-- @section('meta')
    <meta property="og:title" content="{{ $row->meta_title ?? $og_title }}" />
    <meta property="og:description" content="{{ $row->meta_description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($og_image) }}" />
    <meta name="description" content="{{ $row->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $row->meta_keywords ?? $meta_keywords }}">
@endsection --}}

@push('style')
@endpush

@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.templates') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<div class="templates-section mb-5" style="background: url('{{ asset('assets/images/our-templates.jpg') }}') no-repeat center center">
    <div class="container">
        <div class="row justify-content-md-center align-items-center">
            <div class="col-12 col-md-11 col-lg-9 col-xl-8 position-relative z-3">
                <h2 class="text-center">Our Templates</h2>
            </div>
        </div>
    </div>
</div>

<div class="templates-container">
    <div class="vcard-template-section pt-20 pb-5 position-relative">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-01-CEO.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">CEO</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-02-school-teacher.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">School Teacher</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-04-UX-Designer.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">UX Designer</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-05-gym-trainer.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Gym Trainer</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-06-law.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Law</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-07-interior-designer.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Interior Designer</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-08-handyman-incomplete.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Handyman</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-09-developer.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Developer</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-10-doctor.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Doctor</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-11-MakeUpArtist.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Make Up Artist</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-12-tourist-guide.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Tourist Guide</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-13-restaurant.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Restaurant</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-14-NGO.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">NGO</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-03-developer-robin-vai.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Developer</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100  ribbon-box position-relative ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/make/vcard-15-photographer-incomplete.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Photographer</h6>
                        </div>
                    </div>
                </div>

                {{-- <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard37.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Flower Garden vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard36.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Travel Agency vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard35.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Real Estate vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard34.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Photographer vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard33.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Musician vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard32.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Interior Designer vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard31.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Handyman Services vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard30.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Taxi vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard29.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Marriage vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard28.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Pet Clinic vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard27.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Pet Shop vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard26.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Retailer vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard25.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Social Services / NGO vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard24.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Teacher vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard23.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Consultant vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100  ribbon-box position-relative ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard22.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Dynamic vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard21.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Social Media Influencers vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard20.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Chief vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard19.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">MakeUp Artist vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard18.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Corporate CEOs/CXOs vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard17.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Developer vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard16.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Lawyer vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard15.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Stylish vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard14.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Event Planner vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard13.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Doctor vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard12.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Gym Trainer vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard11.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Portfolio vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard10.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Pro Network vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard9.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Corporate Identity vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard8.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Corporate Classic vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard7.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Business Beacon vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard6.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Modern Edge vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard5.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Corporate Connect vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard4.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Professional vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard3.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Clean Canvas vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard2.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Executive Profile vCard</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="template-card h-100 ">
                        <div class="card-img">
                            <img src="{{ asset('assets/images/templates/vcard1.png') }}" class="w-100 img-fluid">
                        </div>
                        <div class="card-body p-0 pt-3 mt-1">
                            <h6 class="text-center">Simple Contact vCard</h6>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</div>

@endsection
@push('script')
@endpush
