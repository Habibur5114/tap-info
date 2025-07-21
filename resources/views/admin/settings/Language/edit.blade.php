<form action="{{ route('admin.settings.language.update', $language->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="name" class="form-label">Language Name</label>
        <input type="text" name="name" id="name" value="{{ $language->name }}" class="form-control"
            placeholder="Language name" required>
    </div>
    <div class="form-group">
        <label for="code" class="form-label">Language Code</label>
        <input type="text" name="code" id="code" value="{{ $language->iso_code }}" class="form-control"
            placeholder="Language Code" readonly>
    </div>
    <div class="form-group">
        <label for="direction" class="form-label">Direction</label>
        <select name="direction" id="direction" class="form-control">
            <option value="" class="d-none">--Select Direction--</option>
            <option value="ltr" {{ $language->direction == 'ltr' ? 'selected' : '' }}>ltr</option>
            <option value="rtl" {{ $language->direction == 'rtl' ? 'selected' : '' }}>rtl</option>
        </select>
    </div>
    <div class="form-group">
        <label for="icon" class="form-label">{{__('main.flag')}} <span class="text-danger">(recommend size: 50*50)</span></label>
        <input type="file" name="icon" id="icon" class="form-control"
            placeholder="{{__('main.flag')}}" accept="image/*">
            <img src="{{asset($language->icon)}}" alt="" class="img-fluid pt-3" height="80" width="80">
    </div>
    <div>
    </div>
    <div class="form-group float-right">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>
