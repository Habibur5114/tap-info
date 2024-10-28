@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')

@push('style')
    <style>
        body {
            overflow: hidden;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.create_card') }}</li>
@endsection

@section('content')
    <div class="content p-0">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
                <div class="col-md-4">
                    Card Preview
                </div>
                <div class="col-md-8">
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
                                            <div class="card_infomation">
                                                {{-- name field --}}
                                                <div class="form-group mb-2 pb-2">
                                                    <label for="name" class="form-label w-100">Name</label>
                                                    <div class="mb-2">
                                                        <small class="info_badge">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                height="16" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="lucide lucide-info mr-1">
                                                                <circle cx="12" cy="12" r="10" />
                                                                <path d="M12 16v-4" />
                                                                <path d="M12 8h.01" />
                                                            </svg>
                                                            This field does not appear on the card.
                                                        </small>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-xl-6">
                                                            <input type="text" name="name" id="name"
                                                                class="form-control" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="divider">

                                                {{-- Design  --}}
                                                <div class="pt-4">
                                                    <h5 class="heading">Design</h5>

                                                </div>

                                                <hr class="divider">
                                                {{-- profile and cover photo --}}
                                                <div class="pt-4">
                                                    <h5 class="heading">Add images</h5>
                                                    <div class="input_file">
                                                        <div class="form-group">
                                                            <label class="custom_file text-center m-0" for="profile_image">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="28"
                                                                    height="28" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="lucide lucide-plus">
                                                                    <path d="M5 12h14" />
                                                                    <path d="M12 5v14" />
                                                                </svg> <br>
                                                                <span>Profile Picture</span>
                                                            </label>
                                                            <input type="file" name="profile_image"
                                                                class="form-control" id="profile_image"
                                                                style="display: none;">
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="custom_file text-center m-0" for="cover_photo">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="25"
                                                                    height="25" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="lucide lucide-plus">
                                                                    <path d="M5 12h14" />
                                                                    <path d="M12 5v14" />
                                                                </svg> <br>
                                                                <span>Cover Photo</span>
                                                            </label>
                                                            <input type="file" name="cover_photo" class="form-control"
                                                                id="cover_photo" style="display: none;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="divider">
                                                {{-- color --}}
                                                <div class="color pt-4 mb-4">
                                                    <div class="form-group">
                                                        <h5 class="heading">Color</h5>
                                                        <div class="d-sm-flex align-items-center align-items-center">
                                                            <div class="mb-2 mb-sm-0 mr-0 mr-sm-2">
                                                                <div class="color_lists d-inline align-items-center">
                                                                    <div class="form-check d-inline">
                                                                        <button class="custom_color border-0 rounded-pill"
                                                                            type="button" data-toggle="collapse"
                                                                            data-target="#collapseExample"
                                                                            aria-expanded="false"
                                                                            aria-controls="collapseExample"></button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="color_lists d-inline align-items-center">
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_1">
                                                                    <label class="form-check-label color_1" for="color_1"
                                                                        value="#8f60DE"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_2">
                                                                    <label class="form-check-label color_2" for="color_2"
                                                                        value="#3A59AE"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_3">
                                                                    <label class="form-check-label color_3" for="color_3"
                                                                        value="#628AF8"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_4">
                                                                    <label class="form-check-label color_4" for="color_4"
                                                                        value="#6DD3C7"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_5">
                                                                    <label class="form-check-label color_5" for="color_5"
                                                                        value="#3BB55D"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_6">
                                                                    <label class="form-check-label color_6" for="color_6"
                                                                        value="#FFC631"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_7">
                                                                    <label class="form-check-label color_7" for="color_7"
                                                                        value="#FF8C39"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_8">
                                                                    <label class="form-check-label color_8" for="color_8"
                                                                        value="#EA3A2E"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_9">
                                                                    <label class="form-check-label color_9" for="color_9"
                                                                        value="#EE85DD"></label>
                                                                </div>
                                                                <div class="form-check d-inline">
                                                                    <input class="form-check-input" type="radio"
                                                                        name="color" id="color_10">
                                                                    <label class="form-check-label color_10"
                                                                        for="color_10" value="#4A4A4A"></label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="collapse base_colors" id="collapseExample">
                                                            <div class="row pt-3">
                                                                <div class="col-sm-6 col-xl-3">
                                                                    <label for="" class="form-label">
                                                                        Primary Color
                                                                        <span class="tooltip_custom" data-toggle="tooltip"
                                                                            data-placement="top"
                                                                            title="Card design, field icons, hashtags, @mentions">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="16" height="16"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="#909090" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                class="lucide lucide-info">
                                                                                <circle cx="12" cy="12"
                                                                                    r="10" />
                                                                                <path d="M12 16v-4" />
                                                                                <path d="M12 8h.01" />
                                                                            </svg>
                                                                        </span>
                                                                    </label>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <input type="color" name="primary_color"
                                                                                class="input-group-text p-0"
                                                                                value="">
                                                                        </div>
                                                                        <input type="text" class="form-control"
                                                                            readonly id="colors" value="#fafafa">
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6 col-xl-3">
                                                                    <div class="form-group">
                                                                        <label for="" class="form-label">
                                                                            Primary Accent
                                                                            <span class="tooltip_custom"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Symbols inside icons">
                                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                                    width="16" height="16"
                                                                                    viewBox="0 0 24 24" fill="none"
                                                                                    stroke="#909090" stroke-width="2"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round"
                                                                                    class="lucide lucide-info">
                                                                                    <circle cx="12" cy="12"
                                                                                        r="10" />
                                                                                    <path d="M12 16v-4" />
                                                                                    <path d="M12 8h.01" />
                                                                                </svg>
                                                                            </span>
                                                                        </label>
                                                                        <div class="input-group mb-3">
                                                                            <div class="input-group-prepend">
                                                                                <input type="color"
                                                                                    name="primary_accent"
                                                                                    class="input-group-text p-0"
                                                                                    value="#ffffff">
                                                                            </div>
                                                                            <input type="text" class="form-control"
                                                                                readonly id="colors" value="#ffffff">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm-6 col-xl-3">
                                                                    <label for="" class="form-label">
                                                                        Secondary Color
                                                                        <span class="tooltip_custom" data-toggle="tooltip"
                                                                            data-placement="top"
                                                                            title="Button Backgrounds">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="16" height="16"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="#909090" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                class="lucide lucide-info">
                                                                                <circle cx="12" cy="12"
                                                                                    r="10" />
                                                                                <path d="M12 16v-4" />
                                                                                <path d="M12 8h.01" />
                                                                            </svg>
                                                                        </span>
                                                                    </label>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <input type="color" name="secondary_color"
                                                                                class="input-group-text p-0"
                                                                                value="">
                                                                        </div>
                                                                        <input type="text" class="form-control"
                                                                            readonly id="colors" value="#fafafa">
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6 col-xl-3">
                                                                    <div class="form-group">
                                                                        <label for="" class="form-label">
                                                                            Secondary Accent
                                                                            <span class="tooltip_custom"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Button Text">
                                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                                    width="16" height="16"
                                                                                    viewBox="0 0 24 24" fill="none"
                                                                                    stroke="#909090" stroke-width="2"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round"
                                                                                    class="lucide lucide-info">
                                                                                    <circle cx="12" cy="12"
                                                                                        r="10" />
                                                                                    <path d="M12 16v-4" />
                                                                                    <path d="M12 8h.01" />
                                                                                </svg>
                                                                            </span>
                                                                        </label>
                                                                        <div class="input-group mb-3">
                                                                            <div class="input-group-prepend">
                                                                                <input type="color"
                                                                                    name="secondary_accent"
                                                                                    class="input-group-text p-0"
                                                                                    value="#ffffff">
                                                                            </div>
                                                                            <input type="text" class="form-control"
                                                                                readonly id="colors" value="#ffffff">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <hr class="divider">
                                                {{-- Personal  --}}
                                                <div class="pt-4">
                                                    <h5 class="heading">Personal</h5>
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="prefix" class="form-label">Prefix</label>
                                                                <input type="text" class="form-control"
                                                                    id="prefix">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="firstname" class="form-label">First
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="firstname">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="middlename" class="form-label">Middle
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="middlename">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="lastname" class="form-label">Last Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="lastname">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="suffix" class="form-label">Suffix</label>
                                                                <input type="text" class="form-control"
                                                                    id="suffix">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="accreditations"
                                                                    class="form-label">Accreditations</label>
                                                                <input type="text" class="form-control"
                                                                    id="accreditations">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="preferredname" class="form-label">Preferred
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="preferredname">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="maidenName" class="form-label">Maiden
                                                                    Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="maidenName">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="pronouns" class="form-label">Pronouns</label>
                                                                <input type="text" class="form-control"
                                                                    id="pronouns">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="divider">
                                                {{-- Affiliation --}}
                                                <div class="pt-4">
                                                    <h5 class="heading">Affiliation</h5>
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="company" class="form-label">Company</label>
                                                                <input type="text" class="form-control"
                                                                    id="company">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="department"
                                                                    class="form-label">Department</label>
                                                                <input type="text" class="form-control"
                                                                    id="department">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="pronouns" class="form-label">Title</label>
                                                                <textarea name="pronouns" id="pronouns" cols="30" rows="3" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label for="pronouns" class="form-label">Headline</label>
                                                                <textarea name="pronouns" id="pronouns" cols="30" rows="3" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Social --}}
                                        <div class="tab-pane fade" id="nav-social" role="tabpanel"
                                            aria-labelledby="nav-social-tab">
                                            <div class="">
                                                fsd fsd fsd sdfsd fsdf sdfsd f
                                            </div>
                                        </div>
                                        {{-- Advance --}}
                                        <div class="tab-pane fade" id="nav-advance" role="tabpanel"
                                            aria-labelledby="nav-advance-tab">
                                            <div class="">
                                                fsd fsd fsd sdfsd fsdf sdfsd f
                                            </div>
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
@endsection

@push('script')
    <script>
        // tooltip
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        })

        $(document).ready(function() {
            // hide base color
            $('#collapseExample').on('show.bs.collapse', function() {
                $('input[name="color"]').prop('checked', false);
            });

            $('input[name="color"]').on('change', function() {
                $('#collapseExample').collapse('hide');
            });

            // onchange show color code
            $('.base_colors input[type="color"]').on('input', function() {
                $(this).closest('.input-group').find('input[type="text"]').val($(this).val());
            });

        });
    </script>
@endpush
