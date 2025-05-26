@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection

@section('wallet', 'active')

@push('style')
<link rel="stylesheet" href="{{asset('assets/css/coloris.min.css')}}">
<style>
    @media (min-width: 992px) {
        .page-wrapper {
            margin-left: 0rem !important;
        }
    }
    .tabs_menu .nav-link:focus, .nav-tabs .nav-link:hover {
        border-color: transparent;
        color: #226faf !important;
    }
    .nav-tabs .nav-item .nav-link:after {
        border-bottom: 0px !important;
    }
    .card-header {
        padding-top: 10px !important;
    }
    .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
        background-color: #fff !important;
        border: 1px solid #dce1e7 !important;
        border-bottom: 0px !important;
    }
    .nav-tabs .nav-item .nav-link {
        font-size: 1rem;
    }
    .awp-preview {
        max-width: 360px;
        min-height: 530px;
        border-radius: 12px;
        position: relative;
        margin: 0 auto;
    }

    .awp-company-name {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .awp-profile-designation {
        font-size: 12px;
        font-weight: 700;
        font-family: "Roboto", sans-serif;
        letter-spacing: 0.5px;
    }

    .awp-profile-name {
        margin: 0;
        font-style: normal;
        font-weight: 300;
        font-size: 30px;
        line-height: 33px;
    }

    .label-email {
        font-size: 14px;
        font-weight: 400;
    }

    .awp-profile-email {
        font-size: 16px;
        font-weight: 700;
    }

    .awp-vcard-qrcode-apple,
    .awp-vcard-qrcode-google {
        margin-top: auto;
        position: absolute;
        bottom: 26px;
        right: 0;
        left: 0;
        text-align: center;
        border-radius: 10%;
    }
    .awp-vcard-qrcode img{
        border-radius: 5%;
    }
    .fs-12 {
        font-size: 12px;
    }
    .fs-14 {
        font-size: 14px;
    }
    .apple_wallet h6 {
        font-size: 12px;
    }
    .apple_wallet h5 {
        font-size: 12px;
        font-weight: 800;
    }
    .apple_wallet .fw_bold {
        font-weight: 600;
        font-size: 12px;
    }
    .fw-normal {
        font-weight: 100 !important;
    }
    .awp-vcard-qrcode-apple {
        background: #fff;
        width: 163px;
        height: 168px;
        border-radius: 5px;
        padding: 6px;
    }
    .google_wallet {
        min-height: 443px !important;
        border-radius: 20px !important;
        overflow: hidden;
    }
    .google_wallet .awp-vcard-qrcode-apple {
        width: 159px;
        height: 154px;
    }
</style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.digital_wallet') }}</li>
@endsection

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="row g-0">
                        <div class="col-md-7 mt-5">
                            <div class="card">
                                <div class="card-header" style="background: #F6F8FB !important; border: 0px;">
                                    <ul class="nav nav-tabs card-header-tabs d-flex flex-nowrap" data-toggle="tabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a href="#tahome-3" id="appleWallet" class="nav-link active text-secondary" data-toggle="tab"
                                                aria-selected="true" role="tab">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="icon icon-tabler icon-tabler-brand-apple" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M9 7c-3 0 -4 3 -4 5.5c0 3 2 7.5 4 7.5c1.088 -.046 1.679 -.5 3 -.5c1.312 0 1.5 .5 3
                                                        .5s4 -3 4 -5c-.028 -.01 -2.472 -.403 -2.5 -3c-.019 -2.17 2.416 -2.954 2.5 -3c-1.023 -1.492 -2.951
                                                        -1.963 -3.5 -2c-1.433 -.111 -2.83 1 -3.5 1c-.68 0 -1.9 -1 -3 -1z" />
                                                    <path d="M12 4a2 2 0 0 0 2 -2a2 2 0 0 0 -2 2" />
                                                </svg>
                                                {{__('main.apple_wallet')}}
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a href="#taprofile-3" id="googleWallet" class="nav-link text-secondary" data-toggle="tab"
                                                aria-selected="false" tabindex="-1" role="tab">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="icon icon-tabler icon-tabler-brand-google" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M20.945 11a9 9 0 1 1 -3.284 -5.997l-2.655 2.392a5.5 5.5 0 1 0 2.119 6.605h-4.125v-3h7.945z" />
                                                </svg>
                                                {{__('main.google_wallet')}}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-body pt-5" style="height:494px;">
                                    <div class="tab-content">
                                        <div class="tab-pane active show" id="tahome-3" role="tabpanel">
                                            <p>{{__('main.modify_apple_wallet')}}</p>
                                            <form action="{{route('user.wallet.update')}}" id="apple_wallet" method="post">
                                                @csrf
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">{{__('main.back_color')}}</label><br>
                                                        <input type="text" id="apple_bg_color" name="apple_bg_color" class="form-control" value="{{auth()->user()->apple_bg_color ?? "#16212f"}}">
                                                    </div>
                                                    <div class="form-group mb-3">
                                                        <label class="form-label">{{__('main.text_color')}}</label><br>
                                                        <input type="text" id="apple_text_color" name="apple_text_color" class="form-control" value="{{auth()->user()->apple_text_color ?? "#ffffff"}}">
                                                    </div>

                                                    <div class="col-xl-5 mt-2">
                                                        <button type="submit" class="btn btn-primary" id="apple_wallet_save">{{__('main.save')}}</button>
                                                    </div>
                                            </form>
                                            <p class="pt-4"><strong>{{__('main.add_a_g_wallet')}}</strong></p>
                                        </div>
                                        <div class="tab-pane" id="taprofile-3" role="tabpanel">
                                            <p>{{__('main.g_wallet_design')}}</p>
                                            <form action="{{route('user.wallet.update')}}" id="google_wallet" method="post">
                                                @csrf
                                                <div class="row d-flex flex-column">
                                                    <div class="col-xl-6 mb-3">
                                                        <label class="form-label">{{__('main.back_color')}}</label>
                                                        <input type="text" name="g_bg_color" class="form-control" id="g_bg_color" value="{{auth()->user()->g_bg_color ?? "#16212f"}}">
                                                    </div>
                                                    <div class="col-xl-5 mt-2">
                                                        <button type="submit" class="btn btn-primary" id="google_wallet_save">Save</button>
                                                    </div>
                                                </div>
                                            </form>
                                            <p class="pt-4"><strong>{{__('main.add_a_g_wallet')}}</strong></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">

                            <div class="card-header-tabs px-1 py-5">
                                <div class="p-4 awp-preview appleDesign apple_wallet"
                                    style="background-color: {{auth()->user()->apple_bg_color ?? "#15202E"}}; color: {{auth()->user()->apple_text_color ?? "#ffffff"}};">
                                    <div class="d-flex justify-content-between align-items-start awp-company-details">
                                        <div class="awp-company-logo">
                                            <img src="{{getPhoto(getSetting()->site_logo)}}" height="50px" alt="company">
                                        </div>
                                        <div class="awp-company-name text-end">
                                            <h5 class="text-uppercase m-0">{{__('main.company_name')}}</h5>
                                            <h6 class="m-0"><small>{{auth()->user()->wallet_name ?? getSetting()->site_name }}</small></h6>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-4 awp-profile-detail">
                                        <div>
                                            <div class="awp-profile-designation font-fs-12 text-uppercase">{{__('main.name')}}</div>
                                            <div class="d-flex mt-1">
                                                <span class="awp-profile-name">{{auth()->user()->first_name ." ".auth()->user()->last_name}}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4 row d-flex justify-content-between">
                                        <div class="col-md-7 mb-3">
                                            <div class="label-email font-fs-12 text-uppercase fw_bold">{{__('main.email')}}</div>
                                            <div class="text-break font-fs-12 fw-normal">
                                                {{auth()->user()->email}}
                                            </div>
                                        </div>
                                        <div class="col-md-5 mb-3">
                                            <div class="label-email font-fs-12 text-uppercase fw_bold">{{__('main.contact')}}</div>
                                            <div class="text-break font-fs-12 fw-normal">
                                                {{auth()->user()->phone}}
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="label-email font-fs-12 text-uppercase fw_bold">{{__('main.address')}}</div>
                                            <div class="text-break font-fs-12">
                                                {{auth()->user()->address}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="awp-vcard-qrcode-cont">
                                        <div class="m-auto awp-vcard-qrcode-apple text-center">
                                            <img width="140" height="140" class="rounded" style="object-fit: cover;" src="{{ asset('assets/images/qr_code.png') }}" alt="qrcode">
                                            <br>
                                            <span class="text-dark">Scan to Visit</span>
                                        </div>
                                    </div>
                                </div>


                                <div class="awp-preview googleDesign google_wallet"
                                    style="background-color: {{auth()->user()->g_bg_color ?? "#16212f"}}; color: rgb(255, 255, 255); display:none;">
                                    <div class="p-3">
                                        <div class="text-start">
                                            <img height="20" class="g-wallet-logo"
                                                src="{{getPhoto(getSetting()->site_logo)}}">
                                            <span class="awp-company-name text-center mt-2 ms-2 mb-3">
                                                {{auth()->user()->wallet_name ?? getSetting()->site_name }}
                                            </span>
                                        </div>
                                        <div class="mt-5">
                                            <div class="awp-profile-designation font-fs-12 text-uppercase">{{__('main.name')}}</div>
                                            <div class="d-flex mt-1">
                                                <span class="awp-profile-name">{{auth()->user()->first_name ." ".auth()->user()->last_name}}</span>
                                            </div>
                                        </div>
                                        @if(isset(auth()->user()->phone))

                                        <div class="mt-4">
                                            <div class="label-email font-fs-12">{{__('main.p_number')}}</div>
                                            <div class="awp-profile-email text-break font-fs-16">
                                                {{auth()->user()->phone}}
                                            </div>
                                        </div>
                                        @endif
                                        <div class="awp-vcard-qrcode-cont" style="margin-top: 40px;">
                                            <div class="m-auto awp-vcard-qrcode-apple text-center" style="position: inherit !important;">
                                                <img width="140" height="140" class="rounded" style="object-fit: cover;" src="{{ asset('assets/images/qr_code.png') }}" alt="qrcode">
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
    </div>
@endsection

@push('script')
<script src="{{asset('assets/js/coloris.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery-qrcode.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#googleWallet').on('click', function() {
            $('.appleDesign').hide();
            $('.googleDesign').show();
        })
        $('#appleWallet').on('click', function() {
            $('.appleDesign').show();
            $('.googleDesign').hide();
        })


        console.log("test")
        window.Coloris && (Coloris({
            el: "#apple_bg_color",
            selectInput: false,
            alpha: false,
            format: "hex",
            swatches: [
                "#0054a6",
                "#45aaf2",
                "#6574cd",
                "#a55eea",
                "#f66d9b",
                "#fa4654",
                "#fd9644",
                "#f1c40f",
                "#7bd235",
                "#5eba00",
                "#2bcbba",
                "#17a2b8",
            ],
        }))
        window.Coloris && (Coloris({
            el: "#apple_text_color",
            selectInput: false,
            alpha: false,
            format: "hex",
            swatches: [
                "#0054a6",
                "#45aaf2",
                "#6574cd",
                "#a55eea",
                "#f66d9b",
                "#fa4654",
                "#fd9644",
                "#f1c40f",
                "#7bd235",
                "#5eba00",
                "#2bcbba",
                "#17a2b8",
            ],
        }))
        window.Coloris && (Coloris({
            el: "#g_bg_color",
            selectInput: false,
            alpha: false,
            format: "hex",
            swatches: [
                "#0054a6",
                "#45aaf2",
                "#6574cd",
                "#a55eea",
                "#f66d9b",
                "#fa4654",
                "#fd9644",
                "#f1c40f",
                "#7bd235",
                "#5eba00",
                "#2bcbba",
                "#17a2b8",
            ],
        }))
    });

    $('#apple_bg_color').on('input',function () {
        let bg_value = $(this).val();
        $('.appleDesign').css({
            'backgroundColor':bg_value
        });
    })
    $('#apple_text_color').on('input',function () {
        let color_value = $(this).val();
        $('.appleDesign').css({
            'color':color_value,
        });
    })
    $('#g_bg_color').on('input',function () {
        let bg_value = $(this).val();
        $('.googleDesign').css({
            'backgroundColor':bg_value
        });
    })


    // qrparams = {
    //     render:'image',
    //     minVersion:3,
    //     mode: Number(0),
    //     fill: "#797e85",
    //     background: "#ffffff",
    //     size: 120,
    //     left: 0,
    //     text: qr_text,
    //     top: 0,
    //     radius:0.5,
    //     label: 'QR Code',
    //     quiet:3,
    // };
    // $(document).ready(function () {
    //     $(".awp-vcard-qrcode").qrcode(qrparams);
    // });

</script>
@endpush
