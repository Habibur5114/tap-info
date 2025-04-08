{{--
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Verify Your Email Address') }}</div>

                <div class="card-body">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('A fresh verification link has been sent to your email address.') }}
                        </div>
                    @endif

                    {{ __('Before proceeding, please check your email for a verification link.') }}
                    {{ __('If you did not receive the email') }},
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('click here to request another') }}</button>.
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}

<!DOCTYPE html>
<html lang="en">
@php
    $settings = \App\Models\Setting::first();
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Mail Code</title>
    <link rel="icon" type="image/png" href="{{ asset($setting->favicon) }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .verification-card {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            height: 100svh;
            background: #fafafa;
        }

        .verify {
            color: #212121;
            font-size: 25px;
            font-weight: 700;
        }

        .mail-text {
            font-size: 18px;
            font-weight: 600;
        }

        .verification-input {
            width: 70px;
            height: 70px;
            font-size: 24px;
            text-align: center;
            margin: 0px 6px;
            border-radius: 8px;
            border: 1px solid #c9c9c9;
            box-shadow: none !important;
            outline: none !important;
        }

        .verification-input:focus {
            border-color: #80bdff;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .verification-input:last-child {
            margin-right: 0;
        }

        .btn-primary {
            background: rgb(114, 57, 214) !important;
            border-color: rgb(114, 57, 214) !important;
            color: #fff;
            border-radius: 6px;
            font-size: 18px;
            font-weight: 400;
        }

        @media (max-width: 576px) {
            .verification-input {
                max-width: 80px;
                width: 100%;
                font-size: 20px;
                margin: 0px 2px;
            }

            .mail-text {
                font-size: 16px;
            }

            .verify {
                font-size: 22px;
            }

            .verification-card {
                padding: 1.5rem;
            }
        }

        @media screen and (max-width:450px) {
            .verification-input {
                height: auto;
            }
        }

        .alert-section {
            max-width: 435px;
            margin: auto;
        }
    </style>
</head>

<body>
    <div class="verification-card">
        <img src="{{ asset($setting->site_logo ?? '') }}" alt="Logo" class="logo mx-auto mb-4 d-block img-fluid"
            style="height: 80px;">

        <h3 class="text-center mb-3 verify">Verification</h3>
        <p class="text-center text-muted mb-2">Enter the 6-digit code we sent to</p>
        <p class="text-center mail-text mb-4">{{ Auth::user()->email }}</p>

        <form action="{{ route('verify.code') }}" method="POST" id="verificationForm">
            @csrf
            <div>
                @if ($errors->any())
                    <div class="text-center mb-3 alert-section">
                        <ul class="list-group m-0">
                            @foreach ($errors->all() as $error)
                                <li class="list-group-item list-group-item-danger bottom-0">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-center mb-3">
                <input type="text" maxlength="1" class="form-control verification-input" id="digit1"
                    name="digit1" required>
                <input type="text" maxlength="1" class="form-control verification-input" id="digit2"
                    name="digit2" required>
                <input type="text" maxlength="1" class="form-control verification-input" id="digit3"
                    name="digit3" required>
                <input type="text" maxlength="1" class="form-control verification-input" id="digit4"
                    name="digit4" required>
                <input type="text" maxlength="1" class="form-control verification-input" id="digit5"
                    name="digit5" required>
                <input type="text" maxlength="1" class="form-control verification-input" id="digit6"
                    name="digit6" required>
            </div>

            <div class="text-center pt-3 mb-3" id="loading_btn">
                <button type="submit" class="btn btn-lg btn-primary px-5">Verify Email</button>
            </div>
        </form>
        <form action="{{ route('resend.mailverify-code') }}" method="POST" id="resendCodeForm">
            @csrf
            <p class="text-center">Didn't receive the code? <button type="submit"
                    class="border-0 text-decoration-underline bg-transparent text-primary">Resend</button></p>
        </form>
        <div class="d-flex">
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('click here') }}</a>, {{ __('If you want to leave this mail?') }}
        </div>
        <form class="logout" id="logout-form" action="{{ route('logout') }}" method="POST">
            @csrf
        </form>
    </div>


    <script>
        $(document).ready(function() {
            @if (session('success'))
                toastr.success("{{ session('success') }}");
            @endif
            @if (session('error'))
                toastr.error("{{ session('error') }}", 'Error', {
                    "positionClass": "toast-top-right"
                });
            @endif

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    toastr.error("{{ $error }}", 'Error', {
                        "positionClass": "toast-top-right"
                    });
                @endforeach
            @endif
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const inputs = document.querySelectorAll(".verification-input");

            inputs.forEach((input, index) => {
                input.addEventListener("input", function() {
                    if (input.value.length === 1 && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });

                input.addEventListener("keydown", function(e) {
                    if (e.key === "Backspace" && input.value === '' && index > 0) {
                        inputs[index - 1].focus();
                    }
                });

                // Handle paste event on the first input field
                if (index === 0) {
                    input.addEventListener("paste", function(e) {
                        const pasteData = (e.clipboardData || window.clipboardData).getData('text');

                        if (pasteData.length === 6 && /^\d+$/.test(pasteData)) {
                            for (let i = 0; i < pasteData.length; i++) {
                                inputs[i].value = pasteData[i];
                            }
                        }
                        e.preventDefault();
                    });
                }
            });
        });

        $(document).on('submit', 'form', function() {
            var submitBtn = $(this).find('#loading_btn');
            submitBtn.prop('disabled', true);
            submitBtn.html(`
                <button class="btn btn-lg btn-primary px-5" type="button" disabled>
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span class="">Loading...</span>
                </button>
            `);
        });
    </script>
</body>

</html>
