<form action="{{ route('admin.blog-category.update',$blog_category->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="name" class="form-label">{{ __('main.category_name') }}</label>
        <input type="text" name="name" id="name" value="{{ $blog_category->name }}" class="form-control" placeholder="Category name"
            required>
    </div>
    <div class="form-group">
        <label for="order_number" class="form-label">{{ __('main.order_number') }}</label>
        <input type="number" name="order_number" id="order_number" value="{{ $blog_category->order_number }}" class="form-control" placeholder="{{ __('main.order_number') }}"
            required>
    </div>
    <div class="form-group">
        <label for="status" class="form-label">{{ __('main.status') }}</label>
        <select name="status" id="status" class="form-control">
            <option value="1" {{ $blog_category->status == 1? "selected" : "" }}>{{ __('main.published') }}</option>
            <option value="0" {{ $blog_category->status == 0? "selected" : "" }}>{{ __('main.unpublished') }}</option>
        </select>
    </div>
    <div class="form-group float-right">
        <button type="button" class="btn btn-danger" data-dismiss="modal">{{ __('main.cancel') }}</button>
        <button type="submit" class="btn btn-primary">{{ __('main.update') }}</button>
    </div>
</form>
