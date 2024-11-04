@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/css/cropper.css') }}">
    <style>
        body {
            overflow: hidden;
        }
    </style>
@endpush

@section('content')
    <div class="content p-0">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
                {{-- --------------------- Card Preview---------------------- --}}
                <div class="col-lg-5 col-xl-3 d-none d-lg-block">
                    {{-- @include('user.card.template.card.classic_card_preview') --}}
                    {{-- @include('user.card.template.card.modern_card_preview') --}}
                    @include('user.card.template.card.sleek_card_preview')
                </div>
                {{-- --------------------- Card Form---------------------- --}}
                <div class="col-lg-7 col-xl-9">
                    <form action="#" method="post">
                        <div class="position-relative">
                            <div class="card_tabs bg-white shadow-sm pt-3">
                                <nav>
                                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                        <button class="nav-link active" id="nav-display-info-tab" data-toggle="tab"
                                            data-target="#nav-display-info" type="button" role="tab"
                                            aria-controls="nav-display-info" aria-selected="true">
                                            Display and Information
                                        </button>
                                        <button class="nav-link" id="nav-social-tab" data-toggle="tab"
                                            data-target="#nav-social" type="button" role="tab"
                                            aria-controls="nav-social" aria-selected="false">
                                            Social
                                        </button>
                                        <button class="nav-link" id="nav-advance-tab" data-toggle="tab"
                                            data-target="#nav-advance" type="button" role="tab"
                                            aria-controls="nav-advance" aria-selected="false">
                                            Advance
                                        </button>
                                    </div>
                                </nav>
                            </div>
                            <div class="card_create_form bg-white shadow-sm" style="padding-right: 0 !important;">
                                <div class="card_tabs">
                                    <div class="tab-content" id="nav-tabContent">
                                        {{-- Display and Information --}}
                                        <div class="tab-pane fade show active p-4" id="nav-display-info" role="tabpanel"
                                            aria-labelledby="nav-display-info-tab">
                                            @include('user.card.template.card.display_info')
                                        </div>

                                        {{-- Social --}}
                                        <div class="tab-pane fade" id="nav-social" role="tabpanel"
                                            aria-labelledby="nav-social-tab">
                                            @include('user.card.template.card.social_info')

                                        </div>

                                        {{-- Advance --}}
                                        <div class="tab-pane fade" id="nav-advance" role="tabpanel"
                                            aria-labelledby="nav-advance-tab">
                                            @include('user.card.template.card.advance')
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- save button --}}
                            <div class="card_fixed_btn bg-white p-2 justify-content-end d-flex">
                                <button type="button" class="btn btn-light mr-4">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



    {{-- Image upload modal --}}
    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Add Profile Picture</h5>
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
                        <img id="image" class="rounded" src="https://avatars0.githubusercontent.com/u/3456749">
                    </div>
                    <div class="text-center">
                        <button type="button" class="btn btn-light mr-3" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary px-4" id="crop">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('assets/js/cropper.js') }}"></script>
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
    {{-- Image Cropper --}}
    <script>
        $(document).ready(function() {
            $('.custom_file').on('click', function() {
                // Trigger the click event on the hidden file input
                $('#input').click();
            });

            var $avatar = $('#avatar');
            var $image = $('#image');
            var $input = $('#input');
            var $progress = $('.progress');
            var $progressBar = $('.progress-bar');
            var $alert = $('.alert');
            var $modal = $('#modal');
            var cropper;

            $('[data-toggle="tooltip"]').tooltip();

            $input.on('change', function(e) {
                var files = e.target.files;
                var done = function(url) {
                    $input.val('');
                    $image.attr('src', url);
                    $alert.hide();
                    $modal.modal('show');
                };

                if (files && files.length > 0) {
                    var file = files[0];

                    if (URL) {
                        done(URL.createObjectURL(file));
                    } else if (FileReader) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            done(reader.result);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            });

            $modal.on('shown.bs.modal', function() {
                cropper = new Cropper($image[0], {
                    aspectRatio: 1,
                    viewMode: 3,
                });
            }).on('hidden.bs.modal', function() {
                cropper.destroy();
                cropper = null;
            });

            $('#crop').on('click', function() {
                var initialAvatarURL;
                var canvas;

                $modal.modal('hide');

                if (cropper) {
                    canvas = cropper.getCroppedCanvas({
                        width: 160,
                        height: 160,
                    });
                    initialAvatarURL = $avatar.attr('src');
                    $avatar.attr('src', canvas.toDataURL());
                    $progress.show();
                    $alert.removeClass('alert-success alert-warning');

                    canvas.toBlob(function(blob) {
                        var formData = new FormData();
                    });
                }
            });
        });
        // $(document).ready(function() {
        //     $('.custom_file').on('click', function () {
        //         // Trigger the click event on the hidden file input
        //         $('#input').click();
        //     });

        //     var $avatar = $('#avatar');
        //     var $image = $('#image');
        //     var $input = $('#input');
        //     var $progress = $('.progress');
        //     var $progressBar = $('.progress-bar');
        //     var $alert = $('.alert');
        //     var $modal = $('#modal');
        //     var cropper;

        //     $('[data-toggle="tooltip"]').tooltip();

        //     $input.on('change', function(e) {
        //         var files = e.target.files;
        //         var done = function(url) {
        //             $input.val('');
        //             $image.attr('src', url);
        //             $alert.hide();
        //             $modal.modal('show');
        //         };

        //         if (files && files.length > 0) {
        //             var file = files[0];

        //             if (URL) {
        //                 done(URL.createObjectURL(file));
        //             } else if (FileReader) {
        //                 var reader = new FileReader();
        //                 reader.onload = function(e) {
        //                     done(reader.result);
        //                 };
        //                 reader.readAsDataURL(file);
        //             }
        //         }
        //     });

        //     $modal.on('shown.bs.modal', function() {
        //         cropper = new Cropper($image[0], {
        //             aspectRatio: 1,
        //             viewMode: 3,
        //         });
        //     }).on('hidden.bs.modal', function() {
        //         cropper.destroy();
        //         cropper = null;
        //     });

        //     $('#crop').on('click', function() {
        //         var initialAvatarURL;
        //         var canvas;

        //         $modal.modal('hide');

        //         if (cropper) {
        //             canvas = cropper.getCroppedCanvas({
        //                 width: 160,
        //                 height: 160,
        //             });
        //             initialAvatarURL = $avatar.attr('src');
        //             $avatar.attr('src', canvas.toDataURL());
        //             $progress.show();
        //             $alert.removeClass('alert-success alert-warning');

        //             canvas.toBlob(function(blob) {
        //                 var formData = new FormData();

        //                 formData.append('avatar', blob, 'avatar.jpg');
        //                 $.ajax('https://jsonplaceholder.typicode.com/posts', {
        //                     method: 'POST',
        //                     data: formData,
        //                     processData: false,
        //                     contentType: false,

        //                     xhr: function() {
        //                         var xhr = new XMLHttpRequest();

        //                         xhr.upload.onprogress = function(e) {
        //                             var percent = '0';
        //                             var percentage = '0%';

        //                             if (e.lengthComputable) {
        //                                 percent = Math.round((e.loaded / e.total) *
        //                                     100);
        //                                 percentage = percent + '%';
        //                                 $progressBar.width(percentage).attr(
        //                                     'aria-valuenow', percent).text(
        //                                     percentage);
        //                             }
        //                         };

        //                         return xhr;
        //                     },

        //                     success: function() {
        //                         $alert.show().addClass('alert-success').text(
        //                             'Upload success');
        //                     },

        //                     error: function() {
        //                         $avatar.attr('src', initialAvatarURL);
        //                         $alert.show().addClass('alert-warning').text(
        //                             'Upload error');
        //                     },

        //                     complete: function() {
        //                         $progress.hide();
        //                     },
        //                 });
        //             });
        //         }
        //     });
        // });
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
                const company = $('#company').val();
                const headline = $('#headline').val();

                // Format maiden name with parentheses if it exists
                const maidenNameFormatted = maidenName ? `(${maidenName})` : '';

                // Update display section with gathered values
                $('#preview_name').html(
                    `${prefix} ${firstName} ${middleName} ${lastName} ${suffix} ${maidenNameFormatted} <small>${accreditations}</small>`
                );
                $('#preview_title').text(title);
                $('#preview_department').text(department);
                $('#preview_company em').text(company);
                $('#preview_headline').text(headline);
                $('#preview_preferred_name').text(preferredName);

                // Show or hide "Goes by" based on preferred name value
                if (preferredName || pronouns) {
                    $('#preview_goes_by').show().addClass('d-inline'); // Show if preferred name is present
                    $('#preview_pronouns_name em').html(`(${pronouns})`); // Add parentheses for pronouns
                } else {
                    $('#preview_goes_by').hide().removeClass('d-inline'); // Hide if preferred name is empty
                    $('#preview_pronouns_name em').text(pronouns); // Just show pronouns without parentheses
                }
            }

            // Attach event listener to all input fields
            $('#prefix, #firstname, #middlename, #lastname, #suffix, #maidenName, #accreditations, #preferredname, #pronouns, #title, #department, #company, #headline')
                .on('input', updateCardInfo);
        });
    </script>
    {{-- Social account field --}}
    <script>
        $(document).ready(function() {
            // Function to handle adding social media input fields
            $('.btn-social, .btn-communication, .btn-payment, .btn-conferencing').on('click', function() {
                var socialName = $(this).text().trim(); // Get the name of the social media
                var socialType = $(this).data(
                'social'); // Get the data-social attribute for the social media type
                var iconClass = $(this).find('i').attr('class'); // Get the icon class

                // Define specific placeholder text based on social type
                var placeholderText = {
                    website: "www.example.com",
                    link: "www.example.com",
                    instagram: "@username",
                    email: "user@example.com",
                    linkedin: "linkedin.com/in/name",
                    facebook: "facebook.com/taponlink",
                    xcom: '@username',
                    snapchat: 'username',
                    pinterest: 'username',
                    tiktok: '@username',
                    xing: 'xing.com/profile/taponlink',
                    whatsapp: '12345678',
                    telegram: '@username',
                    discord: 'discord.gg/taponlink',
                    wechat: '',
                    line: 'line.me/R/ti/p/taponlink',
                    signal: '',
                    zoom: 'zoom.us/j/12345678910',
                    teams: 'teams.microsoft.com/l/chat/0/0?users=taponlink',
                    meet: 'meet.google.com/taponlink',
                    skype: '',
                    webex: 'webex.com/meet/taponlink',
                    venmo: 'username',
                    paypal: 'username',
                    cashapp: '$username',
                    zelle: '',
                    youtube: 'youtu.be/taponlink',
                    vimeo: 'vimeo.com/taponlink',
                    twitch: 'twitch.tv/taponlink',
                    spotify: 'open.spotify.com/album/taponlink',
                    applemusic: 'music.apple.com/album/taponlink',
                    soundcloud: 'soundcloud.com/taponlink',
                    behance: 'behance.net/taponlink',
                    dribbble: 'dribbble.com/taponlink',
                    psn: '',
                    xboxlive: '',
                    nintendo: '',
                    github: 'username',
                    calendly: 'calendly.com/taponlink',
                    pdf: '',
                    patreon: 'patreon.com/taponlink',
                    bookings: 'outlook.office365.com/owa/calendar/taponlink/bookings',
                    note: '',
                    yelp: 'yelp.com/biz/taponlink',
                    address: '',
                    importantdate: ''
                    // Add more as needed
                };

                // Define the validation message for required fields
                var validationMessage = "This field is required.";

                // Create a new social input field with unique placeholders
                var newField = `
                    <div class="add_social_field mb-3 bg-white border-light p-3 shadow-sm">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center">
                                <div class="sort_bar mr-3">
                                    <img src="{{ asset('assets/images/icons/sort.svg') }}" alt="Sort">
                                </div>
                                <div class="social_name">${socialName}</div>
                            </div>
                            <div class="close">
                                <button type="button" class="remove border-0 bg-transparent" onclick="removeSocialField(this)">
                                    <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Remove">
                                </button>
                            </div>
                        </div>
                        <div class="input-form">
                            <!-- Input field for the social link -->
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-right-0">
                                        <i class="${iconClass}"></i>
                                    </span>
                                    <input type="text" name="${socialType}" class="form-control" placeholder="${placeholderText[socialType]}" required>
                                    <div class="invalid-feedback">${validationMessage}</div>
                                </div>
                            </div>
                            <!-- Optional display text or label for the social media field -->
                            <div class="form-group m-0">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-right-0" data-toggle="tooltip" data-placement="top" title="This is the text that appears on the card">
                                        <img src="{{ asset('assets/images/icons/info.svg') }}" alt="info">
                                    </span>
                                    <input type="text" name="${socialType}_display" class="form-control" placeholder="Display Text">
                                </div>
                            </div>
                        </div>
                    </div>`;

                // Append the new field to the container
                $('#sortable').append(newField);
            });
        });

        // Function to remove social fields
        function removeSocialField(button) {
            $(button).closest('.add_social_field').remove();
        }
    </script>
@endpush
