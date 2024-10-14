<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Md. Rabin Mia">
    <title>@yield('title')</title>
    <meta name="robots" content="index,follow">
    <meta name="Developed By" content="Arobil Limited">
    <meta name="Developer" content="Arobil Limited">
    <meta property="og:site_name" content="{{ $settings->site_name ?? 'hihello' }}">
    <meta property="og:url" content="">
    <meta property="og:type" content="WEBSITE">
    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:url" content="">
    <meta property="og:type" content="article">   
    <meta property="og:title" content="{{ $settings->site_name ?? config('app.name') }} - @yield('title')" />
    <meta property="og:description" content="Welcome to venmeo" />
    <meta property="og:image" content="" /> 
    <!-- favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/front/images/fav.png') }}">
    <!-- css -->
    @include('frontend.layouts2.style')
    <style>
        .code-inputs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 0px;
        }
        .code-inputs input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 24px;
            border: 2px solid #ccc;
            border-radius: 5px;
        }
        .code-inputs input:focus {
            border-color: #007bff;
            outline: none;
        }
    </style>
 </head>

<body>
<section>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow-sm" style="width: 400px;">
            <h4 class="card-title text-center mb-4">Enter Verification Code</h4>
            <p class="text-center mb-4">A verification code has been sent to your email address. Please enter it below to validate your account.</p>
            <form action="/auth/validate-code" method="POST">
                <div class="mb-1">
                    <label for="verificationCode" class="form-label">Verification Code</label>                    
                </div>
                <div class="mb-1">
                    <div class="code-inputs">
                        <input type="text" maxlength="1" id="input1" oninput="moveToNext(this, 'input2')" />
                        <input type="text" maxlength="1" id="input2" oninput="moveToNext(this, 'input3')" onkeydown="moveBack(event, 'input1')" />
                        <input type="text" maxlength="1" id="input3" oninput="moveToNext(this, 'input4')" onkeydown="moveBack(event, 'input2')" />
                        <input type="text" maxlength="1" id="input4" oninput="moveToNext(this, 'input5')" onkeydown="moveBack(event, 'input3')" />
                        <input type="text" maxlength="1" id="input5" oninput="moveToNext(this, 'input6')" onkeydown="moveBack(event, 'input4')" />
                        <input type="text" maxlength="1" id="input6" onkeydown="moveBack(event, 'input5')" />
                    </div>
                    
                </div>
                <button type="submit" class="btn btn-primary w-100">Validate Code</button>
            </form>
            <div class="text-center mt-3">
                <a href="#" class="text-muted">Resend Code</a>
            </div>
        </div>
    </div>

</section>


<script>
    // Move to the next input box automatically when a digit is entered
    function moveToNext(current, nextFieldID) {
        if (current.value.length === 1) {
            document.getElementById(nextFieldID).focus();
        }
    }

    // Move back to the previous input box when the backspace key is pressed
    function moveBack(event, prevFieldID) {
        if (event.key === "Backspace" && event.target.value === '') {
            document.getElementById(prevFieldID).focus();
        }
    }
</script>

    {{-- js file --}}
    @include('frontend.layouts2.script')

    <script>
        // animation
        AOS.init({
            once: true
            , offset: 200
        });

        // mobile code
        $('#country_name').on('change', function() {
            var selectedCountry = $(this).find('option:selected');
            var countryCode = selectedCountry.data('code');
            $('#country_code').val(countryCode);
        });

    </script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            effect: 'cards'
            , autoplay: true
            , loop: true
            , mousewheel: true
            , slideShadows: true
            , perSlideOffset: 100
            , perSlideRotate: 30
        });

    </script>
    @stack('script')
</body>
</html>
