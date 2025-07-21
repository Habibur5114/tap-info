<div class="card">
    <div class="card-body p-0">
        <nav class="settings-menu">
            <div class="card-header">
                <h3 class="card-title">{{ __('main.general_settings') }}</h3>
            </div>
            <ul>
                <li>
                    <a href="{{ route('user.integrations') }}"
                        class="nav-link d-flex align-items-center @yield('integrations')">
                        <div class="icon mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-monitor-cog">
                                <path d="M12 17v4" />
                                <path d="m15.2 4.9-.9-.4" />
                                <path d="m15.2 7.1-.9.4" />
                                <path d="m16.9 3.2-.4-.9" />
                                <path d="m16.9 8.8-.4.9" />
                                <path d="m19.5 2.3-.4.9" />
                                <path d="m19.5 9.7-.4-.9" />
                                <path d="m21.7 4.5-.9.4" />
                                <path d="m21.7 7.5-.9-.4" />
                                <path d="M22 13v2a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7" />
                                <path d="M8 21h8" />
                                <circle cx="18" cy="6" r="3" />
                            </svg>
                        </div>
                        <span>{{ __('main.integrations') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.exportContacts') }}"
                        class="nav-link d-flex align-items-center @yield('exportContacts')">
                        <div class="icon mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-contact">
                                <path d="M16 2v2" />
                                <path d="M7 22v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" />
                                <path d="M8 2v2" />
                                <circle cx="12" cy="11" r="3" />
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                            </svg>

                        </div>
                        <span>{{ __('main.export_contacts') }}</span>
                    </a>
                </li>
            </ul>

            <div class="card-header">
                <h3 class="card-title">{{ __('main.personal_settings') }}</h3>
            </div>
            <ul>
                <li>
                    <a href="{{ route('user.setting') }}" class="nav-link d-flex align-items-center @yield('settings')">
                        <div class="icon mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-user">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </div>
                        <span>{{ __('main.account') }}</span>
                    </a>
                </li>
                {{-- <li>
                    <a href="#" class="nav-link d-flex align-items-center" data-toggle="modal"
                        data-target="#profileShareModal">
                        <div class="icon mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-share-2">
                                <circle cx="18" cy="5" r="3" />
                                <circle cx="6" cy="12" r="3" />
                                <circle cx="18" cy="19" r="3" />
                                <line x1="8.59" x2="15.42" y1="13.51" y2="17.49" />
                                <line x1="15.41" x2="8.59" y1="6.51" y2="10.49" />
                            </svg>
                        </div>
                        <span>{{ __('main.sharing') }}</span>
                    </a>
                </li> --}}
                <li>
                    <a href="{{ route('user.subscription') }}"
                        class="nav-link d-flex align-items-center @yield('subscription')">
                        <div class="icon mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-package">
                                <path
                                    d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                                <path d="M12 22V12" />
                                <path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7" />
                                <path d="m7.5 4.27 9 5.15" />
                            </svg>
                        </div>
                        <span>{{ __('main.subscription') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.transaction.index') }}"
                        class="nav-link d-flex align-items-center @yield('transactions')">
                        <div class="icon mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-circle-dollar-sign">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                <path d="M12 18V6" />
                            </svg>
                        </div>
                        <span>{{ __('main.transactions') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.brand') }}" class="nav-link d-flex align-items-center @yield('brand')">
                        <div class="icon mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-xbox-b">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 21a9 9 0 0 0 9 -9a9 9 0 0 0 -9 -9a9 9 0 0 0 -9 9a9 9 0 0 0 9 9z" />
                                <path d="M13 12a2 2 0 1 1 0 4h-3v-4" />
                                <path d="M13 12h-3" />
                                <path d="M13 12a2 2 0 1 0 0 -4h-3v4" />
                            </svg>
                        </div>
                        <span>{{ __('main.branding') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.product') }}" class="nav-link d-flex align-items-center @yield('product')">
                        <div class="icon mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-brand-producthunt">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M10 16v-8h2.5a2.5 2.5 0 1 1 0 5h-2.5" />
                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                            </svg>
                        </div>
                        <span>{{ __('main.product') }}</span>
                    </a>
                </li>
                <li>
                    <a href="#" onclick="showComingSoon(event)"
                        class="nav-link d-flex align-items-center @yield('affiliations')">
                        <div class="icon mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M11 12h2a2 2 0 1 0 0-4h-2" />
                                <path d="M12 11v2a2 2 0 1 1-4 0v-2" />
                                <path d="M3 12h18" />
                            </svg>
                        </div>
                        <span>{{ __('main.affiliations') }}</span>
                    </a>
                </li>

                <li>
                    @php
                    $lang_code = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
                    $languages = getAllLanguageWithFullData();
                    // Find the selected language from the collection
                    $selectedLanguage = $languages->firstWhere('iso_code', $lang_code);
                    @endphp
                    <div class="btn-group">
                        <button type="button" class="bg-transparent border-0 " style="margin-left: 15px"
                            data-toggle="dropdown" aria-expanded="false">
                            <img class="flag" style="width:15px; margin-right:5px;"
                                src="{{ asset($selectedLanguage->icon) }}"
                                alt="{{ $lang_code == 'en' ? 'English' : ($lang_code == 'de' ? 'German' : 'German') }}">
                            {{ getLanguageByKey(checkFrontLanguageSession()) }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" style="margin-left: 205px" height="20"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            @foreach (getAllLanguageWithFullData() as $key => $language)
                            <button type="button" class="languageSelection dropdown-item"
                                data-prefix-value="{{ $language->iso_code }}">
                                <img class="flag" src="{{ asset($language->icon) }}" alt="">
                                <span style="cursor: pointer;">{{ $language->name }}</span>
                            </button>
                            @endforeach
                        </div>
                    </div>
                </li>

            </ul>
        </nav>

    </div>
</div>

<!-- Profile share modal -->
<div class="modal fade" id="profileShareModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
    aria-labelledby="profileShareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px !important;">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between pb-0">
                <div class="">
                    <button type="button" class="back_btn border-0">
                        <img src="{{ asset('assets/images/icons/back.svg') }}" alt="Back">
                    </button>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Close">
                </button>
            </div>
            <div class="modal-body px-4 pb-4">

                <div class="profile_share text-center">
                    <h4>{{ auth()->user()->name . ' ' . auth()->user()->last_name }}</h4>
                    <p>{{ auth()->user()->address }}</p>
                    <div class="qr_code mb-4">
                        @php
                        $card = \App\Models\Card::with('vcardSocials')
                        ->where('user_id', auth()->user()->id)
                        ->first();
                        @endphp
                        <img id="qr"
                            src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ config('app.url') }}/{{ $card->url_alias ?? null }}"
                            height="150px" width="150px">
                    </div>
                    <div class="">
                        <ul>
                            <li>
                                <a href="javascript:void(0)" class="smsShareCustom  d-flex  align-items-center">
                                    <div class="mr-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-message-circle">
                                            <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z" />
                                        </svg>
                                    </div>
                                    <span>Share via SMS</span>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)" class="d-flex align-items-center emailShareCustom">
                                    <div class="mr-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail">
                                            <rect width="20" height="16" x="2" y="4" rx="2" />
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                        </svg>
                                    </div>
                                    <span>Share via Email</span>
                                </a>
                            </li>
                            <li>
                                <div id="qrCodeContainer"></div>
                                <a id="downloadQrCode" href="#" download="qr-code.png"
                                    class="d-flex align-items-center mt-3">
                                    <div class="mr-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-download">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <polyline points="7 10 12 15 17 10" />
                                            <line x1="12" x2="12" y1="15" y2="3" />
                                        </svg>
                                    </div>
                                    <span>Download QR Code</span>
                                </a>
                            </li>

                            <li>
                                <a href="javascript:void(0)" class="d-flex align-items-center copyLink">
                                    <div class="mr-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-scan-qr-code">
                                            <path d="M17 12v4a1 1 0 0 1-1 1h-4" />
                                            <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                                            <path d="M17 8V7" />
                                            <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                                            <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                                            <path d="M7 17h.01" />
                                            <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                                            <rect x="7" y="7" width="5" height="5" rx="1" />
                                        </svg>
                                    </div>
                                    <span>Share Link</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>

                {{-- share via SMS --}}
                <div class="sms_share" style="display: none">
                    <div class="text-center">
                        <div class="icon mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"
                                fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-message-circle">
                                <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z" />
                            </svg>
                        </div>
                        <h3>Share via SMS</h3>
                        <p>
                            Taponlink will send a text message with your contact info and profile to:
                        </p>
                    </div>
                    <form action="#" method="post">
                        <div class="form-group">
                            <input type="text" name="name" id="name" required class="form-control" placeholder="Name">
                        </div>
                        <div class="form-group">
                            <input type="text" name="number" id="number" required class="form-control"
                                placeholder="Phone Number">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Share your Contact</button>
                    </form>

                </div>


                {{-- email share --}}
                <div class="email_share" style="display: none">
                    <div class="text-center">
                        <div class="icon mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"
                                fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-mail">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </div>
                        <h3>Share via Email</h3>
                        <p>
                            Taponlink will send a email with your contact info and profile to:
                        </p>
                    </div>
                    <form action="#" method="post">
                        <div class="form-group">
                            <input type="text" name="name" id="name" required class="form-control" placeholder="Name">
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" id="email" required class="form-control"
                                placeholder="Phone email">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Share your Contact</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>

<script>
    document.querySelector('.copyLink').addEventListener('click', function() {
        const link = "{{ config('app.url') }}/{{ @$card->url_alias }}"; // Replace with dynamic data
        navigator.clipboard.writeText(link).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Link Copied!',
                text: 'The link has been successfully copied to your clipboard.',
                showConfirmButton: false,
                timer: 1500
            });
        }).catch(err => {
            Swal.fire({
                icon: 'error',
                title: 'Failed!',
                text: 'Could not copy the link. Please try again.',
                confirmButtonText: 'Ok'
            });
            console.error('Failed to copy link: ', err);
        });
    });


    var qrcode = new QRCode(document.getElementById("qrCodeContainer"), {
        text: "{{ config('app.url') }}/{{ @$card->url_alias }}", // URL or data for the QR code
        width: 128,
        height: 128,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });

    document.querySelector('#downloadQrCode').addEventListener('click', function() {
        var qrCodeImage = document.querySelector('#qr'); // Target the QR code image element
        var link = document.createElement('a');
        link.href = qrCodeImage.src;
        link.download = 'qr-code.png';
        link.click();
    });
</script>
<script>
    function showComingSoon(event) {
        event.preventDefault();
        Swal.fire({
            icon: 'info',
            title: 'Coming Soon!',
            text: 'This feature will be available shortly.',
            confirmButtonText: 'Got it'
        });
    }
</script>
