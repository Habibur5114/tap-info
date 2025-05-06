<style>
    .colour_btn {
        width: 200px !important;
        height: 35px !important;
    }
</style>
@php
    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    function generateTimeOptions()
    {
        $periods = ['AM', 'PM'];
        $nextDayOptions = ['', ' (Next Day)'];

        foreach ($nextDayOptions as $nextDay) {
            foreach ($periods as $period) {
                for ($h = 0; $h < 12; $h++) {
                    $hour = $h == 0 ? 12 : $h;
                    for ($m = 0; $m < 60; $m += 15) {
                        $time = sprintf('%02d:%02d %s%s', $hour, $m, $period, $nextDay);
                        echo "<option value=\"$time\">$time</option>";
                    }
                }
            }
        }
    }
@endphp
<div class="p-4 mb-3">
    <div class="card shadow">
        <div class="container mt-2">
            <h4>Qr Settings</h4>
            <form action="{{ route('user.card.qr_update', $card->url_alias) }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Qr Code Color</label>
                        <div class="input-group custome_color">
                            <label class="input-group-text p-0 border-0 border-right-0" for="brand_color">
                                <input class="colour_btn" id="brand_color" name="qr_color" type="color"
                                    value="{{ @$card->vcardQr->color ?? '#000000' }}" tabindex="" placeholder="Brand color"
                                    required>
                            </label>
                            {{-- <input class="form-control border-left-0" id="brand_color_code" type="hidden" value=""
                                disabled> --}}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Qr Background Color</label>
                        <div class="input-group custome_color">
                            <label class="input-group-text p-0 border-0 border-right-0" for="brand_color">
                                <input class="colour_btn" id="brand_color" name="bg_color" type="color"
                                    value="{{ @$card->vcardQr->bg_color ?? '#ffffff' }}" tabindex="" placeholder="Brand color"
                                    required>
                            </label>
                            {{-- <input class="form-control border-left-0" id="brand_color_code" type="hidden" value=""
                                disabled> --}}
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-md-4">
                        <label class="form-label">Select Style</label>
                        <div class="input-group">
                            <select class="form-control" name="style" id="">
                                <option value="square" {{ @$card->vcardQr->style == 'square' ? 'selected' : '' }}>square
                                </option>
                                <option value="dot" {{ @$card->vcardQr->style == 'dot' ? 'selected' : '' }}>dot</option>
                                <option value="round" {{ @$card->vcardQr->style == 'round' ? 'selected' : '' }}>round</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Select Eye Style</label>
                        <div class="input-group">
                            <select class="form-control" name="eye_style" id="">
                                <option value="square" {{ @$card->vcardQr->eye_style == 'square' ? 'selected' : '' }}>square
                                </option>
                                <option value="circle" {{ @$card->vcardQr->eye_style == 'circle' ? 'selected' : '' }}>circle
                                </option>
                            </select>
                        </div>
                    </div>

                </div>
                <div
                    class="py-3 justify-content-start d-flex z-3">
                    <button type="submit" class="btn btn-primary mr-4">Save</button>
                    <a href="{{route('user.card.index')}}" type="button" class="btn btn-light">Discard</a>
                </div>
            </form>
        </div>
    </div>

</div>
<div class="p-4 mb-3">
    <div class="card shadow">
        <div class="container mt-2">
        <h4>Business Hours</h4>

        @foreach ($days as $index => $day)
            <div class="row mb-3 align-items-center">
                <!-- Day Checkbox -->
                <div class="col-md-2 col-sm-4">
                    <div class="form-check">
                        <input class="form-check-input feature" type="checkbox" value="1" name="days[]"
                            id="day{{ $index }}">
                        <label class="form-check-label" for="day{{ $index }}">
                            {{ strtoupper($day) }}
                        </label>
                    </div>
                </div>

                <!-- Time Selects -->
                <div class="col-md-10 col-sm-8 d-flex align-items-center">
                    <div class="me-2" style="min-width: 150px;">
                        <select class="form-select form-control" name="startTime[{{ $index }}]" data-control="select2">
                            {{ generateTimeOptions() }}
                        </select>
                    </div>
                    <span class="px-2">To</span>
                    <div style="min-width: 150px;">
                        <select class="form-select form-control" name="endTime[{{ $index }}]" data-control="select2">
                            {{ generateTimeOptions() }}
                        </select>
                    </div>
                </div>
            </div>
        @endforeach
        <div
            class="py-3 justify-content-start d-flex z-3">
            <button type="submit" class="btn btn-primary mr-4">Save</button>
            <a href="{{route('user.card.index')}}" type="button" class="btn btn-light">Discard</a>
        </div>
     </div>
    </div>

</div>
<div class="p-4 mt-5">
    <div class="card shadow">
        <div class="container mt-2">
        <h4>SEO Settings</h4>
        <form action="{{ route('user.card.seo.update', $card->url_alias) }}" method="post">
            @csrf
            <div class="row">
                <div class="col-lg-6 mb-3">
                    <label for="Site title" class="form-label">Meta Title:</label>
                    <input class="form-control" placeholder="Enter Site Title" name="meta_title"
                        value="{{ @$card->meta_title }}" type="text">
                </div>
                {{-- <div class="col-lg-6 mb-7">
                    <label for="Home title" class="form-label">Home Title:</label>
                    <input class="form-control" placeholder="Enter Home Title" name="home_title" type="text">
                </div> --}}
                <div class="col-lg-6 mb-3">
                    <label for="Meta keyword" class="form-label">Meta Keyword:</label>
                    <input class="form-control" placeholder="Enter Meta Keyword" name="meta_keyword"
                        value="{{ @$card->meta_keyword }}" type="text">
                </div>
                <div class="col-lg-12 mb-3">
                    <label for="Meta Description" class="form-label">Meta Description:</label>
                    <textarea class="form-control" placeholder="Enter Meta Description" name="meta_description" cols="50"
                        rows="3">{{ @$card->meta_description }}</textarea>
                </div>
                <div class="col-lg-12 mb-7">
                    <label for="Google Analytics" class="form-label">Google Analytics:</label>
                    <textarea class="form-control" placeholder="Google Analytics Code" name="google_analytics" cols="50"
                        rows="10">{{ @$card->google_analytics }}</textarea>
                </div>

            </div>
            <div
            class="py-3 justify-content-start d-flex z-3">
                <button type="submit" class="btn btn-primary mr-4">Save</button>
                <a href="{{route('user.card.index')}}" type="button" class="btn btn-light">Discard</a>
            </div>
        </form>
    </div>
   </div>
</div>
