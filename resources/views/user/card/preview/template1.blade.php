@extends('user.card.preview.app')

@section('title')
    {{$card->first_name ?? ''}}&nbsp;{{$card->last_name ?? ''}}
@endsection

@section('meta')
@endsection

@push('style')
<link rel="stylesheet" href="{{asset('assets/css/theme1.css')}}">

@endpush
@php
    $setting = getSetting();
@endphp
@section('content')

<div class="template">
    <div class="banner mb-4 position-relative"
        style="background-image: url('{{asset($card->cover_image ?? 'assets/images/temmplate-bg2.jpg')}}');">
        <div class="user_pic">
            <img src="{{asset(getProfile($card->profile_image))}}" width="120"
                class="rounded-pill img-fluid" alt="">
        </div>
    </div>

    <div class="p-4">
        <div class="profile_info mt-5 text-center">
            <h2 id="preview_name">{{$card->first_name}}&nbsp;{{$card->last_name}}</h2>
            <h4><span id="preview_designation">{{$card->job_title}}</span> at <span id="preview_company">{{$card->company}}</span></h4>
            <h4 id="preview_address">{{$card->location}}</h4>
        </div>

        <div class="social_list mt-5 mb-5">
            <div class="row  row-cols-4 row-cols-sm-5 row-cols-md-5 row-cols-lg-5">
                <div class="col mb-4">
                    <div class="content text-center">
                        <a href="javascript:void(0)" id="copyLink">
                            <div class="icon">
                                <i class="fa fa-link"></i>
                            </div>
                        </a>
                    </div>
                </div>
                @if(isset($icons->website))
                    <div class="col mb-4 icon-wrapper" data-icon="website">
                        <div class="content text-center">
                            <a href="{{$icons->website}}" target="_blank">
                                <div class="icon">
                                    <i class="fa fa-globe"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

                @if(isset($icons->facebook))
                    <div class="col mb-4 icon-wrapper" data-icon="facebook">
                        <div class="content text-center">
                            <a href="{{$icons->facebook}}" target="_blank">
                                <div class="icon facebook">
                                    <i class="fab fa-facebook"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

                @if(isset($icons->twitter))
                    <div class="col mb-4 icon-wrapper" data-icon="twitter">
                        <div class="content text-center">
                            <a href="{{$icons->twitter}}" target="_blank">
                                <div class="icon twitter">
                                    <i class="fab fa-x-twitter"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

                @if(isset($icons->twitter))
                    <div class="col mb-4 icon-wrapper" data-icon="linkedin">
                        <div class="content text-center">
                            <a href="{{$icons->linkedin}}" target="_blank">
                                <div class="icon linkedin">
                                    <i class="fab fa-linkedin"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

                @if(isset($icons->whatsapp))
                    <div class="col mb-4 icon-wrapper" data-icon="whatsapp">
                        <div class="content text-center">
                            <a href="https://wa.me/{{$icons->whatsapp}}" target="_blank">
                                <div class="icon whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

                @if(isset($icons->pinterest))
                    <div class="col mb-4 icon-wrapper" data-icon="pinterest">
                        <div class="content text-center">
                            <a href="{{$icons->pinterest}}" target="_blank">
                                <div class="icon pinterest">
                                    <i class="fab fa-pinterest"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

                @if(isset($icons->instagram))
                    <div class="col mb-4 icon-wrapper" data-icon="instagram">
                        <div class="content text-center">
                            <a href="{{$icons->instagram}}" target="_blank">
                                <div class="icon instagram">
                                    <i class="fab fa-instagram"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

                @if(isset($icons->spotify))
                    <div class="col mb-4 icon-wrapper" data-icon="spotify">
                        <div class="content text-center">
                            <a href="{{$icons->spotify}}" target="_blank">
                                <div class="icon spotify">
                                    <i class="fab fa-spotify"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

                @if(isset($icons->twitch))
                    <div class="col mb-4 icon-wrapper" data-icon="twitch">
                        <div class="content text-center">
                            <a href="{{$icons->twitch}}" target="_blank">
                                <div class="icon twitch">
                                    <i class="fab fa-twitch"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

                @if(isset($icons->xing))
                    <div class="col mb-4 icon-wrapper" data-icon="xing">
                        <div class="content text-center">
                            <a href="{{$icons->xing}}" target="_blank">
                                <div class="icon xing">
                                    <i class="fab fa-xing"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

                @if(isset($icons->telegram))
                    <div class="col mb-4 icon-wrapper" data-icon="telegram">
                        <div class="content text-center">
                            <a href="{{$icons->telegram}}" target="_blank">
                                <div class="icon telegram">
                                    <i class="fab fa-telegram"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <div class="save_contact mt-4 mb-4 text-center">
                <a href="javascript:void(0)" class="btn btn-dark text-white  rounded-pill w-100" onclick="saveContacts()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="icon-tabler icons-tabler-outline icon-tabler-download">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                        <path d="M7 11l5 5l5 -5" />
                        <path d="M12 4l0 12" />
                    </svg>
                    {{__('messages.common.add_contact')}}
                </a>
            </div>
            <div class="">
                <div class="icon-wrap position-relative shadow-sm">
                    <a href="javascript:void(0)" class="stretched-link">
                        <div class="d-flex flex-row align-items-center">
                            <div class="fa_icon me-3">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div class="">
                                <div class="title">{{__('messages.common.company')}}</div>
                                <div class="description" id="preview_company">{{$card->company}}</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="icon-wrap position-relative shadow-sm">
                    <a href="javascript:void(0)" class="stretched-link">
                        <div class="d-flex flex-row align-items-center">
                            <div class="fa_icon me-3">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="">
                                <div class="title">{{__('main.email')}} ({{__('messages.common.business')}})</div>
                                <div class="description" id="preview_email">{{$card->email}}</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="icon-wrap position-relative shadow-sm">
                    <a href="javascript:void(0)" class="stretched-link">
                        <div class="d-flex flex-row align-items-center">
                            <div class="fa_icon me-3">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="">
                                <div class="title">{{__('main.phone')}} ({{__('messages.common.business')}})</div>
                                <div class="description" id="preview_phone">{{$card->phone}}</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="icon-wrap position-relative shadow-sm">
                    <a href="javascript:void(0)" class="stretched-link">
                        <div class="d-flex flex-row align-items-center">
                            <div class="fa_icon me-3">
                                <i class="fas fa-map"></i>
                            </div>
                            <div class="">
                                <div class="title">{{__('messages.common.address')}}</div>
                                <div class="description" id="preview_address">{{$card->location}}</div>
                            </div>
                        </div>
                    </a>
                </div>
                @if(isset($icons->website))
                <div class="icon-wrap position-relative shadow-sm">
                    <a href="javascript:void(0)" class="stretched-link">
                        <div class="d-flex flex-row align-items-center">
                            <div class="fa_icon me-3">
                                <i class="fas fa-globe"></i>
                            </div>
                            <div class="">
                                <div class="title">{{__('messages.common.website')}}</div>
                                <div class="description" id="preview_website">{{$icons->website}}</div>
                            </div>
                        </div>
                    </a>
                </div>
                @endif
                @if(isset($card->paypal))
                <div class="icon-wrap position-relative shadow-sm">
                    <a href="javascript:void(0)" class="stretched-link">
                        <div class="d-flex flex-row align-items-center">
                            <div class="fa_icon me-3">
                                <i class="fa-brands fa-paypal"></i>
                            </div>
                            <div class="">
                                <div class="title">{{__('messages.card.paypal')}}</div>
                                <div class="description" id="preview_paypal">{{$card->paypal}}</div>
                            </div>
                        </div>
                    </a>
                </div>
                @endif
                <div class="icon-wrap position-relative shadow-sm">
                    <a href="javascript:void(0)" class="stretched-link"
                        data-bs-toggle="modal" data-bs-target="#exchangeModal">
                        <div class="d-flex flex-row align-items-center">
                            <div class="fa_icon me-3">
                                <i class="fa fa-people-arrows"></i>
                            </div>
                            <div class="">
                                <div class="title">{{__('messages.card.exchange_contact')}}</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="share-profile text-center mb-5">
            <button class="btn btn-dark" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBottom"
            aria-controls="offcanvasBottom">
                <i class="fa fa-share"></i>
            </button>
        </div>

        <div class="copyright text-center">
            <p>{{$setting->site_name}}</p>
            <div class="language mb-3">
                <form method="post" action="{{route('change.card.language')}}">
                    @csrf
                    <select class="form-control form-select" name="locale" style="margin:auto;" onchange="this.form.submit()">
                        @foreach (getAllLanguageWithFullData() as $key => $language)
                            <option value="{{ $language->iso_code }}" {{checkCardLanguageSession() == $language->iso_code ? 'selected' : ''}}>
                                {{ strtoupper($language->iso_code) }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            <p class="m-0">
                <a href="{{route('login')}}">{{__('messages.card.login_create')}}</a>
            </p>
            <p> <a href="javascript:void(0)">{{__('messages.card.imprint_privacy_policy')}}</a></p>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="contact_modal modal fade" id="exchangeModal" tabindex="-1" aria-labelledby="exchangeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exchangeModalLabel">{{__('messages.card.exchange_contact')}}</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="connect-form" action="{{route('user.card.query.submit')}}" method="post">
                    @csrf
                    <input type="hidden" name="vcard_id" id="vcard_id" value="{{$card->id}}">
                    <div class="mb-3">
                        <label for="name" class="form-label">{{__('messages.card.full_name')}} <span class="text-danger">*</span></label>
                        <input class="form-control" id="name" name="name" type="text"
                            placeholder="{{__('messages.placeholder.enter_name')}}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">{{__('messages.card.email_address')}} <span
                                class="text-danger">*</span></label>
                        <input class="form-control" id="email" name="email" type="email"
                            placeholder="{{__('messages.placeholder.enter_email')}}" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">{{__('messages.card.phone_number')}} <span
                                class="text-danger">*</span></label>
                        <input class="form-control" id="phone" name="phone" type="tel" required
                            placeholder="{{__('messages.placeholder.enter_phone')}}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="{{old('phone')}}">
                    </div>
                    <div class="mb-3">
                        <label for="job_title" class="form-label">{{__('messages.card.job_title')}}</label>
                        <input class="form-control" id="job_title" name="job_title" type="text"
                            placeholder="{{__('messages.placeholder.enter_job_title')}}">
                    </div>
                    <div class="mb-3">
                        <label for="company_name" class="form-label">{{__('messages.card.company_name')}}</label>
                        <input class="form-control" id="company_name" name="company_name" type="text"
                            placeholder="{{__('messages.placeholder.enter_company')}}">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">{{__('messages.common.message')}} <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="message" name="message"
                            style="height:80px;" cols="30" rows="5"
                            placeholder="{{__('messages.placeholder.enter_question')}}" required=""></textarea>
                    </div>
                    <button class="btn btn-dark w-100  contactBtn" type="submit">
                        <span class="btn-txt">{{__('main.Submit')}}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- share  -->
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasBottom" aria-labelledby="offcanvasBottomLabel">
    <div class="offcanvas-header">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body small">
        <div class="text-center">
            {{-- <img src="assets/images/qrcode.svg" class="mb-3" width="150" alt="">  --}}
            <div id="qrcode" class="mb-3 qrcode" width="150"></div> <br>
            <a href="javascript:void(0)" class="btn btn-primary rounded-pill px-5 download-qr">
                <i class="fa fa-share-nodes"></i>
                {{__('messages.card.share_profile')}}
            </a>
        </div>
    </div>
</div>
@endsection

@push('script')
<script type="text/javascript" src="{{ asset('assets/js/jquery-qrcode.min.js') }}"></script>
<script>
    document.getElementById('copyLink').addEventListener('click', function() {
        var tempInput = document.createElement('input');
        tempInput.value = window.location.href;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand('copy');
        document.body.removeChild(tempInput);
        toastr.success('URL copied to clipboard');
    });

    const qr_text = window.location.href;

    qrparams = {
        render:'image',
        minVersion:3,
        mode: Number(0),
        fill: "#292b2e",
        background: "#ffffff",
        size: 150,
        left: 0,
        text: qr_text,
        top: 0,
        radius: 0.5,
        label:'QR Code',
        quiet: 3,
    };
    $(document).ready(function () {
        $(".qrcode").qrcode(qrparams);
    });

    document.addEventListener('DOMContentLoaded', function() {
        var downloadBtn = document.querySelector('.download-qr');
        downloadBtn.addEventListener('click', function() {
            var currentUrl = window.location.href;

            var qrImageSrc = document.getElementById('qrcode').querySelector('img').src;
            downloadQR(qrImageSrc, 'qr_code.png');
        });

        function downloadQR(url, filename) {
            var link = document.createElement('a');
            link.href = url;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    });
</script>
<script>
function saveContacts() {
    var name = '{{ ucwords($card->first_name . ' ' . $card->last_name) }}';
    var filename = '{{ strtolower($card->first_name . '-' . $card->last_name) }}';
    var email = '{{ $card->email }}';
    var phone = '{{ $card->phone }}';
    var jobTitle = '{{ $card->job_title }}';
    var company = '{{ $card->company }}';
    var location = '{{ $card->location }}';
    var website = '{{ $card->website }}';


    var profilePicture = '{{ asset($card->profile_image) }}';

    var vCardData = [
        'BEGIN:VCARD',
        'VERSION:3.0',
        'FN:' + name,
        'EMAIL:' + email,
        'TEL:' + phone,
        'TITLE:' + jobTitle,
        'ORG:' + company,
        'ADR;TYPE=WORK:' + location,
        'URL:' + website,
        'PHOTO;VALUE=URL:' + profilePicture,
        'END:VCARD'
    ];

    // Add social links to vCard
    // var socialLinks = [
    //     '{{ $card->social_link1 }}',
    //     '{{ $card->social_link2 }}',
    // ];
    // socialLinks.forEach(function(link, index) {
    //     if (link) {
    //         vCardData.splice(vCardData.length - 1, 0, 'X-SOCIALPROFILE;TYPE=social' + (index + 1) + ':' + link);
    //     }
    // });

    var blob = new Blob([vCardData.join('\n')], {
        type: 'text/vcard;charset=utf-8'
    });
    var link = document.createElement('a');
    link.href = window.URL.createObjectURL(blob);
    link.download = filename + '.vcf';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>
@endpush
