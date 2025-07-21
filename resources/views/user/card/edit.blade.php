@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/css/cropper.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        @media screen and (min-width:992px) {
            body {
                overflow: hidden;
            }
        }

        .card_shape .form-check-input[type="radio"]:checked+.form-check-label {
            color: var(--selected-color, #7239d6);
            border-color: var(--selected-border-color, #7239d6);
        }

        .card_shape .form-check-label {
            color: var(--bg-primary);

        }

        .iti--allow-dropdown input,
        .iti--allow-dropdown input[type=tel],
        .iti--allow-dropdown input[type=text],
        .iti--separate-dial-code input,
        .iti--separate-dial-code input[type=tel],
        .iti--separate-dial-code input[type=text] {
            border-radius: 0px 5px 5px 0px;
        }

        .social_links ul li a i {
            background: var(--selected-color, #7239d6);
        }

        .card_preview .morder_card_logo img {
            width: 130px;
            border-radius: 100px;
            padding: 0;
            background: #f4f4f4;
        }

        @media screen and (max-width:991px) {
            .card_template {
                height: 100svh !important;
                max-width: 25rem;
                overflow-y: auto;
            }

            .offcanvas_mobile {
                position: fixed;
                top: 60px;
                left: -100%;
                opacity: 0;
                z-index: 5;
                background: #eaeaea;
                height: 100%;
                transition: left 0.3s ease-out, opacity 0.3s ease-out;
            }

            .closeButton {
                position: absolute;
                right: 1px;
                top: 18px;
                background: #fff;
                width: 26px;
                height: 30px;
                display: flex;
                justify-content: center;
                align-items: center;
                border-radius: 4px;
                z-index: 99;
                cursor: pointer;
            }

            .offcanvas_mobile.open {
                left: 0;
                opacity: 1;
            }
        }
    </style>
@endpush
@php
    $selectedCardShape = session('card.card_shape', '1');
    $profileImage = session('card.profile_image');
    $coverImage = session('card.cover_photo');
    $cardInfo = session('card_info');
    $selectedColor = session('selected_color');
    $fields = session('fields', []);
    // dd($selectedCardShape, $profileImage, $coverImage);
@endphp

@section('content')
    <div class="content p-0">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
                {{-- --------------------- Card Preview---------------------- --}}
                <div class="col-lg-5 col-xl-3">
                    <div class="bg-white px-3 py-3 d-block d-lg-none">
                        <button class="btn btn-light cardPreview text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-log-out">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" x2="9" y1="12" y2="12" />
                            </svg>
                            <span>Card Preview</span>
                        </button>
                    </div>
                    <div class="offcanvas_mobile">
                        <div class="closeButton d-inline-flex d-lg-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-arrow-left-to-line">
                                <path d="M3 19V5" />
                                <path d="m13 6-6 6 6 6" />
                                <path d="M7 12h14" />
                            </svg>
                        </div>
                        <div id="classic_card_preview"
                            class="card-preview {{ $selectedCardShape == '1' ? 'd-block' : '' }} {{ $selectedCardShape == null ? 'd-block' : 'd-none' }}">
                            @include('user.card.template.card_edit.classic_card_preview')
                        </div>
                        <div id="modern_card_preview" class="card-preview {{ $selectedCardShape == '2' ? 'd-block' : '' }}"
                            style="display: none;">
                            @include('user.card.template.card_edit.modern_card_preview')
                        </div>
                        <div id="sleek_card_preview" class="card-preview {{ $selectedCardShape == '3' ? 'd-block' : '' }}"
                            style="display: none;">
                            @include('user.card.template.card_edit.sleek_card_preview')
                        </div>
                    </div>
                </div>
                {{-- --------------------- Card Form---------------------- --}}
                <div class="col-lg-7 col-xl-9">
                    <div class="position-relative">
                        <div class="card_tabs bg-white shadow-sm pt-3">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link {{request()->activeTab==null ? 'active':''}}" id="nav-display-info-tab" data-toggle="tab"
                                        data-target="#nav-display-info" type="button" role="tab"
                                        aria-controls="nav-display-info" aria-selected="true">
                                        {{__('main.display_and_information')}}
                                    </button>
                                    <button class="nav-link {{request()->activeTab=='social' ? 'active':''}}" id="nav-social-tab" data-toggle="tab" data-target="#nav-social"
                                        type="button" role="tab" aria-controls="nav-social" aria-selected="false">
                                        {{__('main.social')}}
                                    </button>
                                    <button class="nav-link {{request()->activeTab=='advance' ? 'active':''}}" id="nav-advance-tab" data-toggle="tab"
                                        data-target="#nav-advance" type="button" role="tab" aria-controls="nav-advance"
                                        aria-selected="false">
                                        {{__('main.advance')}}
                                    </button>
                                </div>
                            </nav>
                        </div>
                        <div class="card_create_form bg-white shadow-sm"
                            style="padding-right: 0 !important; height:83vh !important">
                            <div class="card_tabs">
                                <div class="tab-content" id="nav-tabContent">
                                    {{-- Display and Information --}}

                                    <div class="tab-pane fade {{request()->activeTab==null ? ' show active':''}} p-4" id="nav-display-info" role="tabpanel"
                                        aria-labelledby="nav-display-info-tab">
                                        <form action="{{ route('user.card.update', $card->url_alias) }}" method="post"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="card_id" value="{{ $card->id }}" id="card_id">
                                            @include('user.card.template.card_edit.display_info')
                                            {{-- save button --}}
                                            <div
                                                class="card_fixed_btn bg-white p-2 justify-content-end d-flex z-3 position-relative">
                                                <button type="button" class="btn btn-light mr-4">{{__('main.cancel')}}</button>
                                                <button type="submit" class="btn btn-primary">{{__('main.save')}}</button>
                                            </div>
                                        </form>
                                    </div>

                                    {{-- Social --}}
                                    <div class="tab-pane fade {{request()->activeTab=='social' ? ' show active':''}}" id="nav-social" role="tabpanel"
                                        aria-labelledby="nav-social-tab">
                                        @include('user.card.template.card_edit.social_info')
                                        {{-- save button --}}
                                        <div
                                            class="card_fixed_btn bg-white p-2 justify-content-end d-flex z-3 position-relative">
                                            <button type="button" class="btn btn-light mr-4">Cancel</button>
                                            <a href="{{route('user.card.edit',['id'=>$card->url_alias,'activeTab'=>'social'])}}" class="btn btn-primary text-light">Save</a>

                                             {{--  <button type="button" class="btn btn-light mr-4">Cancel</button>
                                             <a href="{{ route('user.card.edit', ['id' => $card->url_alias, 'activeTab' => 'social']) }}"class="btn btn-primary text-light btn-no-hover" style="text-white">Save</a>
                                            --}}
                                        </div>

                                    </div>

                                    {{-- Advance --}}
                                    <div class="tab-pane fade {{request()->activeTab=='advance' ? ' show active':''}}" id="nav-advance" role="tabpanel"
                                        aria-labelledby="nav-advance-tab">
                                        @include('user.card.template.card_edit.advance')
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>



    {{-- Image upload modal --}}
    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel"
        data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">{{__('main.add_profile_picture')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-x">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="img-container mb-4 overflow-hidden">
                        <img id="image" class="rounded" src="https://avatars0.githubusercontent.com/u/3456749" style="max-height:500px">
                    </div>
                    <div class="text-center">
                        <button type="button" class="btn btn-light mr-3" data-dismiss="modal">{{__('main.cancel')}}</button>
                        <button type="button" class="btn btn-primary px-4" id="crop">{{__('main.add')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script src="{{ asset('assets/js/cropper.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        function copyToClipboard(text) {
            const tempInput = document.createElement('input');
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);

            // Optional: Toast notification or alert
            alert('Copied');
        }
    </script>
    <script>
        $('.datetime-picker').flatpickr({
            enableTime: false,
            dateFormat: "Y-m-d",
        });

        $('.social-input.phone').each(function() {
            if (!$(this).data('iti')) {
                // Initialize intl-tel-input on the phone input
                var iti = intlTelInput(this, {
                    initialCountry: "auto",
                    geoIpLookup: function(callback) {
                        $.get("https://ipinfo.io?token=004e35e9856277", function() {}, "jsonp")
                            .always(function(resp) {
                                var countryCode = (resp && resp.country) ? resp.country : "us";
                                callback(countryCode);
                            });
                    },
                    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
                });
                $(this).data('iti', iti);
                // Get the corresponding hidden input for the country code
                var countryCodeInput = $(this).closest('.form-group').find('.country-code');
                var initialCountryCode = iti.getSelectedCountryData().dialCode;
                countryCodeInput.val(`+${initialCountryCode}`);
                $(this).on("countrychange", function() {
                    var selectedCountryCode = iti.getSelectedCountryData().dialCode;
                    countryCodeInput.val(`+${selectedCountryCode}`);
                });

                $(this).on("input", function() {
                    var fullPhoneNumber = iti.getNumber();
                    console.log("Full Phone Number: " + fullPhoneNumber);

                    // Get the current country dial code
                    var dialCode = iti.getSelectedCountryData().dialCode;
                    console.log("Country Dial Code: " + dialCode);
                    var nationalNumber = fullPhoneNumber.replace("+" + dialCode, "").replace(/^0/, "");
                    console.log("National Phone Number (without dial code): " + nationalNumber);
                    $(this).val(nationalNumber);

                });
            }
        });
    </script>
    <script>
        // tooltip
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        })
        $(function() {
            $("#sortable").sortable({
                handle: ".sort_bar"
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // hide base color
            $('#collapseExample').on('show.bs.collapse', function() {
                $('.color_lists input[name="color"]').prop('checked', false);
            });

            $('.color_lists input[name="color"]').on('change', function() {
                $('#collapseExample').collapse('hide');
            });

            // color code showing in color input field
            $('.base_colors input[type="color"]').on('input', function() {
                $(this).closest('.input-group').find('input[type="text"]').val($(this).val());
            });

        });
    </script>
    {{-- card name store --}}
    <script>
        $(document).ready(function() {
            const nameField = $('#name');
            // Trigger AJAX request when input value changes
            nameField.on('input', function() {
                const nameValue = $(this).val();
                console.log(nameValue);


                // Perform AJAX request to store the name in the session
                $.ajax({
                    url: '{{ route('user.card.card.info-update') }}',
                    method: 'POST',
                    data: {
                        name: nameValue,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log('Name successfully stored in session:', response);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error storing name in session:', error);
                    }
                });
            });
        });
    </script>

    {{-- Card shape design Change  --}}
    <script>
        $(document).ready(function() {
            function updateCardPreview(selectedCard) {
                // Hide all card previews before showing the selected one
                $('#classic_card_preview').removeClass('d-block');
                $('#modern_card_preview').removeClass('d-block');
                $('#sleek_card_preview').removeClass('d-block');

                // Show the selected card preview based on the selected value
                if (selectedCard === '1') {
                    $('#classic_card_preview').addClass('d-block');
                } else if (selectedCard === '2') {
                    $('#modern_card_preview').addClass('d-block');
                } else if (selectedCard === '3') {
                    $('#sleek_card_preview').addClass('d-block');
                }

                // Make an AJAX request to update the card shape in the session
                $.ajax({
                    url: '{{ route('user.card.card.info-update') }}', // Route to update card shape in session
                    method: 'POST',
                    data: {
                        card_shape: selectedCard,
                        _token: $('meta[name="csrf-token"]').attr(
                            'content') // Include CSRF token for security
                    },
                    success: function(response) {
                        // Handle success if needed
                    },
                    error: function(xhr, status, error) {
                        // Handle error if needed
                    }
                });
            }

            // Trigger the update for the selected card when the page loads
            var selectedCardOnLoad = $('input[name="card_shape"]:checked').val();
            if (selectedCardOnLoad) {
                updateCardPreview(selectedCardOnLoad);
            }

            // Listen for changes in the card shape input
            $('input[name="card_shape"]').on('change', function() {
                var selectedCard = $(this).val(); // Get the selected card shape
                updateCardPreview(selectedCard); // Update the preview when the selection changes
            });

            // $('input[name="card_shape"]').on('change', function() {
            //     var selectedCard = $(this).val(); // Get the selected card shape
            //     // console.log(selectedCard);
            //     // Hide all card previews
            //     // $('.card-preview').addClass('d-none');

            //     // Show the selected card preview based on the selected value
            //     if (selectedCard === '1') {
            //         $('#classic_card_preview').addClass('d-block');
            //         $('#sleek_card_preview').removeClass('d-block');
            //         $('#modern_card_preview').removeClass('d-block');
            //     } else if (selectedCard === '2') {
            //         $('#modern_card_preview').addClass('d-block');
            //         $('#classic_card_preview').removeClass('d-block');
            //         $('#sleek_card_preview').removeClass('d-block');
            //     } else if (selectedCard === '3') {
            //         $('#sleek_card_preview').addClass('d-block');
            //         $('#modern_card_preview').removeClass('d-block');
            //         $('#classic_card_preview').removeClass('d-block');
            //     }

            //     $.ajax({
            //         url: '{{ route('user.card.card.info-update') }}', // Route to update card shape in session
            //         method: 'POST',
            //         data: {
            //             card_shape: selectedCard,
            //             _token: $('meta[name="csrf-token"]').attr('content') // Include CSRF token for security
            //         },
            //         success: function(response) {
            //         },
            //         error: function(xhr, status, error) {
            //         }
            //     });
            // });
        });
    </script>

    {{-- Image Cropper --}}
    <script>
        $(document).ready(function() {
            var $avatar = $('#avatar');
            var $avatar2 = $('#avatar2');
            var $input = $('#input');
            var $coverPhotoInput = $('#cover_photo');
            var $image = $('#image');
            var $modal = $('#modal');
            var cropper;
            var currentImagePreview;
            var croppedImageDataUrl;

            // Show close icon only if an image is selected
            function toggleCloseIcon(imageId, show) {
                if (show) {
                    $(imageId).closest('.form-group').find('.close_img').show();
                } else {
                    $(imageId).closest('.form-group').find('.close_img').hide();
                }
            }

            // Trigger file input for profile and cover photo
            $('.custom_file').on('click', function(e) {
                e.preventDefault();
                if ($(this).attr('for') === 'profile_image') {
                    $input.click();
                } else if ($(this).attr('for') === 'cover_photo') {
                    $coverPhotoInput.click();
                }
            });

            // Profile image change event
            $input.on('change', function(e) {
                previewImageForCrop(e, $avatar);
            });

            // Cover photo change event
            $coverPhotoInput.on('change', function(e) {
                previewImageForCrop(e, $avatar2);
            });

            // Function to preview the image and open the crop modal
            function previewImageForCrop(event, $imgPreview) {
                var files = event.target.files;
                if (files && files.length > 0) {
                    var file = files[0];
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $image.attr('src', e.target.result);
                        $modal.modal('show');
                        currentImagePreview = $imgPreview;
                    };
                    reader.readAsDataURL(file);
                }
            }

            // Initialize Cropper.js in the modal
            $modal.on('shown.bs.modal', function() {
                cropper = new Cropper($image[0], {
                    aspectRatio: 1,
                    viewMode: 2,
                    autoCropArea: 1,
                    responsive: true,
                    restore: true,
                    scalable: true,
                    zoomable: true,
                    background: false
                });
            }).on('hidden.bs.modal', function() {
                cropper.destroy();
                cropper = null;
            });

            // Handle cropping and updating the preview
            $('#crop').on('click', function() {
                if (cropper) {
                    var width = currentImagePreview.attr('id') === 'avatar' ? 160 :
                        500; // Width for profile image and cover photo
                    var height = currentImagePreview.attr('id') === 'avatar' ? 160 :
                        375; // Height for profile image and cover photo
                    var canvas = cropper.getCroppedCanvas({
                        width: width,
                        height: height,
                    });
                    croppedImageDataUrl = canvas.toDataURL();


                    // Set the cropped image in the appropriate preview
                    currentImagePreview.attr('src', croppedImageDataUrl);
                    console.log(currentImagePreview);

                    // Update the cover photo and profile image in the HTML structure
                    if (currentImagePreview.attr('id') === 'avatar') {
                        $('.profile_img_src').attr('src', croppedImageDataUrl);
                    } else if (currentImagePreview.attr('id') === 'avatar2') {
                        $('.cover_img_src').attr('src', croppedImageDataUrl);
                    }

                    toggleCloseIcon(currentImagePreview, true);
                    $modal.modal('hide');

                    $.ajax({
                        url: '{{ route('user.card.card.info-update') }}',
                        method: 'POST',
                        data: {
                            image_data: croppedImageDataUrl,
                            image_type: currentImagePreview.attr(
                                'id'),
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            console.log('Image stored in session:', response.message);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error storing image:', status, error);
                        }
                    });
                }
            });

            // Handle close icon click to remove image preview
            $('.close_img button').on('click', function(e) {
                e.preventDefault();
                var $formGroup = $(this).closest('.form-group');
                var $imgPreview = $formGroup.find('img');
                var defaultImgSrc = "{{ asset('assets/images/icons/plus.svg') }}";
                var imageType = $imgPreview.attr('id');
                var card_id = {{ $card->id }};

                if (!confirm('Are you sure you want to remove this image?')) {
                    return;
                }

                // Send AJAX request to delete the image from the database
                $.ajax({
                    url: "{{ route('user.card.image.delete') }}",
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        image_type: imageType,
                        card_id: card_id
                    },
                    success: function(response) {
                        if (response.success) {
                            $imgPreview.attr('src', defaultImgSrc);
                            $formGroup.find('.close_img_btn').hide();

                            if (imageType === 'avatar') {
                                $('#input').val('');
                            } else if (imageType === 'avatar2') {
                                $('#cover_photo').val('');
                            }
                        } else {
                            alert('Failed to delete the image. Please try again.');
                        }
                    },
                    error: function() {
                        alert('An error occurred. Please try again.');
                    }
                });

                // Reset the image preview to default
                // $imgPreview.attr('src', defaultImgSrc);
                // // Hide the close icon
                // $formGroup.find('.close_img').hide();

                // // Clear the file input
                // if ($imgPreview.attr('id') === 'avatar') {
                //     $input.val('');
                // } else if ($imgPreview.attr('id') === 'avatar2') {
                //     $coverPhotoInput.val('');
                // }
            });
        });
    </script>

    {{-- Shows On change value in Card preview --}}
    <script>
        $(document).ready(function() {
            function updateCardInfo() {

                // Gather values from input fields
                const prefix = $('#prefix').val();
                const firstName = $('#firstname').val();
                const middleName = $('#middlename').val();
                const lastName = $('#lastname').val();
                const suffix = $('#suffix').val();
                const maidenName = $('#maidenName').val();
                const accreditations = $('#accreditations').val();
                const preferredName = $('#preferredname').val();
                const pronouns = $('#pronouns').val();
                const title = $('#title').val();
                const department = $('#department').val();
                const location = $('#location').val();
                const company = $('#company').val();
                const headline = $('#headline').val();

                // Format maiden name with parentheses if it exists
                const maidenNameFormatted = maidenName ? `(${maidenName})` : '';

                // Update display section with gathered values
                $('.preview__name').html(
                    `${prefix} ${firstName} ${middleName} ${lastName} ${suffix} ${maidenNameFormatted} <small>${accreditations}</small>`
                );
                $('.preview__title').text(title);
                $('.preview__department').text(department);
                $('.preview__location').text(location);
                $('.preview__company em').text(company);
                $('.preview__headline').text(headline);
                $('.preview__preferred__name').text(preferredName);
                // Show or hide "Goes by" based on preferred name value
                if (preferredName || pronouns) {
                    $('.preview__goes__by').show().addClass('d-inline');
                    $('.preview__pronouns__name em').html(`(${pronouns})`);
                } else {
                    $('.preview__goes__by').hide().removeClass('d-inline');
                    $('.preview__pronouns__name em').text(pronouns);
                }
                // AJAX request to store the data in session
                $.ajax({
                    url: '{{ route('user.card.card.info-update') }}',
                    method: 'POST',
                    data: {
                        prefix,
                        first_name: firstName,
                        middle_name: middleName,
                        last_name: lastName,
                        suffix,
                        maiden_name: maidenName,
                        accreditations,
                        preferred_name: preferredName,
                        pronouns,
                        title,
                        department,
                        location,
                        company,
                        headline,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log('Card information stored in session:', response.message);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error storing card information:', status, error);
                    }
                });
            }
            // Attach event listener to all input fields
            $('#prefix, #firstname, #middlename, #lastname, #suffix, #maidenName, #accreditations, #preferredname, #pronouns, #title, #department, #location, #company, #headline')
                .on('input', updateCardInfo);
        });
    </script>

    {{-- Colour change --}}
    <script>
        $(document).ready(function() {
            function hexToRgb(hex) {
                // alert(hex);

                hex = hex.replace(/^#/, '');
                var bigint = parseInt(hex, 16);
                var r = (bigint >> 16) & 255;
                var g = (bigint >> 8) & 255;
                var b = bigint & 255;
                return `${r}, ${g}, ${b}`;
            }
            // Function to apply color based on the checked radio button
            function applyColor() {
                // Get the value of the selected (checked) color radio button
                var selectedColor = $('input[name="color"]:checked').val();
                // console.log(selectedColor);

                var selectedRgbColor = hexToRgb(selectedColor);
                $('.card_shape .form-check-input[type="radio"]').each(function() {
                    var $label = $(this).next('.form-check-label');
                    if ($(this).prop('checked')) {
                        $label.css({
                            'color': selectedColor
                        });
                        $('html').css('--selected-color', selectedColor);
                        $('html').css('--selected-border-color', selectedColor);
                        // Update the background color of the cover_photo if no cover image exists
                        if (!$('.cover_photo').attr('data-has-image')) {
                            $('.cover_photo').css({
                                'background': selectedColor
                            });
                        }
                    } else {
                        $label.css({
                            'color': selectedColor,
                        });
                    }
                });

                $('.shape svg path:last').css('fill', selectedColor);
                $('.social_links a i').css('--selected-color', selectedColor);
                let hoverStyle = `
                    .social_links ul li a:hover {
                        background: rgba(${selectedRgbColor}, 0.083) !important;
                    }
                `;
                // Remove any existing hover style first
                $('style.hover-effect').remove();
                // Add the updated hover style dynamically
                $('<style class="hover-effect">').text(hoverStyle).appendTo('head');


                // Send selected color to the server via AJAX
                $.ajax({
                    url: '{{ route('user.card.card.info-update') }}',
                    method: 'POST',
                    data: {
                        color: selectedColor,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {},
                    error: function(xhr, status, error) {
                        console.error("Error storing color:", error);
                    }
                });
            }
            // Call applyColor on page load to set the initial color for the checked radio button
            applyColor();
            // Listen for changes on the color radio buttons and apply the selected color
            $('input[name="color"]').on('change', function() {
                applyColor();
            });
        });
    </script>

    {{-- Social account field --}}
    <script>
        let fields = JSON.parse(localStorage.getItem('fields')) || {};
        $(document).ready(function() {
            var fieldCounter = $('#sortable .add_social_field').length;
            console.log("Current field counter:", fieldCounter);
            // var fieldCounter = 0;
            $('.btn-social').on('click', function() {
                var name = $(this).data('name');
                var placeholder = $(this).data('placeholder');
                var type = $(this).data('type');
                var label_type = $(this).data('label_type');
                var label_dropdown_options = $(this).data('label_dropdown_options');
                var icon = $(this).data('icon');
                var id = $(this).data('id');
                var baseLink = $(this).data('baselink');


                // var socialName = $(this).text().trim();
                // var socialType = $(this).data('social');

                // var iconClass = $(this).find('i').attr('class');

                // Retrieve additional data attributes
                // var placeholder = $(this).data('placeholder') || "Enter here";
                // var inputType = $(this).data('type') || "text";

                // var labelType = $(this).data('label-type');

                // Parse labelDropdownOptions as a JSON array
                var labelDropdownOptions = [];
                if (label_type === 'dropdown') {
                    if (label_dropdown_options) {
                        labelDropdownOptions = JSON.parse(label_dropdown_options);
                        // console.log(labelDropdownOptions);
                    }
                }
                var validationMessage = "This field is required.";

                fieldCounter++;
                // Create a new input field with dynamic attributes
                var newField = `
                    <div class="add_social_field mb-3 bg-white border-light p-3 shadow-sm" id="parentDiv${fieldCounter}" data-fieldcounter="${fieldCounter}">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center">
                                <div class="sort_bar mr-3">
                                    <img src="{{ asset('assets/images/icons/sort.svg') }}" alt="Sort">
                                </div>
                                <div class="social_name">${name.charAt(0).toUpperCase() + name.slice(1)}</div>
                            </div>
                            <div class="close">
                                <button type="button" class="remove border-0 bg-transparent" onclick="removeSocialField(this)">
                                    <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Remove">
                                </button>
                            </div>
                        </div>
                        <div class="input-form">
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-right-0">
                                        <i class="${icon}"></i>
                                    </span>
                                       ${type === "note" || type === "address"
                                            ? `<textarea id="input_${type}_${fieldCounter}" name="${name}_${fieldCounter}" class="form-control social-input ${type} input_value_${fieldCounter}" placeholder="${placeholder}" data-name=${name} data-id=${id} data-icon="${icon}" required></textarea>`
                                            : type === "date"
                                                ? `<input id="input_${type}_${fieldCounter}" type="text" name="${name}_${fieldCounter}" class="form-control social-input ${type} input_value_${fieldCounter} datetime-picker" data-name=${name} data-id=${id} data-icon="${icon}" placeholder="${placeholder}" required>`
                                                : type === "pdf"
                                                    ? `<input id="input_${type}_${fieldCounter}" type="file" name="${name}_${fieldCounter}" class="form-control social-input ${type} input_value_${fieldCounter}" data-name=${name} data-id=${id} data-icon="${icon}" accept=".pdf" required>`
                                                    : `<input id="input_${type}_${fieldCounter}" type="${type === 'link' ? 'url' : type === 'username' ? 'text' : type === 'email' ? 'email'  : 'text'}" name="${name}_${fieldCounter}" class="form-control social-input social_input_${fieldCounter} input_value_${fieldCounter} ${type}" placeholder="${placeholder}" data-name=${name} data-id=${id} data-icon="${icon}" ${baseLink ? `data-base_url=${baseLink}` : ''} required autofocus>`}
                                        ${type === "phone" ? `<input type="hidden" name="${name}_country_code_${fieldCounter}" class="country-code input_value_${fieldCounter}" data-name=${name} data-icon="${icon}" data-fieldCounter="${fieldCounter}" data-id=${id}>` : ""}
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            ${generateLabelField(label_type, labelDropdownOptions, fieldCounter)}
                        </div>
                    </div>`;

                $('#sortable').append(newField);

                $(document).on('input', '.social_input_' + fieldCounter, function() {
                    var inputValue = $(this).val();
                    // If the input value doesn't start with 'https://', prepend the baseLink
                    if (type === 'username') {
                        if (inputValue && !inputValue.startsWith('https://') && baseLink) {
                            $(this).val(baseLink + inputValue);
                        }
                    }
                    if (type === 'link') {
                        if (inputValue && !inputValue.startsWith('https://') && !inputValue
                            .startsWith('http://')) {
                            $(this).val('https://' + inputValue);
                        }
                    }
                });
                // Initialize the flatpickr datetime picker for date fields
                if (type === "date") {
                    $('.datetime-picker').flatpickr({
                        enableTime: false,
                        dateFormat: "Y-m-d",
                    });
                }
                // If socialName is "phone", initialize the intl-tel-input on the input field
                if (type === "phone") {
                    initializePhoneFields();
                }
                // Append the new field to the container
                // $('#sortable').append(newField);
                if (type != 'date') {
                    $('#sortable').find('.social-input').last().focus();
                }

                // Add focusout event for validation
                $('#sortable').find('.social-input').last().on('focusout', function() {
                    checkRequiredField(this);
                    // storeLocalStorageToSession();
                });

                addSocialLinkToList(icon, name, fieldCounter, id);

            });

        });

        // Function to initialize intl-tel-input for all phone fields
        function initializePhoneFields() {
            // Loop through all inputs with class 'phone' and initialize intl-tel-input
            $('.social-input.phone').each(function() {
                if (!$(this).data('iti')) {
                    // Initialize intl-tel-input on the phone input
                    var iti = intlTelInput(this, {
                        initialCountry: "auto",
                        geoIpLookup: function(callback) {
                            $.get("https://ipinfo.io?token=004e35e9856277", function() {}, "jsonp")
                                .always(function(resp) {
                                    var countryCode = (resp && resp.country) ? resp.country : "us";
                                    callback(countryCode);
                                });
                        },
                        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
                    });
                    $(this).data('iti', iti);

                    // const fieldKey = $(this).data('fieldCounter');
                    // Get the corresponding hidden input for the country code
                    var countryCodeInput = $(this).closest('.form-group').find('.country-code');
                    var initialCountryCode = iti.getSelectedCountryData().dialCode;

                    countryCodeInput.val(`+${initialCountryCode}`);

                    $(this).on("countrychange", function() {
                        var selectedCountryCode = iti.getSelectedCountryData().dialCode;
                        countryCodeInput.val(`+${selectedCountryCode}`);

                        // updateSessionWithPhoneData(fieldKey,selectedCountryCode);
                    });
                    // Remove country code if it already exists in the phone number
                    $(this).on("input", function() {
                        var fullPhoneNumber = iti.getNumber();
                        console.log("Full Phone Number: " + fullPhoneNumber);

                        // Get the current country dial code
                        var dialCode = iti.getSelectedCountryData().dialCode;
                        console.log("Country Dial Code: " + dialCode);
                        var nationalNumber = fullPhoneNumber.replace("+" + dialCode, "").replace(/^0/, "");
                        console.log("National Phone Number (without dial code): " + nationalNumber);
                        $(this).val(nationalNumber);

                    });
                }
            });
        }

        // Function to generate label field based on label type
        function generateLabelField(labelType, options, fieldCounter) {

            if (typeof options === "string") {
                options = JSON.parse(options); // Convert string to array
            }
            if (labelType.trim() == "dropdown" && Array.isArray(options) && options.length > 0) {
                var dropdown = `<div class="form-group m-0"><select id="lable_${fieldCounter}" name="label_${fieldCounter}" class="form-control display_dropdown display_dropdown_${fieldCounter}" data-database_id="" data-fieldcounter=${fieldCounter} />
                                    <option value="">No Label</option>`;
                options.forEach(option => {
                    dropdown += `<option value="${option}">${option}</option>`;
                });
                dropdown += `</select></div>`;
                return dropdown;
            } else {
                return `
                    <div class="form-group m-0">
                        <input type="text" id="lable_${fieldCounter}" name="label_${fieldCounter}" class="form-control display_text display_text_${fieldCounter}" placeholder="Display Text" data-database_id="" data-fieldcounter=${fieldCounter} />
                    </div>`;
            }
        }

        // Function to validate if field is empty
        function checkRequiredField(input) {
            var validationMessage = "This field is required.";
            var inputType = $(input).attr('type');
            var value = input.value.trim();

            // Clear any previous error messages
            $(input).removeClass('is-invalid');
            $(input).siblings('.invalid-feedback').text('');

            // Check if the input is empty
            if (!value) {
                $(input).addClass('is-invalid');
                $(input).siblings('.invalid-feedback').text(validationMessage);
                return;
            }

            // Type-specific validation
            if (inputType === 'url' && !isValidUrl(value)) {
                $(input).addClass('is-invalid');
                $(input).siblings('.invalid-feedback').text('Please enter a valid URL.');
            } else if (inputType === 'email' && !isValidEmail(value)) {
                $(input).addClass('is-invalid');
                $(input).siblings('.invalid-feedback').text('Please enter a valid email address.');
            } else if (inputType === 'text' && value.length < 3) {
                $(input).addClass('is-invalid');
                $(input).siblings('.invalid-feedback').text('Text should be at least 3 characters long.');
            } else {
                $(input).removeClass('is-invalid');
                $(input).siblings('.invalid-feedback').text('');
            }
            // if (!input.value.trim()) {
            //     $(input).addClass('is-invalid');
            // } else {
            //     $(input).removeClass('is-invalid');
            //     // Check for type-specific validation
            //     var inputType = $(input).attr('type');
            //     var value = input.value.trim();

            //     if (inputType === 'url' && !isValidUrl(value)) {
            //         $(input).addClass('is-invalid');
            //     } else if (inputType === 'email' && !isValidEmail(value)) {
            //         $(input).addClass('is-invalid');
            //     } else if (inputType === 'text' && value.length < 3) {
            //         $(input).addClass('is-invalid');
            //     } else {
            //         $(input).removeClass('is-invalid');
            //     }
            // }
        }

        function isValidUrl(value) {
            var urlPattern = /^(https?:\/\/)?([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,6}(\/[a-zA-Z0-9\-._~:/?#[\]@!$&'()*+,;=]*)?$/;
            return urlPattern.test(value);
        }

        // Function to check if the email is valid
        function isValidEmail(value) {
            var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            return emailPattern.test(value);
        }

        // Function to remove social fields
        function removeSocialField(button) {
            // $(button).closest('.add_social_field');
            var socialField = $(button).closest('.add_social_field');
            var id = $(button).data('id');
            var fieldCounter = socialField.data('fieldcounter');
            // Remove the social field from the form
            socialField.remove();
            // Remove the corresponding <li> element from the social links list
            $('.social_links .m-0 li').each(function() {
                // Match the fieldCounter of the <li> to the social field
                if ($(this).data('fieldcounter') === fieldCounter) {
                    $(this).remove();
                }
            });
            $.ajax({
                url: '{{ route('user.card.removeField') }}',
                type: 'POST',
                data: {
                    id: id,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log("Field removed from database successfully:", response);
                },
                error: function(xhr, status, error) {
                    console.error("Error removing field from database:", error);
                }
            });


        }

        function addSocialLinkToList(iconClass, socialName, fieldCounter, id) {
            var labelValue = $(`#input_label_${fieldCounter}`).val() || `Label for ${fieldCounter}`;
            var inputVlaue = $(`.input_value_${fieldCounter}`).val();

            var socialLinkHtml = `
                <li id="social_link_${fieldCounter}" data-fieldcounter=${fieldCounter} data-id=${id}>
                    <a href="#" class="d-flex align-items-center">
                        <div>
                            <i class="${iconClass}"></i>
                        </div>
                        <div>
                            <span class='label_data_${fieldCounter}'></span>
                            <p class='lable_dropdown_${fieldCounter} m-0' style=' display: none; font-size: 15px; font-weight:300'></p>
                        </div>
                    </a>
                </li>`;
            // Append the new social link to the social links list
            $('.social_links ul').append(socialLinkHtml);
        }

        // shows social icon and text in preview
        $(document).on('focusout', '.display_text', function() {
            var display_text = $(this).val();
            var id = $(this).data('database_id');
            var fieldCounter = $(this).data('fieldcounter');
            var outputClass = '.label_data_' + fieldCounter;

            $(outputClass).text(display_text);

            $.ajax({
                url: '{{ route('user.card.addField') }}',
                method: 'POST',
                data: {
                    id: id,
                    display_text: display_text,
                    field_counter: fieldCounter,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('Data saved successfully:', response);
                },
                error: function(xhr, status, error) {
                    console.error('Error saving data:', error);
                }
            });
        });

        // Shows dropdown value in Preview
        $(document).on('input change', '.display_dropdown, .dropdown', function() {
            var fieldCounter = $(this).data('fieldcounter');
            var id = $(this).data('database_id');
            // alert(id);
            var outputClass = '.lable_dropdown_' + fieldCounter;
            // Get the selected dropdown value
            var dropdownText = $('.display_dropdown_' + fieldCounter + ' option:selected').val() || '';
            if (dropdownText) {
                $(outputClass).text(dropdownText).show();
            } else {
                $(outputClass).hide();
            }
            $.ajax({
                url: '{{ route('user.card.addField') }}',
                method: 'POST',
                data: {
                    id: id,
                    display_text: dropdownText,
                    field_counter: fieldCounter,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('Data saved successfully:', response);
                },
                error: function(xhr, status, error) {
                    console.error('Error saving data:', error);
                }
            });
        })

        $(document).on('focusout', `.social-input`, function() {
            const fieldCounter = $(this).attr('id').split('_').pop();
            var cardId = $('#card_id').val();
            var outputClass = '.label_data_' + fieldCounter;
            var name = $(this).data('name');
            var id = $(this).data('database_id');
            var socialFieldId = $(this).data('id');
            var icon = $(this).data('icon');
            var inputValue = $(this).val();
            var countryCode = $(`.country-code.input_value_${fieldCounter}`).val() || '';


            const types = ['link', 'username', 'email', 'number', 'date', 'note', 'address', 'pdf', 'phone'];
            const type = types.find(t => $(this).hasClass(t)) || null;

            if (type === 'link') {
                inputValue = inputValue.replace(/^https?:\/\//, '');
            } else if (type === 'username') {
                if (name === 'instagram' || name === 'x.com' || name === 'tiktok') {
                    inputValue = '@' + inputValue.replace(/^(https?:\/\/)?[^/]+\//, '').split('/').pop();
                } else {
                    inputValue = inputValue.replace(/^(https?:\/\/)?[^/]+\//, '').split('/').pop();
                }
            } else if (type === 'phone') {
                inputValue = `${countryCode} ${inputValue}`;
            } else if (type === 'pdf') {
                const fileInput = this.files[0];
                inputValue = inputValue.replace(/^C:\\fakepath\\/, '');
                if (fileInput) {
                    const formData = new FormData();
                    formData.append('file', fileInput);

                    $.ajax({
                        url: '{{ route('user.card.card.uploadFile') }}',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.fileURL) {
                                inputText = response.fileURL;
                                saveFieldData();
                            }
                        },
                        error: function(error) {
                            console.error('File upload failed:', error);
                        }
                    });
                }
            }
            // console.log(inputValue, inputText);




            // Update the display area
            $(`.display_text_${fieldCounter}`).val(inputValue);
            $('.label_data_' + fieldCounter).text(inputValue);

            $(`.display_text_${fieldCounter}`).val(inputValue);
            $(outputClass).text(inputValue);
            var inputText = $('#input_' + type + '_' + fieldCounter).val();


            if (type !== 'pdf') {
                saveFieldData();
            }

            function saveFieldData() {
                $.ajax({
                    url: '{{ route('user.card.addField') }}',
                    method: 'POST',
                    data: {
                        cardId: cardId,
                        id: id,
                        socialFieldId: socialFieldId,
                        name: name,
                        value: inputText,
                        display_text: inputValue,
                        countryCode: countryCode,
                        field_counter: fieldCounter,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log('Data saved successfully:', response);
                        let existingIds = $(`#lable_${fieldCounter}`).attr('data-database_id') || '';

                        if (response.id) {
                            // Check if existingIds is empty, and set or append the new ID accordingly
                            if (existingIds.trim() === '') {
                                existingIds = response.id;
                            } else {
                                existingIds += `,${response.id}`;
                            }
                            $(`#lable_${fieldCounter}`).attr('data-database_id', existingIds);
                            // $(`#label_${fieldCounter}`).attr('data-database_id', response.id);
                            console.log('Updated database_id:', response.id);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error saving data:', error);
                    }
                });
            }
        });


        // display area with formatted input values
        // $(document).on('focusout', `.social-input`, function() {
        //     const fieldCounter = $(this).attr('id').split('_').pop();
        //     var outputClass = '.label_data_' + fieldCounter;
        //     // console.log(outputClass);
        //     // alert(1);
        //     // return false;

        //     var name = $(this).data('name');
        //     var id = $(this).data('id');
        //     var icon = $(this).data('icon');

        //     let inputValue = $(this).val();

        //     // console.log(inputValue);



        //     const types = ['link', 'username', 'email', 'number', 'date', 'note', 'address', 'pdf', 'phone'];
        //     const type = types.find(t => $(this).hasClass(t)) || null;

        //     // console.log(fieldCounter);

        //     // const type = $(this).hasClass('link') ? 'link' : $(this).hasClass('username') ? 'username' : null;
        //     if (type === 'link') {
        //         inputValue = inputValue.replace(/^https?:\/\//, '');
        //     } else if (type === 'username') {
        //         if (name === 'instagram' || name === 'x.com' || name === 'tiktok') {
        //             inputValue = '@' + inputValue.replace(/^(https?:\/\/)?[^/]+\//, '').split('/').pop();
        //         } else {
        //             inputValue = inputValue.replace(/^(https?:\/\/)?[^/]+\//, '').split('/').pop();
        //         }
        //         // inputValue = inputValue.replace(/^(https?:\/\/)?[^/]+\//, '').split('/').pop();
        //     } else if (type === 'pdf') {
        //         // inputValue = inputValue.replace(/^C:\\fakepath\\/, '');
        //         const fileInput = this.files[0];
        //         inputValue = inputValue.replace(/^C:\\fakepath\\/, '');
        //         if (fileInput) {
        //             const formData = new FormData();
        //             formData.append('file', fileInput);

        //             $.ajax({
        //                 url: '{{ route('user.card.card.uploadFile') }}',
        //                 type: 'POST',
        //                 data: formData,
        //                 processData: false,
        //                 contentType: false,
        //                 headers: {
        //                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //                 },
        //                 success: function(response) {
        //                     // Assuming the server returns the file's stored path or URL
        //                     const fileURL = response.fileURL;

        //                     let fields = JSON.parse(localStorage.getItem('fields')) || {};
        //                     fields[fieldCounter] = {
        //                         id: id,
        //                         name: name,
        //                         url: fileURL,
        //                         display_text: inputValue,
        //                         icon: icon
        //                     };
        //                     localStorage.setItem('fields', JSON.stringify(fields));

        //                     console.log(`Stored file path returned from server: ${fileURL}`);
        //                 },
        //                 error: function(error) {
        //                     console.error('File upload failed:', error);
        //                 }
        //             });
        //         }
        //     } else if (type === 'phone') {
        //         // Assuming you're using an input mask for phone number and country code is stored separately
        //         var countryCode = $(`.country-code.input_value_${fieldCounter}`).val();
        //         inputValue = `${countryCode} ${inputValue}`;
        //     }

        //     $(`.display_text_${fieldCounter}`).val(inputValue);
        //     $(outputClass).text(inputValue);


        //     var url = $('#input_' + type + '_' + fieldCounter).val();
        //     // console.log(url);

        //     var display_text = $('#lable_' + fieldCounter).val();
        //     // var display_text_element = $('#lable_' + fieldCounter);
        //     // var display_text;
        //     // if (display_text_element.is('select')) {
        //     //     display_text = display_text_element.val();
        //     // } else if (display_text_element.is('input')) {
        //     //     display_text = display_text_element.val();
        //     // }
        //     // var ss = [fieldCounter,id,display_text, inputValue, url];
        //     // Retrieve the fields from localStorage
        //     let fields = JSON.parse(localStorage.getItem('fields')) || {};
        //     fields[fieldCounter] = {
        //         id: id,
        //         name: name,
        //         url: url,
        //         display_text: display_text,
        //         icon: icon,
        //         countryCode: countryCode
        //     };
        //     // Store updated sessionData in local storage
        //     // localStorage.setItem('fields', JSON.stringify(fields));
        //     // console.log('test: '+localStorage.getItem('fields'));

        // })

        // $(document).on('input change', `.display_dropdown`, function() {
        //     const fieldCounter = $(this).attr('id').split('_').pop();
        //     var name = $(this).data('name');
        //     var id = $(this).data('id');


        //     let fields = JSON.parse(localStorage.getItem('fields')) || {};

        //     var display_text_element = $('#lable_' + fieldCounter);

        //     var display_text;
        //     if (display_text_element.is('select')) {
        //         display_text = display_text_element.val();
        //     } else if (display_text_element.is('input')) {
        //         display_text = display_text_element.val();
        //     }

        //     // Check if fieldCounter exists in the fields object
        //     if (fields[fieldCounter]) {
        //         // Only update the display_text for the corresponding fieldCounter
        //         fields[fieldCounter].display_text = display_text || '';
        //     } else {
        //         // If fieldCounter doesn't exist, initialize it with display_text
        //         fields[fieldCounter] = {
        //             display_text: display_text || ''
        //         };
        //     }
        //     // Save the updated fields object back to localStorage
        //     // localStorage.setItem('fields', JSON.stringify(fields));
        // });

        function storeLocalStorageToSession() {
            let fields = JSON.parse(localStorage.getItem('fields')) || {};
            if (Object.keys(fields).length === 0) {
                console.log("No fields to store.");
                return;
            }

            $.ajax({
                url: '{{ route('user.card.card.info-update') }}',
                method: 'POST',
                data: {
                    fields: fields,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log("Data stored in session successfully:", response);
                },
                error: function(xhr, status, error) {
                    console.error("Error storing data in session:", error);
                }
            });
        }

        function removeFromLocalStorage(fieldCounter) {
            let fields = JSON.parse(localStorage.getItem('fields')) || {};
            delete fields[fieldCounter];
            localStorage.setItem('fields', JSON.stringify(fields));
            console.log("Updated localStorage after removal:", fields);
            $.ajax({
                url: '{{ route('user.card.card.removeFieldFromSession') }}',
                method: 'POST',
                data: {
                    fieldCounter: fieldCounter,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('Field removed from session:', response);
                },
                error: function(xhr, status, error) {
                    console.error('Error removing field from session:', error);
                }
            });
        }

        $(document).ready(function() {
            // Initialize sortable
            $("#sortable").sortable({

                update: function(event, ui) {
                    // Get the updated order of elements by data-id
                    var sortedIDs = $("#sortable").sortable("toArray", {
                        attribute: "data-id"
                    });

                    console.log("New Order of IDs: ", sortedIDs);

                    // Optional: Send the sorted IDs to the server via AJAX
                    $.ajax({
                        url: '{{ route('user.card.updateOrder') }}',
                        method: 'POST',
                        data: {
                            order: sortedIDs,
                            _token: '{{ csrf_token() }}' // Laravel CSRF token for security
                        },
                        success: function(response) {
                            console.log('Order updated successfully!', response);
                        },
                        error: function(error) {
                            console.error('Error updating order:', error);
                        }
                    });
                }
            });

            // Make sure the sortable list items cannot be selected while dragging
            $("#sortable").disableSelection();
        });


        // storeLocalStorageToSession();
    </script>

    <script>
        $(document).ready(function() {
            $('#social-search').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                $('.social-section').each(function() {
                    const section = $(this);
                    let sectionHasMatch = false;
                    section.find('.social-item').each(function() {
                        const item = $(this);
                        console.log(item);
                        const itemName = item.find('span').text().toLowerCase();
                        if (itemName.includes(searchTerm)) {
                            item.show();
                            sectionHasMatch = true;
                        } else {
                            item.hide();
                        }
                    });
                    if (sectionHasMatch) {
                        section.show();
                    } else {
                        section.hide();
                    }
                });
            });
        });


        // mobile device card preview
        $('body').on('click', '.cardPreview', function() {
            $('.offcanvas_mobile').addClass('open');
            $('body').css({
                'overflow': 'hidden',
                'margin-right': '16px',
            });
        });

        // Close the off-canvas menu
        $('body').on('click', '.closeButton', function() {
            $('.offcanvas_mobile').removeClass('open');
            $('body').css({
                'overflow': '',
                'margin-right': '0',
            });
        });
    </script>
@endpush
