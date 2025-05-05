<style>
    .colour_btn {
        width: 200px !important;
        height: 35px !important;
    }
</style>
<div class="p-4 mb-3">
    <h4>Qr Settings</h4>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Qr Code Color</label>
                <div class="input-group custome_color">
                    <label class="input-group-text p-0 border-0 border-right-0" for="brand_color">
                        <input class="colour_btn" id="brand_color" name="qr_color" type="color"
                            value="{{ $card->vcardQr->color ?? '#000000' }}" tabindex="" placeholder="Brand color"
                            required>
                    </label>
                    {{-- <input class="form-control border-left-0" id="brand_color_code" type="hidden" value=""
                        disabled> --}}
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Qr Code Color</label>
                <div class="input-group custome_color">
                    <label class="input-group-text p-0 border-0 border-right-0" for="brand_color">
                        <input class="colour_btn" id="brand_color" name="bg_color" type="color"
                            value="{{ $card->vcardQr->bg_color ?? '#ffffff' }}" tabindex="" placeholder="Brand color"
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
    </div>

</div>
<div class="p-4 mt-5">
    <h4>SEO Settings</h4>
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-3">
                <label for="Site title" class="form-label">Meta Title:</label>
                <input class="form-control" placeholder="Enter Site Title" name="meta_title" value="{{$card->meta_title}}" type="text">
            </div>
            {{-- <div class="col-lg-6 mb-7">
                <label for="Home title" class="form-label">Home Title:</label>
                <input class="form-control" placeholder="Enter Home Title" name="home_title" type="text">
            </div> --}}
            <div class="col-lg-6 mb-3">
                <label for="Meta keyword" class="form-label">Meta Keyword:</label>
                <input class="form-control" placeholder="Enter Meta Keyword" name="meta_keyword" value="{{$card->meta_keyword}}" type="text">
            </div>
            <div class="col-lg-12 mb-3">
                <label for="Meta Description" class="form-label">Meta Description:</label>
                <textarea class="form-control" placeholder="Enter Meta Description" name="meta_description" cols="50"
                    rows="3">{{$card->meta_description}}</textarea>
            </div>
            <div class="col-lg-12 mb-7">
                <label for="Google Analytics" class="form-label">Google Analytics:</label>
                <textarea class="form-control" placeholder="Google Analytics Code" name="google_analytics" cols="50"
                    rows="10">{{$card->google_analytics}}</textarea>
            </div>

        </div>






    </div>
</div>
