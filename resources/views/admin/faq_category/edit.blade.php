<form action="{{ route('admin.faq-category.update',$category->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="name" class="form-label">{{__('main.category_name')}}</label>
        <input type="text" name="name" id="name" value="{{ $category->name }}" class="form-control" placeholder="Category name"
            required>
    </div>
    <div class="form-group">
        <label for="order_number" class="form-label">{{__('main.order_number')}}</label>
        <input type="number" name="order_number" id="order_number" value="{{ $category->order_number }}" class="form-control" placeholder="Order Number"
            required>
    </div>
    <div class="form-group">
        <label for="status" class="form-label">{{__('main.order_number')}}</label>
        <select name="status" id="status" class="form-control">
            <option value="1" {{ $category->status == 1 ? "selected" : "" }}>{{__('main.published')}}</option>
            <option value="0" {{ $category->status == 0 ? "selected" : "" }}>{{__('main.unpublished')}}</option>
        </select>
    </div>
    <div class="form-group float-right mb-0">
        <button type="button" class="btn btn-danger" data-dismiss="modal">{{__('main.cancel')}}</button>
        <button type="submit" class="btn btn-success">{{__('main.update')}}</button>
    </div>
</form>
