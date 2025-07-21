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
                    <form method="POST" action="{{ route('user.whatsappstore.whatsapp-seo.store') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="site_title" class="form-label">Site Title:</label>
                                <input type="text" name="site_title" id="site_title" class="form-control"
                                    placeholder="Enter Site Title"
                                    value="{{ old('site_title', $seo->site_title ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="home_title" class="form-label">Home Title:</label>
                                <input type="text" name="home_title" id="home_title" class="form-control"
                                    placeholder="Enter Home Title"
                                    value="{{ old('home_title', $seo->home_title ?? '') }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="meta_keyword" class="form-label">Meta Keyword:</label>
                                <input type="text" name="meta_keyword" id="meta_keyword" class="form-control"
                                    placeholder="Enter Meta Keyword"
                                    value="{{ old('meta_keyword', $seo->meta_keyword ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="meta_description" class="form-label">Meta Description:</label>
                                <input type="text" name="meta_description" id="meta_description" class="form-control"
                                    placeholder="Enter Meta Description"
                                    value="{{ old('meta_description', $seo->meta_description ?? '') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="google_analytics" class="form-label">Google Analytics:</label>
                            <textarea name="google_analytics" id="google_analytics" rows="5" class="form-control"
                                placeholder="Google Analytics Code">{{ old('google_analytics', $seo->google_analytics ?? '') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Save</button>
                            <a href="{{ url()->previous() }}" class="btn btn-purple text-white px-4"
                                style="background-color: #7c3aed;">Discard</a>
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
