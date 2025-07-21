<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="dhakasoftwares.com">
    <title>@yield('title')</title>

    <meta name="robots" content="noindex, nofollow">
    <meta name="Developed By" content="dhakasoftwares.com">
    <meta name="Developer" content="dhakasoftwares.com">

    <meta property="og:site_name" content="{{ $setting->site_name ?? '' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="WEBSITE">
    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:type" content="article">

    @if (View::hasSection('meta'))
    @yield('meta')
    @else
        <meta property="og:title" content="{{ $setting->site_name ?? config('app.name') }} - @yield('title')" />
        <meta property="og:description" content="{{ @$setting->seo_meta_desc }}" />
        <meta property="og:image" content="{{ asset($setting->seo_image) }}" />
    @endif
    <style>
        #cart-count {
            position: absolute;
            top: 10px;
            right: -10px;
            /* padding: 5px 10px; */
            border-radius: 50%;
            font-size: 12px;
        }
    </style>
    <!-- favicon -->
    <link rel="icon" type="image/png" href="{{ asset($setting->favicon) }}" />


    <!-- css -->
    @include('frontend.layouts2.style')
    @stack('style')
</head>

<body>

    @if (!Route::is('login') && !Route::is('register'))
    {{-- header --}}
    @include('frontend.layouts2.header')
    @endif

    {{-- content --}}
    @yield('content')

    @if (!Route::is('login') && !Route::is('register'))
    {{-- footer --}}
    @include('frontend.layouts2.footer')
    @endif
    {{-- js file --}}
    @include('frontend.layouts2.script')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- toastr style --}}
    <link rel="stylesheet" href="{{ asset('massage/toastr/toastr.css') }}">

    {{-- toastr javascript --}}
    <script src="{{ asset('massage/toastr/toastr.js') }}"></script>
    <script>
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif
        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif
    </script>

    <script>
        const input = document.querySelector("#phone");
        window.intlTelInput(input, {
            initialCountry: "us",
            separateDialCode: false,
            autoPlaceholder: false,
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
        });
    </script>

    <script>
        // animation
        AOS.init({
            once: true,
            offset: 200
        });

        // mobile code
        $('#country_name').on('change', function() {
            var selectedCountry = $(this).find('option:selected');
            var countryCode = selectedCountry.data('code');
            $('#country_code').val(countryCode);
        });

        $(document).on('click', '.languageSelection', function() {
            var languageName = $(this).data('prefix-value');
            $.ajax({
                type: 'POST',
                url: "{{ route('change.language') }}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    languageName: languageName
                },
                success: function success() {
                    location.reload();
                }
            });
        });
    </script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            effect: 'cards',
            autoplay: true,
            loop: true,
            mousewheel: true,
            slideShadows: true,
            perSlideOffset: 100,
            perSlideRotate: 30
        });
    </script>
    {!! Toastr::message() !!}
    <script>
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error('{{ $error }}', 'Error', {
                    closeButton: true,
                    progressBar: true,
                });
            @endforeach
        @endif


        $(document).on('submit', 'form', function() {
            var submitBtn = $(this).find('#loading_btn');
            submitBtn.prop('disabled', true);
            submitBtn.html(`
                <button class="w-100 btn btn-primary" type="button" disabled>
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span class="">Loading...</span>
                </button>
            `);
        });
    </script>
    @stack('script')
</body>

</html>
