<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>@yield('title')</title>

    {{-- meta info --}}
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="Md. Shakib Hossain Rijon, Md. Rabin Mia, Sajjel Hossain">
    <meta property="fb:app_id" content="{{ '100087492087217' }}" />
    <meta name="robots" content="noindex, nofollow">
    <meta name="Developed By" content="Arobilo Limited" />
    <meta name="Developer" content="Md. Shakib Hossain Rijon, Sajjel Hossain" />
    <meta property="og:image:width" content="700" />
    <meta property="og:image:height" content="400" />
    <meta property="og:site_name" content="{{ $settings->site_name ?? 'Taponlink' }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}">
    @if (View::hasSection('meta'))
        @yield('meta')
    @else
        <meta property="og:title" content="{{ $settings->site_name ?? config('app.name') }} - @yield('title')" />
        <meta property="og:description" content="Welcome to Taponlink" />
        <meta property="og:image" content="" />
    @endif

    {{-- style  --}}
    @include('user.layouts.style')

    {{-- toastr style  --}}
    <link rel="stylesheet" href="{{ asset('massage/toastr/toastr.css') }}">
    <link rel="icon" type="image/png" href="{{ asset($setting->favicon) }}" />

    {{-- custom style  --}}
    <style>
        ul.dropdown-menu.p-2.show {
            left: -50px;
            top: 32px;
        }

        .flag {
            width: 25px;
            height: 25px;
            object-fit: contain;
        }
    </style>
    @stack('style')

</head>

<body class="hold-transition sidebar-mini ">
    <div class="wrapper">
        {{-- header section  --}}
        @include('user.layouts.header')

        {{-- Sidebar section --}}
        @include('user.layouts.sidebar')

        {{-- content section  --}}
        <div class="content-wrapper">

            @yield('content')
        </div>
        {{-- footer section  --}}
        @include('user.layouts.footer')
    </div>

    {{-- javascript  --}}
    @include('user.layouts.script')

    <script src="{{ asset('massage/toastr/toastr.js') }}"></script>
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
    </script>
    @if (session('clear_local_storage'))
        <script>
            localStorage.removeItem('fields'); // Clear specific item
            console.log("localStorage 'fields' cleared by server request.");
        </script>
    @endif


    {{-- Share modal --}}
    <script>
        $(document).ready(function() {
            function toggleBackButton() {
                if ($('.sms_share').hasClass('d-block') || $('.email_share').hasClass('d-block')) {
                    $('.back_btn').addClass('d-block').removeClass('d-none');
                } else {
                    $('.back_btn').addClass('d-none').removeClass('d-block');
                }
            }
            $('body').on('click', '.smsShare, .emailShare', function(e) {
                e.stopPropagation();
                const target = $(this).hasClass('smsShare') ? '.sms_share' : '.email_share';
                $(target).addClass('d-block').removeClass('d-none');
                $('.profile_share').addClass('d-none').removeClass('d-block');
                toggleBackButton();
            });

            $('body').on('click', '.sms_share, .email_share', function(e) {
                e.stopPropagation();
            });

            $('body').on('click', function() {
                $('.sms_share, .email_share').addClass('d-none').removeClass('d-block');
                $('.profile_share').addClass('d-block').removeClass('d-none');
                toggleBackButton();
            });
            $('.back_btn').addClass('d-none').removeClass('d-block');
        });
    </script>



    {{-- custom js area  --}}
    @stack('script')
    <script src="https://cdn.jsdelivr.net/npm/js-cookie@3.0.5/dist/js.cookie.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const pushMenuButton = document.querySelector("#pushmenu-button");
            const body = document.body;
    
            if (Cookies.get('sidebar-collapse') === 'true') {
                body.classList.add('sidebar-collapse');
            }
            pushMenuButton.addEventListener("click", function (event) {
                event.preventDefault();
                body.classList.toggle("sidebar-collapse"); 
                const isCollapsed = body.classList.contains('sidebar-collapse');
                Cookies.set('sidebar-collapse', isCollapsed, { expires: 7, path: '/' }); // Cookie expires in 7 days
            });
        });
    </script>



</body>

</html>
