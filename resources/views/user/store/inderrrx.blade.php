@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('my Store', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dropify.min.css') }}">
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
    </style>
@endpush

@section('breadcrumb')

@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('assets/js/dropify.min.js') }}"></script>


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
        document.addEventListener("DOMContentLoaded", function() {
            const elements = document.getElementsByClassName('tech-stackk');
            if (elements.length > 0) {
                new Choices(elements[0], {
                    removeItemButton: true,
                    searchEnabled: true,
                    shouldSort: false
                });
            }
        });
    </script>



@endpush
