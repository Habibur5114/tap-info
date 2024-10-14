<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Mail Code</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px;
        }

        .verification-card {
            margin-top: 20px;
            padding: 2rem;
            border-radius: 8px;
            width: 100%;
            max-width: 700px;
        }

        .verify {
            font-weight: 700;
        }

        .mail-text {
            font-size: 18px;
            font-weight: 700;
        }

        .verification-input {
            width: 66px;
            height: 80px;
            font-size: 24px;
            text-align: center;
            margin-right: 8px;
            border-radius: 5px;
            border: 1px solid #ced4da;
        }

        .verification-input:focus {
            border-color: #80bdff;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .verification-input:last-child {
            margin-right: 0;
        }

        @media (max-width: 576px) {
            .verification-input {
                width: 40px;
                height: 50px;
                font-size: 20px;
                margin-right: 6px;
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
        .alert-section{
            max-width: 435px;
            margin: auto;
        }
    </style>
</head>

<body>
    <div class="verification-card">
        <img src="{{ asset($setting->site_logo ?? '') }}" alt="Logo" class="logo mx-auto mb-4 d-block" width="200">

        <h3 class="text-center mb-3 verify">Verification</h3>
        <p class="text-center text-muted mb-2">Enter the 6-digit code we sent to</p>
        <p class="text-center mail-text mb-4">{{Auth::user()->email}}</p>

        <form action="{{route('verify.code')}}" method="POST" id="verificationForm">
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
                <input type="text" maxlength="1" class="form-control verification-input" id="digit1" name="digit1" required>
                <input type="text" maxlength="1" class="form-control verification-input" id="digit2" name="digit2" required>
                <input type="text" maxlength="1" class="form-control verification-input" id="digit3" name="digit3" required>
                <input type="text" maxlength="1" class="form-control verification-input" id="digit4" name="digit4" required>
                <input type="text" maxlength="1" class="form-control verification-input" id="digit5" name="digit5" required>
                <input type="text" maxlength="1" class="form-control verification-input" id="digit6" name="digit6" required>
            </div>

            <div class="text-center pt-3 mb-3">
                <button type="submit" class="btn btn-lg btn-primary px-5">Verify Email</button>
            </div>
        </form>
        <form action="{{ route('resend.mailverify-code') }}" method="POST" id="resendCodeForm">
            @csrf
            <p class="text-center">Didn't receive the code? <button type="submit" class="border-0 text-decoration-underline bg-transparent text-primary">Resend</button></p>
        </form>
    </div>



    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script> --}}

<script>
    $(document).ready(function() {
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif
        @if (session('error'))
            toastr.error("{{ session('error') }}", 'Error', { "positionClass": "toast-top-right" });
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
        document.addEventListener("DOMContentLoaded", function () {
            const inputs = document.querySelectorAll(".verification-input");

            inputs.forEach((input, index) => {
                input.addEventListener("input", function () {
                    if (input.value.length === 1 && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });

                input.addEventListener("keydown", function (e) {
                    if (e.key === "Backspace" && input.value === '' && index > 0) {
                        inputs[index - 1].focus();
                    }
                });

                // Handle paste event on the first input field
                if (index === 0) {
                    input.addEventListener("paste", function (e) {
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
    </script>


</body>

</html>
