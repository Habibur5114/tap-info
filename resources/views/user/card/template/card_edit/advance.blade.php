<style>
    .colour_btn {
        width: 200px !important;
        height: 35px !important;
    }

    /* The switch - the box around the slider */
    .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }

    /* Hide default HTML checkbox */
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    /* The slider */
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked+.slider {
        background-color: #2196F3;
    }

    input:focus+.slider {
        box-shadow: 0 0 1px #2196F3;
    }

    input:checked+.slider:before {
        transform: translateX(26px);
    }

    /* Optional: Add label text */
    .switch-container {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Small switch container */
    .switch {
        position: relative;
        display: inline-block;
        width: 36px;
        /* Reduced from original */
        height: 18px;
        /* Reduced from original */
    }

    /* Hide default HTML checkbox */
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    /* The slider */
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 18px;
        /* Half of height */
    }

    /* The circle inside the slider */
    .slider:before {
        position: absolute;
        content: "";
        height: 14px;
        /* Slightly smaller than container height */
        width: 14px;
        left: 2px;
        /* Adjusted for smaller size */
        bottom: 2px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    /* Checked state */
    input:checked+.slider {
        background-color: #2196F3;
    }

    /* Focus state */
    input:focus+.slider {
        box-shadow: 0 0 1px #2196F3;
    }

    /* Move the circle when checked */
    input:checked+.slider:before {
        transform: translateX(18px);
        /* Matches width minus circle width minus left/right spacing */
    }

    /* Container for switch and label */
    .switch-container {
        display: flex;
        align-items: center;
        gap: 8px;
        font-family: Arial, sans-serif;
        font-size: 14px;
    }
</style>
@php
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    function generateTimeOptions($selectedValue = null)
    {
        $periods = ['AM', 'PM'];
        $nextDayOptions = ['', ' (Next Day)'];

        foreach ($nextDayOptions as $nextDay) {
            foreach ($periods as $period) {
                for ($h = 0; $h < 12; $h++) {
                    $hour = $h == 0 ? 12 : $h;
                    for ($m = 0; $m < 60; $m += 15) {
                        $time = sprintf('%02d:%02d %s%s', $hour, $m, $period, $nextDay);
                        $selected = $time === $selectedValue ? 'selected' : '';
                        echo "<option value=\"$time\" $selected>$time</option>";
                    }
                }
            }
        }
    }
@endphp

<div class="p-4 mb-3">
    <div class="card shadow">
        <div class="container mt-2">
            <h4>{{__('main.qr_settings')}}</h4>
            <form action="{{ route('user.card.qr_update', $card->url_alias) }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">{{__('main.qr_code_color')}}</label>
                        <div class="input-group custome_color">
                            <label class="input-group-text p-0 border-0 border-right-0" for="brand_color">
                                <input class="colour_btn" id="brand_color" name="qr_color" type="color"
                                    value="{{ @$card->vcardQr->color ?? '#000000' }}" tabindex=""
                                    placeholder="Brand color" required>
                            </label>
                            {{-- <input class="form-control border-left-0" id="brand_color_code" type="hidden" value=""
                                disabled> --}}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{__('main.qr_background_color')}}</label>
                        <div class="input-group custome_color">
                            <label class="input-group-text p-0 border-0 border-right-0" for="brand_color">
                                <input class="colour_btn" id="brand_color" name="bg_color" type="color"
                                    value="{{ @$card->vcardQr->bg_color ?? '#ffffff' }}" tabindex=""
                                    placeholder="Brand color" required>
                            </label>
                            {{-- <input class="form-control border-left-0" id="brand_color_code" type="hidden" value=""
                                disabled> --}}
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-md-4">
                        <label class="form-label">{{__('main.select_style')}}</label>
                        <div class="input-group">
                            <select class="form-control" name="style" id="">
                                <option value="square" {{ @$card->vcardQr->style == 'square' ? 'selected' : '' }}>square
                                </option>
                                <option value="dot" {{ @$card->vcardQr->style == 'dot' ? 'selected' : '' }}>dot
                                </option>
                                <option value="round" {{ @$card->vcardQr->style == 'round' ? 'selected' : '' }}>round
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{__('main.select_eye_style')}}</label>
                        <div class="input-group">
                            <select class="form-control" name="eye_style" id="">
                                <option value="square" {{ @$card->vcardQr->eye_style == 'square' ? 'selected' : '' }}>
                                    square
                                </option>
                                <option value="circle" {{ @$card->vcardQr->eye_style == 'circle' ? 'selected' : '' }}>
                                    circle
                                </option>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="py-3 justify-content-start d-flex z-3">
                    <button type="submit" class="btn btn-primary mr-4">{{__('main.save')}}</button>
                    <a href="{{ route('user.card.index') }}" type="button" class="btn btn-light">{{__('main.discard')}}</a>
                </div>
            </form>
        </div>
    </div>

</div>
{{-- <div class="p-4 mb-3">
    <div class="card">
        <div class="container my-2">
            <form action="#" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="switch-container">
                            <label class="switch">
                                <input type="checkbox">
                                <span class="slider"></span>
                            </label>
                            <p class="mt-2">Enable Product Store</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="switch-container">
                            <label class="switch">
                                <input type="checkbox">
                                <span class="slider"></span>
                            </label>
                            <p class="mt-2">Enable Affiliation</p>
                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>

</div> --}}
<div class="p-4 mb-3">
    <div class="card shadow">
        <div class="container mt-2">
            <form action="{{ route('user.card.business-hour.update', $card->url_alias) }}" method="post">
                @csrf
                <div class="row justify-content-between">
                    <h4>{{__('main.business_hours')}}</h4>
                    <div class="col-md-3">
                        <div class="switch-container text-end">
                            <label class="switch">
                                <input type="hidden" name="is_active_business" value="0">
                                <input type="checkbox" name="is_active_business" value="1"
                                    @if (isset($card->businessHour) && $card->businessHour->is_active) checked @endif>
                                <span class="slider"></span>
                            </label>
                            <p class="mt-2">{{__('main.enable_business_hours')}}</p>
                        </div>
                    </div>
                </div>
                @foreach ($days as $index => $day)
                    @php
                        $dayLower = strtolower($day);
                        $dayStatus = isset($card->businessHour) ? $card->businessHour->{$dayLower . '_status'} : 0;
                        $dayStart = isset($card->businessHour) ? $card->businessHour->{$dayLower . '_start'} : null;
                        $dayEnd = isset($card->businessHour) ? $card->businessHour->{$dayLower . '_end'} : null;
                    @endphp
                    <div class="row mb-3 align-items-center">
                        <!-- Day Checkbox -->
                        <div class="col-md-2 col-sm-4">
                            <div class="form-check">
                                <input class="form-check-input feature day-checkbox" type="checkbox"
                                    value="{{ $day }}" name="days[]" id="day{{ $day }}"
                                    @if ($dayStatus) checked @endif>
                                <label class="form-check-label" for="day{{ $day }}">
                                    {{ strtoupper($day) }}
                                </label>
                            </div>
                        </div>

                        <!-- Time Selects -->
                        <div id="timeContainer{{ $day }}"
                            style="display: {{ $dayStatus ? 'block' : 'none' }};">
                            <div class="col-md-10 col-sm-8 d-flex align-items-center">
                                <div class="me-2" style="min-width: 150px;">
                                    <select class="form-select form-control" name="startTime[{{ $day }}]"
                                        data-control="select2">
                                        {{ generateTimeOptions($dayStart, $day, 'start') }}
                                    </select>
                                </div>
                                <span class="px-2">To</span>
                                <div style="min-width: 150px;">
                                    <select class="form-select form-control" name="endTime[{{ $day }}]"
                                        data-control="select2">
                                        {{ generateTimeOptions($dayEnd, $day, 'end') }}
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="py-3 justify-content-start d-flex z-3">
                    <button type="submit" class="btn btn-primary mr-4">{{ __('main.save') }}</button>
                    <a href="{{ route('user.card.index') }}" type="button"
                        class="btn btn-light">{{ __('main.discard') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="p-4 mt-5">
    <div class="card shadow">
        <div class="container mt-2">
            <h4>{{ __('main.seo_settings') }}</h4>
            <form action="{{ route('user.card.seo.update', $card->url_alias) }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-lg-6 mb-3">
                        <label for="Site title" class="form-label">{{ __('main.meta_title') }}:</label>
                        <input class="form-control" placeholder="Enter Site Title" name="meta_title"
                            value="{{ @$card->meta_title }}" type="text">
                    </div>
                    {{-- <div class="col-lg-6 mb-7">
                    <label for="Home title" class="form-label">Home Title:</label>
                    <input class="form-control" placeholder="Enter Home Title" name="home_title" type="text">
                </div> --}}
                    <div class="col-lg-6 mb-3">
                        <label for="Meta keyword" class="form-label">{{ __('main.meta_keyword') }}:</label>
                        <input class="form-control" placeholder="Enter Meta Keyword" name="meta_keyword"
                            value="{{ @$card->meta_keyword }}" type="text">
                    </div>
                    <div class="col-lg-12 mb-3">
                        <label for="Meta Description" class="form-label">{{ __('main.meta_description') }}:</label>
                        <textarea class="form-control" placeholder="Enter Meta Description" name="meta_description" cols="50"
                            rows="3">{{ @$card->meta_description }}</textarea>
                    </div>
                    <div class="col-lg-12 mb-7">
                        <label for="Google Analytics" class="form-label">{{ __('main.google_analytics') }}:</label>
                        <textarea class="form-control" placeholder="Google Analytics Code" name="google_analytics" cols="50"
                            rows="10">{{ @$card->google_analytics }}</textarea>
                    </div>

                </div>
                <div class="py-3 justify-content-start d-flex z-3">
                    <button type="submit" class="btn btn-primary mr-4">{{ __('main.save') }}</button>
                    <a href="{{ route('user.card.index') }}" type="button"
                        class="btn btn-light">{{ __('main.discard') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize - hide all time containers first
        $('[id^="timeContainer"]').hide();

        // Show containers for pre-checked checkboxes
        $('.day-checkbox:checked').each(function() {
            const index = this.id.replace('day', '');
            $('#timeContainer' + index).show();
        });

        // Handle checkbox change events
        $('.day-checkbox').change(function() {
            const index = this.id.replace('day', '');
            if ($(this).is(':checked')) {
                $('#timeContainer' + index).show();
            } else {
                $('#timeContainer' + index).hide();
                // Optional: Clear the time selects when hidden
                $('#timeContainer' + index).find('select').val('');
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Initialize - hide/show time containers based on checkbox state
        $('.day-checkbox').each(function() {
            const index = this.id.replace('day', '');
            if ($(this).is(':checked')) {
                $('#timeContainer' + index).show();
            } else {
                $('#timeContainer' + index).hide();
            }
        });

        // Handle checkbox change events
        $('.day-checkbox').change(function() {
            const index = this.id.replace('day', '');
            if ($(this).is(':checked')) {
                $('#timeContainer' + index).show();
            } else {
                $('#timeContainer' + index).hide();
                // Optional: Clear the time selects when hidden
                $('#timeContainer' + index).find('select').val('');
            }
        });

        // Toggle all day checkboxes when business hours is disabled
        $('input[name="is_active_business"]').change(function() {
            if (!$(this).is(':checked')) {
                $('.day-checkbox').prop('checked', false).trigger('change');
            }
        });
    });
</script>
