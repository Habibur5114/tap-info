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
                <div class="col-lg-5 col-xl-4 d-none d-lg-block">
                    @include('user.card.template.card.card_preview')
                </div>
                {{-- --------------------- Card Form---------------------- --}}
                <div class="col-lg-7 col-xl-8">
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
                            <div class="card_fixed_btn bg-white p-3 justify-content-end d-flex">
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
    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Crop the image</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="img-container">
                        <img id="image" src="https://avatars0.githubusercontent.com/u/3456749">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="crop">Crop</button>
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
            $('.custom_file').on('click', function () {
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
@endpush
