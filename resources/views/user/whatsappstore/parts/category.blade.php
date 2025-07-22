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
                <div class="container py-4">

                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <input type="text" class="form-control w-25" placeholder="🔍 Search" />
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                            New Product Category
                        </button>
                    </div>

                    <!-- Category Table -->
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ICON</th>
                                    <th>NAME</th>
                                    <th>PRODUCT COUNT</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $category)
                                    <tr class="{{ $loop->even ? 'table-light' : '' }}">
                                        <td>
                                            <img src="{{ $category->img && file_exists(public_path($category->img)) ? asset($category->img) : asset('uploads/default-icon.png') }}"
                                                style="width: 40px;" alt="Category Icon" />
                                        </td>
                                        <td>{{ $category->name }}</td>
                                        <td>
                                            <span class="badge bg-primary">0</span>
                                        </td>
                                        <td>
                                            <!-- View -->
                                            <a href="javascript:void(0);" class="text-decoration-none text-primary me-2 view-category"
                                               data-id="{{ $category->cat_id }}">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <!-- Edit -->
                                            <a href="{{ route('user.whatsappstore.category.edit', $category->cat_id) }}" class="text-decoration-none text-primary me-2">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <!-- Delete -->
                                            <form action="{{ route('user.whatsappstore.category.delete', $category->cat_id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0 m-0 align-baseline">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No categories found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- View Category Modal -->
                    <div class="modal fade" id="viewCategoryModal" tabindex="-1" aria-labelledby="viewCategoryModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="viewCategoryModalLabel">Category Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <h6>Image :</h6>
                                    <img id="viewCategoryImg" src="" alt="Category Icon" style="width: 80px;" class="mb-3">
                                    <h6 id="viewCategoryName" class="mt-3"></h6>
                                    <h6 id="viewTotalProduct" class="mt-3"></h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add New Category Modal -->
                    <div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form class="modal-content" method="POST" action="{{ route('user.whatsappstore.category-store') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="whatsapp_store_id" value="{{ $WhatsappStoreID }}">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="categoryModalLabel">Add New Category</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Category Name</label>
                                        <input type="text" name="name" class="form-control" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Category Icon</label>
                                        <input type="file" name="img" accept="image/*" class="form-control" required />
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Save Category</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>

                <!-- Bootstrap JS + Icons -->
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
            </div>
        </div>
    </div>
</div>

<!-- View Category Script -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const viewCategoryModalEl = document.getElementById('viewCategoryModal');
        const viewCategoryModal = new bootstrap.Modal(viewCategoryModalEl);

        document.querySelectorAll('.view-category').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');

                fetch(`/user/whatsappstore/category/show/${id}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('viewCategoryImg').src = data.img;
                        document.getElementById('viewCategoryName').innerText = 'Name : ' + data.name;
                        document.getElementById('viewTotalProduct').innerText = 'Total Product : ' + data.product_count;
                        // product_count
                        viewCategoryModal.show();
                    });
            });
        });
    });
</script>
