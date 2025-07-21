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
                <form action="{{ route('user.whatsappstore.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">

                    <div class="form-section">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="mb-0">Basic Details</h5>
                            <a href="" class="btn btn-outline-secondary">← Back</a>
                        </div>

                        <div class="row g-4">
                            <!-- Alias -->
                            <div class="col-md-6">
                                <label class="form-label required">Store Unique Alias</label>
                                <div class="input-group">
                                    <input type="text" name="alias" class="form-control"
                                        value="{{ $whatsappstore->alias ?? '' }}" required>
                                    <button class="btn btn-outline-primary" type="button">↻</button>
                                </div>
                            </div>

                            <!-- Store Name -->
                            <div class="col-md-6">
                                <label class="form-label required">Store Name</label>
                                <input type="text" name="store_name" class="form-control"
                                    value="{{ $whatsappstore->store_name ?? '' }}" required>
                            </div>

                            <!-- Whatsapp -->
                            <div class="col-md-6">
                                <label class="form-label required">Whatsapp No</label>
                                <div class="input-group">
                                    <select name="country_code" class="form-select" style="max-width: 100px;">
                                        <option value="+880"
                                            {{ ($whatsappstore->country_code ?? '') == '+880' ? 'selected' : '' }}>+880
                                        </option>
                                        <option value="+91"
                                            {{ ($whatsappstore->country_code ?? '') == '+91' ? 'selected' : '' }}>+91
                                        </option>
                                        <option value="+1"
                                            {{ ($whatsappstore->country_code ?? '') == '+1' ? 'selected' : '' }}>+1
                                        </option>
                                    </select>
                                    <input type="text" name="whatsapp_number" class="form-control"
                                        value="{{ $whatsappstore->whatsapp_number ?? '' }}" required>
                                </div>
                            </div>

                            <!-- Logo Upload -->
                            <div class="col-md-6">
                                <label class="form-label required">Logo</label>
                                <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png"
                                    onchange="previewImage(this, '#logoPreview')">
                                <div class="mt-2 border rounded bg-light p-2 d-flex justify-content-center">
                                    <img id="logoPreview"
                                        src="{{ $whatsappstore->logo ? asset($whatsappstore->logo) : 'https://i.imgur.com/foxsample.png' }}"
                                        class="img-fluid rounded" style="max-height: 100px;" alt="Logo">
                                </div>
                                <small class="text-muted">Allowed: PNG, JPG, JPEG</small>
                            </div>

                            <!-- Address -->
                            <div class="col-md-6">
                                <label class="form-label required">Address</label>
                                <textarea name="address" class="form-control" rows="3" required>{{ $whatsappstore->address ?? '' }}</textarea>
                            </div>

                            <!-- Cover Upload -->
                            <div class="col-md-6">
                                <label class="form-label required">Cover Profile</label>
                                <input type="file" name="cover" class="form-control" accept=".jpg,.jpeg,.png"
                                    onchange="previewImage(this, '#coverPreview')">
                                <div class="mt-2 border rounded bg-light p-2 d-flex justify-content-center">
                                    <img id="coverPreview"
                                        src="{{ $whatsappstore->cover ? asset($whatsappstore->cover) : 'https://i.imgur.com/samplecover.png' }}"
                                        class="img-fluid rounded" style="max-height: 100px;" alt="Cover">
                                </div>
                                <small class="text-muted">Allowed: PNG, JPG, JPEG</small>
                            </div>
                        </div>

                        <!-- Newsletter Toggle -->
                        <div class="form-check form-switch mt-4">
                            <input class="form-check-input" type="checkbox" name="newsletter_popup"
                                id="newsletterPopup"
                                {{ $whatsappstore->newsletter_popup ?? false ? 'checked' : '' }}>
                            <label class="form-check-label" for="newsletterPopup">Enable Newsletter Popup</label>
                        </div>

                        <!-- Buttons -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">💾 Save</button>
                            <button type="reset" class="btn btn-outline-secondary">✖ Discard</button>
                        </div>
                    </div>
                </form>


            </div>

        </div>
    </div>
</div>

<script>
    function previewImage(input, previewSelector) {
        const file = input.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.querySelector(previewSelector).src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }
</script>
