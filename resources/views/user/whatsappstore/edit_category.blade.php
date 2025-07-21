@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('orders', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dropify.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">


    <style>
        .initials-circle {
            width: 35px;
            /* Size of the circle */
            height: 35px;
            background-color: #eff6ff;
            /* Background color */
            color: #2563eb;
            /* Text color */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 15px;
            /* Font size for initials */
            border-radius: 50%;
            /* Makes the shape circular */
            font-weight: 500;
            text-transform: uppercase;
        }

        .dropdown_link {
            z-index: 1;
        }

        .button-link {
            z-index: 200;
        }

        .iti.iti--allow-dropdown.iti--show-flags.iti--inline-dropdown {
            width: 100%;
        }

        .iti__search-input {
            padding: 5px;
            outline: none;
            box-shadow: none;
        }

        .dropify-wrapper {
            background: #fff;
            border: 1px dashed #ddd;
            border-radius: 10px;
        }

        .choices__inner {
            display: inline-block;
            vertical-align: top;
            width: 100%;
            background-color: transparent;
            /* Set background to transparent */
            /* padding: 7.5px 7.5px 3.75px; */
            border: 1px solid #ddd;
            border-radius: 2.5px;
            font-size: 14px;
            min-height: 44px;
            overflow: hidden;
            padding: 0px;
        }



        .choices__list--multiple .choices__item[data-deletable] {
            padding-right: 5px;
            margin-top: 7px;
        }

        .select2-container--bootstrap-5.select2-container--focus .select2-selection,
        .select2-container--bootstrap-5.select2-container--open .select2-selection {
            border-color: none;
            box-shadow: none;

        }

        .select2-container--bootstrap-5 .select2-search {
            width: 100%;
            margin-bottom: 18px;
        }

        .sidebar {
            background-color: #e6e9f0;
            min-height: 100vh;
            padding-top: 20px;
        }

        .sidebar .nav-link {
            color: #333;
            font-weight: 500;
            padding: 12px 15px;
        }

        .sidebar .nav-link.active {
            background-color: #d9e1f2;
            border-left: 5px solid #4c51bf;
            color: #1a202c;
        }

        .form-label.required::after {
            content: '*';
            color: red;
            margin-left: 5px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
        }

        .form-section {
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.05);
        }

        .form-check-label {
            margin-left: 5px;
        }

        .image-upload-box {
            width: 120px;
            height: 120px;
            background-color: #f4f4f4;
            border: 2px dashed #ccc;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .image-upload-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('Store') }}</li>
@endsection

@section('content')

    <div class="content">
        @include('user.whatsappstore.parts.edit_category')
    </div>


@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('assets/js/dropify.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-w76A08st5Ian+e2eQmLkXkHxFZpLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/kevoI" crossorigin="anonymous">
    </script>



    <script>
        $(document).ready(function() {
            $('.delete-btn').on('click', function() {
                var contactId = $(this).data('id');
                var deleteUrl = '/user/contact/' + contactId + '/delete';
                $('#confirmDelete').attr('href', deleteUrl);
                $('#deleteModal').modal('show');
            });
        });
    </script>
    {{--  <script>
        window.onload = function() {
            // Check if the "Review" button exists for any order with status '20'
            @foreach ($orders as $row)
                @if ($row->status == '20')
                    // Trigger the button click automatically if the status is '20'
                    $('#reviewBtn-{{ $row->id }}').click();
                @endif
            @endforeach
        }
    </script>  --}}




    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const elements = document.getElementsByClassName('tech-stack');
            if (elements.length > 0) {
                new Choices(elements[0], {
                    removeItemButton: true,
                    searchEnabled: true,
                    shouldSort: false
                });
            }
        });
    </script>




    <script>
        $(".select2").select2({
            theme: "bootstrap-5",

        });
    </script>
    <script>
        $(".select3").select2({
            theme: "bootstrap-5",

        });
    </script>
@endpush
