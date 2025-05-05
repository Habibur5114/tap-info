<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>@yield('title')</title>

    {{-- meta info --}}
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="dhakasoftwares">
    <meta property="fb:app_id" content="{{ '100087492087217' }}" />
    <meta name="robots" content="index,follow">
    <meta name="Developed By" content="Dhaka Softwares" />
    <meta name="Developer" content="Md. Shakib Hossain Rijon,Sajid Rayhan" />
    <meta property="og:image:width" content="700" />
    <meta property="og:image:height" content="400" />
    <meta property="og:site_name" content="{{ $setting->site_name ?? 'Taponlink' }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}">
    @if (View::hasSection('meta'))
        @yield('meta')
    @else
        <meta property="og:title" content="{{ $setting->site_name ?? config('app.name') }} - @yield('title')" />
        <meta property="og:description" content="{{ $setting->seo_meta_description }}" />
        <meta property="og:image" content="{{ asset($setting->seo_image) }}" />
    @endif

    {{-- style  --}}
    <!-- favicon -->
    <link rel="icon" href="{{ asset($setting->favicon) }}">
    <!-- google fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- css -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    {{-- toastr style  --}}
    <link rel="stylesheet" href="{{ asset('massage/toastr/toastr.css') }}">

    {{-- custom style  --}}
    @stack('style')

</head>

<body style="background-color:#fafafa;">

    {{-- content section  --}}
    @yield('content')


    @if (!empty($card->google_analytics))
        {!! $card->google_analytics !!}
    @endif
    {{-- javascript  --}}
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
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
    {{-- custom js area  --}}
    @stack('script')
</body>

</html>
