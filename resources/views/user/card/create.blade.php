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

@media only screen and (max-device-width: 480px) {}





/* =================== */


/* Card container */
.card-container {
    width: 300px;
    height: 180px;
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
    /* Exact purple color */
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
    background-color: #f1f1f1;
    border-color: transparent;
}


.chakra-stack{
    width: 100px !important;
    height: 100px !important;
    margin-right: 20px;
    text-align:center;
    padding-top: 10px;

}
</style>
@endpush

@section('breadcrumb')
<li class="breadcrumb-item active">{{__('messages.common.create_card')}}</li>
@endsection

@section('content')
<div class="content">
    <div class="container-fluid pt-3">
        <div class="row">
            <div class="col-xl-4">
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

            <div class="col-xl-8">
                <div class="2nd_part">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="display-tab" data-toggle="tab" href="#display" role="tab"
                                aria-controls="display" aria-selected="true">Display</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="information-tab" data-toggle="tab" href="#information" role="tab"
                                aria-controls="information" aria-selected="false">Information</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="fields-tab" data-toggle="tab" href="#fields" role="tab"
                                aria-controls="fields" aria-selected="false">Fields</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="card-tab" data-toggle="tab" href="#card" role="tab"
                                aria-controls="card" aria-selected="false">Card</a>
                        </li>
                    </ul>

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="display" role="tabpanel"
                            aria-labelledby="display-tab">
                            <div class="row justify-content-center mt-3">            
                                <div class="col d-flex">    
                                    <label data-testid="design-selector-item-Classic" class="css-1baulvz"><input
                                            id="radio-:r4:" type="radio" name="designId" value="Classic" checked=""
                                            style="border: 0px; clip: rect(0px, 0px, 0px, 0px); height: 1px; width: 1px; margin: -1px; padding: 0px; overflow: hidden; white-space: nowrap; position: absolute;">
                                        <div class="chakra-stack css-1a5mgnt" aria-hidden="true" data-checked="">
                                            <div class="css-1v3pg0j"><svg viewBox="0 0 72 72" focusable="false"
                                                    class="chakra-icon chakra-icon css-123gzg5">
                                                    <g clip-path="url(#clip0_1931_53838)">
                                                        <path d="M0 -24H72V54H0V-24Z" fill="currentColor"></path>
                                                        <path
                                                            d="M72 72.5V39.18C44.16 29.9533 29.568 63.3176 0 41.7337V72.5H72Z"
                                                            fill="white"></path>
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_1931_53838">
                                                            <rect fill="white" height="72" rx="16" width="72"></rect>
                                                        </clipPath>
                                                    </defs>
                                                </svg></div>
                                            <p class="chakra-text css-1krxe8n">Classic</p>
                                        </div>
                                    </label>
                                    <label data-testid="design-selector-item-Classic" class="css-1baulvz"><input
                                            id="radio-:r4:" type="radio" name="designId" value="Classic" checked=""
                                            style="border: 0px; clip: rect(0px, 0px, 0px, 0px); height: 1px; width: 1px; margin: -1px; padding: 0px; overflow: hidden; white-space: nowrap; position: absolute;">
                                        <div class="chakra-stack css-1a5mgnt" aria-hidden="true" data-checked="">
                                            <div class="css-1v3pg0j"><svg viewBox="0 0 72 72" focusable="false"
                                                    class="chakra-icon chakra-icon css-123gzg5">
                                                    <g clip-path="url(#clip0_1931_53838)">
                                                        <path d="M0 -24H72V54H0V-24Z" fill="currentColor"></path>
                                                        <path
                                                            d="M72 72.5V39.18C44.16 29.9533 29.568 63.3176 0 41.7337V72.5H72Z"
                                                            fill="white"></path>
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_1931_53838">
                                                            <rect fill="white" height="72" rx="16" width="72"></rect>
                                                        </clipPath>
                                                    </defs>
                                                </svg></div>
                                            <p class="chakra-text css-1krxe8n">Modern</p>
                                        </div>
                                    </label>

                                    <label data-testid="design-selector-item-Classic" class="css-1baulvz"><input
                                            id="radio-:r4:" type="radio" name="designId" value="Classic" checked=""
                                            style="border: 0px; clip: rect(0px, 0px, 0px, 0px); height: 1px; width: 1px; margin: -1px; padding: 0px; overflow: hidden; white-space: nowrap; position: absolute;">
                                        <div class="chakra-stack css-1a5mgnt" aria-hidden="true" data-checked="">
                                            <div class="css-1v3pg0j"><svg viewBox="0 0 72 72" focusable="false"
                                                    class="chakra-icon chakra-icon css-123gzg5">
                                                    <g clip-path="url(#clip0_1931_53838)">
                                                        <path d="M0 -24H72V54H0V-24Z" fill="currentColor"></path>
                                                        <path
                                                            d="M72 72.5V39.18C44.16 29.9533 29.568 63.3176 0 41.7337V72.5H72Z"
                                                            fill="white"></path>
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_1931_53838">
                                                            <rect fill="white" height="72" rx="16" width="72"></rect>
                                                        </clipPath>
                                                    </defs>
                                                </svg></div>
                                            <p class="chakra-text css-1krxe8n">Sleek</p>
                                        </div>
                                    </label>

                                    <label data-testid="design-selector-item-Classic" class="css-1baulvz"><input
                                            id="radio-:r4:" type="radio" name="designId" value="Classic" checked=""
                                            style="border: 0px; clip: rect(0px, 0px, 0px, 0px); height: 1px; width: 1px; margin: -1px; padding: 0px; overflow: hidden; white-space: nowrap; position: absolute;">
                                        <div class="chakra-stack css-1a5mgnt" aria-hidden="true" data-checked="">
                                            <div class="css-1v3pg0j"><svg viewBox="0 0 72 72" focusable="false"
                                                    class="chakra-icon chakra-icon css-123gzg5">
                                                    <g clip-path="url(#clip0_1931_53838)">
                                                        <path d="M0 -24H72V54H0V-24Z" fill="currentColor"></path>
                                                        <path
                                                            d="M72 72.5V39.18C44.16 29.9533 29.568 63.3176 0 41.7337V72.5H72Z"
                                                            fill="white"></path>
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_1931_53838">
                                                            <rect fill="white" height="72" rx="16" width="72"></rect>
                                                        </clipPath>
                                                    </defs>
                                                </svg></div>
                                            <p class="chakra-text css-1krxe8n">Flat</p>
                                        </div>
                                    </label>
                                    
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="information" role="tabpanel" aria-labelledby="information-tab">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="" class="form-label">{{__('main.first_name')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="first_name" class="form-control cin preview_name"
                                            data-preview="preview_name" data-concat="preview_name"
                                            placeholder="{{__('main.first_name')}}" value="{{old('first_name')}}"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="" class="form-label">{{__('main.last_name')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="last_name" class="form-control cin preview_name"
                                            data-preview="preview_name" data-concat="preview_name"
                                            placeholder="{{__('main.last_name')}}" value="{{old('last_name')}}"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="" class="form-label">{{__('main.email')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control cin preview_email"
                                            data-preview="preview_email" placeholder="{{__('main.email')}}"
                                            value="{{old('email')}}" required>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="" class="form-label">{{__('main.phone')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="tel" name="phone" class="form-control cin preview_phone"
                                            data-preview="preview_phone" placeholder="{{__('main.phone')}}"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                            value="{{old('phone')}}" required>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="" class="form-label">{{__('messages.common.designation')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="designation"
                                            class="form-control cin preview_designation"
                                            data-preview="preview_designation"
                                            placeholder="{{__('messages.common.designation')}}"
                                            value="{{old('designation')}}" required>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="" class="form-label">{{__('messages.common.company_name')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="company_name" class="form-control cin preview_company"
                                            data-preview="preview_company"
                                            placeholder="{{__('messages.common.company_name')}}"
                                            value="{{old('company_name')}}" required>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="" class="form-label">{{__('messages.common.address')}} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="address" class="form-control cin preview_address"
                                            data-preview="preview_address"
                                            placeholder="{{__('messages.common.address')}}" value="{{old('address')}}"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="" class="form-label">{{__('messages.common.website')}}</label>
                                        <input type="url" name="website" value="{{old('website')}}"
                                            class="form-control cin preview_website icon_in"
                                            data-preview="preview_website"
                                            placeholder="{{__('messages.common.website')}}" data-icon="website">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="fields" role="tabpanel" aria-labelledby="fields-tab">
                            <p>Fields content goes here...</p>
                        </div>

                        <div class="tab-pane fade" id="card" role="tabpanel" aria-labelledby="card-tab">
                            <h4>Card Name Here</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>



    </div>
</div>
</div>
{{-- profile image upload modal --}}
<div id="uploadimageModal" class="modal" role="dialog" data-keyboard="false" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered img-crop-modal">
        <div class="modal-content">
            <div class="modal-body img-crop-modal-body">
                <div id="image_demo" style="margin-top:30px"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success crop_image">

                    <span class="btn-txt">{{ __('Crop & Upload Image') }}</span>
                </button>
                <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Close')}}</button>
            </div>
        </div>
    </div>
</div>
{{-- cover image upload modal --}}
<div id="uploadcoverModal" class="modal" role="dialog" data-keyboard="false" data-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered img-crop-modal">
        <div class="modal-content">
            <div class="modal-body img-crop-modal-body">
                <div id="cover_demo" style="margin-top:30px"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success crop_cover">

                    <span class="btn-txt">{{ __('Crop & Upload Cover Image') }}</span>
                </button>
                <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Close')}}</button>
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