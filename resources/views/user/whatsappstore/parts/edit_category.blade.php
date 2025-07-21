
<div class="container-fluid pt-3">
    <div class="container-fluid">
        {{-- {{ $whatsappstore }} --}}
        {{-- Success Alert --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">

            <!-- Sidebar -->
            @include('user.whatsappstore.parts.sidebar')

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4">

                <!-- Bootstrap 5 CSS -->
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

                <div class="container py-4">

    <form action="{{ route('user.whatsappstore.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Icon</label><br>
            @if($category->img)
                <img src="{{ asset($category->img) }}" style="width: 80px;">
            @else
                <p class="text-muted">No image uploaded</p>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Replace Icon (optional)</label>
            <input type="file" name="img" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="" class="btn btn-secondary">Back</a>
    </form>
                </div>

                <!-- Bootstrap JS -->
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
                <!-- Bootstrap Icons -->
                <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
                    rel="stylesheet" />


            </div>

        </div>
    </div>
</div>
