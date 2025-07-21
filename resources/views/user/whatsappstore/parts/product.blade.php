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

                    <!-- Trigger Button -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold">Product List</h3>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newProductModal">
                            + New Product
                        </button>
                    </div>

                    <!-- Product Table (Optional) -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Category</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products ?? [] as $product)
                                    <tr>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->selling_price }}</td>
                                        <td>{{ $product->total_stock }}</td>
                                        <td>{{ $product->category_name ?? 'N/A' }}</td>
                                        <td>
                                            <a href="{{ route('user.whatsappstore.product.edit', $product->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                Edit
                                            </a>
                                          <form action="{{ route('user.whatsappstore.product.delete', $product->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure to delete this product?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
</form>

                                        </td>
                                    </tr>
                                @endforeach
                                @if (empty($products) || count($products) == 0)
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No products found.</td>
                                    </tr>
                                @endif

                            </tbody>
                        </table>
                    </div>

                    <!-- New Product Modal -->
                    <div class="modal fade" id="newProductModal" tabindex="-1" aria-labelledby="newProductLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered">
                            <div class="modal-content p-4">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h5 class="modal-title fw-semibold" id="newProductLabel">New Product</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>

                                <form method="POST" action="{{ route('user.whatsappstore.product.store') }}"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <input type="hidden" value="{{ $WhatsappStoreID }}" name="whatsapp_store_id">
                                    <!-- Row 1 -->
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Name<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="name" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Net Price</label>
                                            <input type="text" class="form-control" name="net_price">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Selling Price<span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="selling_price" required>
                                        </div>
                                    </div>

                                    <!-- Row 2 -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Category<span class="text-danger">*</span></label>
                                            <select class="form-select" name="category_id" required>
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->cat_id }}">{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Currency<span class="text-danger">*</span></label>
                                            <select class="form-select" name="currency" required>
                                                <option value="">Select Currency</option>
                                                <option value="BDT">৳ BDT</option>
                                                <option value="USD">$ USD</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Row 3 -->
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Total Stock<span
                                                    class="text-danger">*</span></label>
                                            <input type="number" class="form-control" name="total_stock" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Available Stock</label>
                                            <input type="number" class="form-control" name="available_stock">
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class="mb-3">
                                        <label class="form-label">Description<span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="description" rows="4" required></textarea>
                                    </div>

                                    <!-- Image -->
                                    <div class="mb-4">
                                        <label class="form-label">Product Image<span
                                                class="text-danger">*</span></label>
                                        <input type="file" class="form-control" name="product_image"
                                            accept="image/*" required>
                                        <small class="text-muted d-block mt-1">Supported formats: .png, .jpg,
                                            .jpeg</small>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Discard</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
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
