@extends('user.layouts.app')

@section('title')
{{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')

@push('style')
<link href="{{ asset('assets/css/croppie.css') }}" rel="stylesheet" />
<style>
body {
    background: #fff !important;
}

.btn-group-sm>.btn,
.btn-sm {
    padding: .25rem .5rem !important;
    font-size: .875rem !important;
}

@media only screen and (min-width: 960px) {
    .img-crop-modal {
        max-width: 650px !important;
    }

    .img-crop-modal .modal-body {
        padding-top: 15px !important;
    }


}


    /* ================== */
  
    .card-container {
        width: 400px;
        height: 250px;
        border-radius: 15px;
        background-color: white;
        overflow: hidden;
        position: relative;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin: 20px 0;
        cursor: pointer; 
    }

    .wave {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #8A4DDE;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .wave svg {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: auto;
    }

    .design-option {
        width: 100%;
        height: 80px;
        background-color: #8A4DDE;
        border-radius: 15px;
        margin: 10px 0;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        text-align: center;
    }

    .design-option.inactive {
        background-color: #f1f1f1;
        color: #8A4DDE;
    }

    .active-option {
        background-color: #8A4DDE;
        color: white;
    }

    .nav-tabs .nav-link {
        color: #8A4DDE;
        font-weight: bold;
    }

    .nav-tabs .nav-link.active {
        border-color: transparent;
    }

    .flat-design {
        display: flex;
        flex-direction: column;
        padding-top: 10px;
        border-radius: 8px;
        cursor: pointer;
    }

    .icon-container {
        width: 100px;
        height: 100px;
        display: flex;
        border-radius: 16px;
        margin-right: 20px;
    }

    .chakra-text {
        font-size: 18px;
        font-weight: bold;
        color: #333;
        margin: 0;
    }

    .color-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-block;
        margin: 5px;
        cursor: pointer;
        position: relative;
        border: 3px solid transparent;
    }

    .color-circle.selected::after {
        content: '\2714';
        color: white;
        font-size: 20px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-weight: bold;
    }

    .color-rainbow {
        background: linear-gradient(to right, red, orange, yellow, green, blue, indigo, violet);
    }

    .color-purple {
        background-color: #9b59b6;
    }

    .color-blue {
        background-color: #2980b9;
    }

    .color-lightblue {
        background-color: #48c9b0;
    }

    .color-green {
        background-color: #27ae60;
    }

    .color-yellow {
        background-color: #f1c40f;
    }

    .color-orange {
        background-color: #e67e22;
    }

    .color-red {
        background-color: #e74c3c;
    }

    .color-pink {
        background-color: #ff69b4;
    }

    .color-gray {
        background-color: #7f8c8d;
    }

    .color-circle:hover {
        opacity: 0.8;
    }


    .profile-photo {
        background-color: #EEEDEB !important;
        border-radius: 20px;
        margin-top: 10px;
    }

    .icon-box a {
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .icon-box i {
        margin-right: 5px;
    }

    .card-ex {
        background-color: #edf2f7;
        margin-top: 20px;
        color: #718096;
    }

    .card-part {
        box-shadow: rgba(50, 50, 93, 0.25) 0px 30px 60px -12px inset, rgba(0, 0, 0, 0.3) 0px 18px 36px -18px inset;
    }

    .search-input {
        position: relative;
    }

    .search-input i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
    }

    .search-input input {
        padding-left: 40px;
        margin-bottom: 10px;
    }


    .scrollable-div {
        height: 100vh;
        overflow-y: scroll;
        overflow-x: hidden;
    }

    .btn-container {
        height: 80px;
        background: white;

    }

    .additional-field {
        height: 250px;
        border: 2px dotted;
        margin-top: 20px;
        margin-bottom: 20px;
        background: #edf2f7;
        border-radius: 10px;

    }

    .additional-field p {
        text-align: center;
        line-height: 140px;
        color: grey;
    }

    .additional-text {
        font-size: 13px;
        padding: 20px;
        color: #171923;
    }

    .additional-text i {
        margin-left: 5px;
    }

    .flat-text {
        text-align: center;
        padding: 10px;
    }

@media only screen and (max-device-width: 480px) {
    
}
</style>
@endpush

@section('breadcrumb')
<li class="breadcrumb-item active">{{__('messages.common.create_card')}}</li>
@endsection

@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-4 card-part">
                <div class="card-container">
                    <div class="wave">
                        <svg viewBox="0 0 500 150" preserveAspectRatio="none">
                            <path
                                d="M0.00,49.98 C150.00,150.00 349.95,-50.00 500.00,49.98 L500.00,150.00 L0.00,150.00 Z"
                                style="stroke: none; fill: white;"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 tab-part">
                <div class="container">
                    <!-- Tab Navigation -->
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                                aria-controls="home" aria-selected="true">Display</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab"
                                aria-controls="profile" aria-selected="false">Information</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="messages-tab" data-toggle="tab" href="#messages" role="tab"
                                aria-controls="messages" aria-selected="false">Fields</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="card-tab" data-toggle="tab" href="#card" role="tab"
                                aria-controls="card" aria-selected="false">Card</a>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="scrollable-div">
                        <div class="tab-content" id="myTabContent">
                            <!-- Display Tab -->
                            <div class="tab-pane fade show active mb-3" id="home" role="tabpanel"
                                aria-labelledby="home-tab">
                                <div class="row">
                                    <div class="col-xl-8">
                                        <p class="mt-3"><strong>{{__('Design')}}</strong></p>
                                        <div class="display-section d-flex mb-3">
                                            <!-- Classic Design Option -->
                                            <div class="chakra-stack flat-design" aria-hidden="true" data-checked="">
                                                <div class="icon-container">
                                                    <svg viewBox="0 0 72 72" focusable="false" class="chakra-icon">
                                                        <g clip-path="url(#clip0_classic)">
                                                            <rect width="72" height="72" rx="16" fill="#8A4DDE"></rect>
                                                            <path d="M72 72.5V30C50 50 22 20 0 40V72.5H72Z"
                                                                fill="white">
                                                            </path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_classic">
                                                                <rect width="72" height="72" rx="16" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                                <p class="chakra-text flat-text">Classic</p>
                                            </div>
                                            <!-- Classic Design Option -->
                                            <div class="chakra-stack flat-design" aria-hidden="true" data-checked="">
                                                <div class="icon-container">
                                                    <svg viewBox="0 0 72 72" focusable="false"
                                                        class="chakra-icon chakra-icon css-1uz6nvy">
                                                        <g clip-path="url(#clip0_805_62524)">
                                                            <rect fill="white" height="72" rx="16" width="72"></rect>
                                                            <g clip-path="url(#clip1_805_62524)">
                                                                <path d="M0 -16.875H72V30.3333L0 55.637V-16.875Z"
                                                                    fill="url(#paint0_linear_805_62524)"></path>
                                                                <circle cx="53" cy="27.125" fill="#EDF2F7" r="14">
                                                                </circle>
                                                            </g>
                                                        </g>
                                                        <defs>
                                                            <linearGradient gradientUnits="userSpaceOnUse"
                                                                id="paint0_linear_805_62524" x1="36" x2="36"
                                                                y1="-16.875" y2="55.637">
                                                                <stop offset="0" stop-color="#8A4DDE"></stop>
                                                                <stop offset="0.75" stop-color="#8A4DDE"
                                                                    stop-opacity="0.75"></stop>
                                                            </linearGradient>
                                                            <clipPath id="clip0_805_62524">
                                                                <rect fill="white" height="72" rx="16" width="72">
                                                                </rect>
                                                            </clipPath>
                                                            <clipPath id="clip1_805_62524">
                                                                <rect fill="white" height="72.576"
                                                                    transform="translate(0 -16.875)" width="72"></rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                                <p class="chakra-text flat-text">Modern</p>
                                            </div>
                                            <!-- Classic Design Option -->
                                            <div class="chakra-stack flat-design" aria-hidden="true" data-checked="">
                                                <div class="icon-container">
                                                    <svg viewBox="0 0 72 72" focusable="false"
                                                        class="chakra-icon chakra-icon css-1uz6nvy">
                                                        <g clip-path="url(#a)">
                                                            <rect fill="#F5F5F5" height="72" rx="16" width="72"></rect>
                                                            <circle cx="36" cy="-6.75" fill="#8A4DDE" r="59.625">
                                                            </circle>
                                                            <path d="M15.75 42.75h41.625v13.5H15.75z" fill="#fff">
                                                            </path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="a">
                                                                <rect fill="#fff" height="72" rx="16" width="72"></rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                                <p class="chakra-text flat-text">Sleek</p>
                                            </div>
                                            <!-- Classic Design Option -->
                                            <div class="chakra-stack flat-design" aria-hidden="true" data-checked="">
                                                <div class="icon-container">
                                                    <svg viewBox="0 0 72 72" focusable="false"
                                                        class="chakra-icon chakra-icon css-1uz6nvy">
                                                        <g clip-path="url(#a)">
                                                            <rect fill="#fff" height="72" rx="16" width="72"></rect>
                                                            <g clip-path="url(#b)" fill="#8A4DDE">
                                                                <path d="M0-29.25h72v72.512H0z"></path>
                                                                <path
                                                                    d="M0 32.184v4.88c13.344 7.171 24 7.605 40.224-.83 16.224-8.436 24-7.34 31.776-5.4V29.57c-17.856-5.99-32.352 5.845-43.584 8.798C17.184 41.319 9.888 39.21 0 32.184Z">
                                                                </path>
                                                            </g>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="a">
                                                                <rect fill="#fff" height="72" rx="16" width="72"></rect>
                                                            </clipPath>
                                                            <clipPath id="b">
                                                                <path d="M0-29.25h72v72.576H0z" fill="#fff"></path>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                                <p class="chakra-text flat-text">Flat</p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <hr>
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <h5 class="mb-0">Profile Photo</h5>
                                    </div>
                                    <div class="col-xl-3">
                                        <i title="Available With Taponlink Professional" class="fa-solid fa-star"
                                            style="font-size:14px; color: #0d6efd;"></i>
                                    </div>

                                    <div class="col-auto ms-auto">
                                        <button type="button" class="btn btn-light border" style="font-weight: 500;">
                                            Add Photo or Video
                                        </button>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-auto">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="profile-photo bg-light d-flex justify-content-center align-items-center"
                                                style="width: 100px; height: 100px;">
                                                <i class="fa-solid fa-user-large"
                                                    style="font-size: 70px; color: #adb5bd;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr>

                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <h5 class="mb-0">Color</h5>
                                        <div class="d-inline-block">
                                            <span class="color-circle color-rainbow"></span>
                                            <span class="color-circle color-purple"></span>
                                            <span class="color-circle color-blue"></span>
                                            <span class="color-circle color-lightblue"></span>
                                            <span class="color-circle color-green selected"></span>
                                            <span class="color-circle color-yellow"></span>
                                            <span class="color-circle color-orange"></span>
                                            <span class="color-circle color-red"></span>
                                            <span class="color-circle color-pink"></span>
                                            <span class="color-circle color-gray"></span>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row align-items-center">
                                    <div class="col-xl-6">
                                        <h5 class="mb-0">Logo</h5>
                                    </div>
                                    <div class="col-auto ms-auto">
                                        <button type="button" class="btn btn-light border" style="font-weight: 500;">
                                            Add Logo
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-auto">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="profile-photo bg-light d-flex justify-content-center align-items-center"
                                                style="width: 100px; height: 100px;">
                                                <i class="fa-solid fa-user-large"
                                                    style="font-size: 70px; color: #adb5bd;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <h5 class="mb-0">Badges</h5>
                                    </div>
                                    <div class="col-xl-4">
                                        <i title="Available With Taponlink Professional" class="fa-solid fa-star"
                                            style="font-size:14px; color: #0d6efd;"></i>
                                    </div>
                                    <div class="col-auto ms-auto">
                                        <button type="button" class="btn btn-light border" style="font-weight: 500;">
                                            Add Badges
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-auto">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="profile-photo bg-light d-flex justify-content-center align-items-center"
                                                style="width: 100px; height: 100px;">
                                                <i class="fa-solid fa-user-large"
                                                    style="font-size: 70px; color: #adb5bd;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Information Tab -->
                            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                <form action="{{route('user.card.store')}}" method="post" enctype="multipart/form-data">
                                    <p class="mt-3"><strong>{{__('Personal')}}</strong></p>
                                    <hr>
                                    <div class="row">
                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Prefix')}}</label>
                                                <input type="text" name="prefix" class="form-control cin preview_name"
                                                    data-preview="preview_name" data-concat="preview_name"
                                                    value="{{old('prefix')}}" required>
                                            </div>
                                        </div>
                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('First Name')}}</label>
                                                <input type="text" name="first_name"
                                                    class="form-control cin preview_name" data-preview="preview_name"
                                                    data-concat="preview_name" value="{{old('first_name')}}" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Middle Name')}}</label>
                                                <input type="text" name="maiden_name"
                                                    class="form-control cin preview_name" data-preview="preview_name"
                                                    data-concat="preview_name" value="{{old('maiden_name')}}" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Pronouns')}}</label>
                                                <input type="text" name="maiden_name"
                                                    class="form-control cin preview_name" data-preview="preview_name"
                                                    data-concat="preview_name" value="{{old('pronouns')}}" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Last Name')}}</label>
                                                <input type="text" name="last_name"
                                                    class="form-control cin preview_name" data-preview="preview_name"
                                                    data-concat="preview_name" value="{{old('last_name')}}" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Suffix')}}</label>
                                                <input type="text" name="suffix_name"
                                                    class="form-control cin preview_name" data-preview="preview_name"
                                                    data-concat="preview_name" value="{{old('suffix_name')}}" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Accreditations')}}</label>
                                                <input type="text" name="accreditations"
                                                    class="form-control cin preview_accreditations"
                                                    data-preview="preview_accreditations"
                                                    value="{{old('accreditations')}}" required>
                                            </div>
                                        </div>
                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Preferred Name')}}</label>
                                                <input type="text" name="preferred_name"
                                                    class="form-control cin preview_preferred_name"
                                                    data-preview="preview_preferred_name"
                                                    value="{{old('preferred_name')}}" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Pronouns')}}</label>
                                                <input type="text" name="pronouns" class="form-control cin preview_name"
                                                    data-preview="preview_name" data-concat="preview_name"
                                                    value="{{old('pronouns')}}" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-8">
                                            <p class="mt-3"><strong>{{__('Affiliation')}}</strong></p>
                                            <hr>
                                        </div>
                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Title')}}</label>
                                                <textarea name="title" id="" class="form-control cin preview_title"
                                                    data-preview="preview_title" value="{{old('title')}}"
                                                    required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Department')}}</label>
                                                <input type="text" name="department"
                                                    class="form-control cin preview_department"
                                                    data-preview="preview_department" value="{{old('department')}}"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for=""
                                                    class="form-label">{{__('messages.common.company_name')}}</label>
                                                <input type="text" name="company_name"
                                                    class="form-control cin preview_company"
                                                    data-preview="preview_company" value="{{old('company_name')}}"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-xl-8">
                                            <div class="form-group">
                                                <label for="" class="form-label">{{__('Headline')}}</label>
                                                <textarea name="headline" id=""
                                                    class="form-control cin preview_headline"
                                                    data-preview="preview_headline" value="{{old('headline')}}"
                                                    required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- Fields Tab -->
                            <div class="tab-pane fade" id="messages" role="tabpanel" aria-labelledby="messages-tab">

                                <div class="additional-field">
                                    <div class="additional-text">
                                        Additional Fields<i class="fas fa-exclamation-circle"></i>
                                    </div>
                                    <p>Click the field you want to add to your card.</p>
                                </div>

                                <div class="filler_field">
                                    <div class="card p-4" style="background-color: #8F60DE26;">
                                        <h5 class="mb-3">Fields</h5>
                                        <!-- Search bar with icon -->
                                        <div class="search-input">
                                            <i class="fa fa-search"></i>
                                            <input type="text" class="form-control" placeholder="Search">
                                        </div>


                                        <h6>Most Popular</h6>
                                        <div class="icon-box d-flex flex-wrap gap-2">
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fa fa-globe me-4"></i> Website
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fa fa-link me-2"></i> Link
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-instagram me-2"></i> Instagram
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fa fa-envelope me-2"></i> Email
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-linkedin me-2"></i> LinkedIn
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-facebook me-2"></i> Facebook
                                            </a>
                                        </div>

                                        <h5 class="mb-3">Social</h5>
                                        <div class="d-flex icon-box flex-wrap gap-2 mb-4">
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-x-twitter me-2"></i> X.com
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-facebook me-2"></i> Facebook
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-instagram me-2"></i> Instagram
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-snapchat-ghost me-2"></i> Snapchat
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-linkedin me-2"></i> LinkedIn
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-pinterest me-2"></i> Pinterest
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-tiktok me-2"></i> TikTok
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-globe me-2"></i> Xing
                                            </a>
                                        </div>

                                        <!-- Communication Section -->
                                        <h5 class="mb-3">Communication</h5>
                                        <div class="d-flex icon-box flex-wrap gap-2 mb-4">
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-whatsapp me-2"></i> WhatsApp
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-telegram-plane me-2"></i> Telegram
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-discord me-2"></i> Discord
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-comments me-2"></i> WeChat
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-phone me-2"></i> Line
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-signal me-2"></i> Signal
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-envelope me-2"></i> Email
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-phone-alt me-2"></i> Phone
                                            </a>
                                        </div>

                                        <h5 class="mb-3">Conferencing</h5>
                                        <div class="d-flex icon-box flex-wrap gap-2 mb-4">
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-video me-2"></i> Zoom
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-users me-2"></i> Teams
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-chalkboard-teacher me-2"></i> Meet
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-skype me-2"></i> Skype
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-webcam me-2"></i> Webex
                                            </a>
                                        </div>

                                        <!-- Payment Section -->
                                        <h5 class="mb-3">Payment</h5>
                                        <div class="d-flex icon-box flex-wrap gap-2 mb-4">
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-cc-venmo me-2"></i> Venmo
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-paypal me-2"></i> PayPal
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-dollar-sign me-2"></i> Cash App
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-money-check me-2"></i> Zelle
                                            </a>
                                        </div>

                                        <!-- Video Section -->
                                        <h5 class="mb-3">Video</h5>
                                        <div class="d-flex icon-box flex-wrap gap-2 mb-4">
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-youtube me-2"></i> YouTube
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-vimeo me-2"></i> Vimeo
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-tiktok me-2"></i> TikTok
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-twitch me-2"></i> Twitch
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-film me-2"></i> Brightcove
                                            </a>
                                        </div>

                                        <!-- Music Section -->
                                        <h5 class="mb-3">Music</h5>
                                        <div class="d-flex icon-box flex-wrap gap-2 mb-4">
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-spotify me-2"></i> Spotify
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-apple me-2"></i> Apple Music
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-soundcloud me-2"></i> SoundCloud
                                            </a>
                                        </div>

                                        <!-- Design Section -->
                                        <h5 class="mb-3">Design</h5>
                                        <div class="d-flex icon-box flex-wrap gap-2 mb-4">
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-behance me-2"></i> Behance
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-dribbble me-2"></i> Dribbble
                                            </a>
                                        </div>

                                        <!-- Gaming Section -->
                                        <h5 class="mb-3">Gaming</h5>
                                        <div class="d-flex icon-box flex-wrap gap-2 mb-4">
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-gamepad me-2"></i> PSN
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-xbox me-2"></i> Xbox Live
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-gamepad me-2"></i> Nintendo
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-twitch me-2"></i> Twitch
                                            </a>
                                        </div>

                                        <!-- Other Section -->
                                        <h5 class="mb-3">Other</h5>
                                        <div class="d-flex icon-box flex-wrap gap-2 mb-4">
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-globe me-2"></i> Website
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-link me-2"></i> Link
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fab fa-github me-2"></i> GitHub
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-calendar-alt me-2"></i> Calendly
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-file-pdf me-2"></i> PDF
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-patreon me-2"></i> Patreon
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-book me-2"></i> Bookings
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-sticky-note me-2"></i> Note
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-map-marker-alt me-2"></i> Address
                                            </a>
                                            <a href="#" class="btn btn-outline-primary d-flex align-items-center">
                                                <i class="fas fa-calendar-day me-2"></i> Important Date
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card Tab -->
                            <div class="tab-pane fade" id="card" role="tabpanel" aria-labelledby="card-tab">
                                <div class="row">
                                    <div class="col-xl-8">
                                        <div class="card-ex"><i class="fas fa-exclamation-circle"></i>
                                            This field does not appear on the card.</div>
                                    </div>
                                </div>
                                <div class="col-xl-8">
                                    <div class="form-group">
                                        <label for="" class="form-label">{{__('Name')}}</label>
                                        <input type="text" name="card_name" class="form-control cin preview_card_name"
                                            data-preview="preview_card_name" data-concat="preview_name"
                                            value="{{old('card_name')}}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="btn-container py-3 d-flex justify-content-end">
                        <button class="btn btn-outline-primary">Cancel</button>
                        <button class="btn btn-primary mx-3">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>

@endsection

@push('script')
<script src="{{ asset('assets/js/card.js') }}"></script>
<script src="{{ asset('assets/js/croppie.js') }}"></script>
@include('user.card.image_crop')
@endpush