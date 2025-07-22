<div class="container-fluid pt-3">
    <div class="container-fluid">

        {{-- Success Alert --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            @include('user.whatsappstore.parts.sidebar')

            <div class="col-md-9 col-lg-10 p-4">
                <div class="container py-5">
                    <form method="POST" action="{{ route('user.whatsappstore.product.update', $product->id) }}"
                        enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="whatsapp_store_id" value="{{ $product->whatsapp_store_id }}">

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Name<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" value="{{ $product->name }}"
                                    required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Net Price</label>
                                <input type="text" class="form-control" name="net_price"
                                    value="{{ $product->net_price }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Selling Price<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="selling_price"
                                    value="{{ $product->selling_price }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Category<span class="text-danger">*</span></label>
                                <select class="form-select" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Currency<span class="text-danger">*</span></label>
                                <select class="form-select" name="currency" required>
                                    <option value="">Select Currency</option>
                                    <option value="BDT" {{ $product->currency == 'BDT' ? 'selected' : '' }}>৳ BDT
                                    </option>
                                    <option value="USD" {{ $product->currency == 'USD' ? 'selected' : '' }}>$ USD
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Total Stock<span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="total_stock"
                                    value="{{ $product->total_stock }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Available Stock</label>
                                <input type="number" class="form-control" name="available_stock"
                                    value="{{ $product->available_stock }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description<span class="text-danger">*</span></label>
                            <textarea class="form-control" name="description" rows="4" required>{{ $product->description }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Product Image</label>
                            <input type="file" class="form-control" name="product_image" accept="image/*">
                            @if ($product->product_image)
                                <img src="{{ asset($product->product_image) }}" alt="Product Image" class="mt-2"
                                    height="80">
                            @endif
                            <small class="text-muted d-block mt-1">Supported formats: .png, .jpg, .jpeg</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-success">Update</button>
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>

                </div>

                <!-- Bootstrap CSS & JS (if not already included in layout) -->
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

            </div>
        </div>
    </div>
</div>

<!-- View Category Script -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const viewCategoryModalEl = document.getElementById('viewCategoryModal');
        const viewCategoryModal = new bootstrap.Modal(viewCategoryModalEl);

        document.querySelectorAll('.view-category').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');

                fetch(`/user/whatsappstore/category/show/${id}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('viewCategoryImg').src = data.img;
                        document.getElementById('viewCategoryName').innerText = 'Name : ' +
                            data.name;
                        viewCategoryModal.show();
                    });
            });
        });
    });
</script>
