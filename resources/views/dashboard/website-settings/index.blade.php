@extends('dashboard.layouts.master')

@section('title', 'Home Banner')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Home Banner</h4>
                    <p class="mb-0 text-muted">
                        Manage your homepage banner and contact information.
                    </p>
                </div>

                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.home-banner.update') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <h5 class="mb-3">Homepage Banner</h5>

                        <div class="mb-3">
                            <label class="form-label">Small Heading</label>
                            <input type="text"
                                   name="banner_small_heading"
                                   class="form-control"
                                   value="{{ old('banner_small_heading', $settings['banner_small_heading'] ?? 'Discover 20,000+ World-Class Courses') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Main Heading</label>
                            <input type="text"
                                   name="banner_heading"
                                   class="form-control"
                                   value="{{ old('banner_heading', $settings['banner_heading'] ?? 'Learn Smarter Achieve knowledge') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="banner_description"
                                      class="form-control"
                                      rows="3">{{ old('banner_description', $settings['banner_description'] ?? 'Expand your knowledge and open doors to exciting careers with our online education platform.') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Button Text</label>
                                <input type="text"
                                       name="banner_button_text"
                                       class="form-control"
                                       value="{{ old('banner_button_text', $settings['banner_button_text'] ?? 'Explore Course') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Button URL</label>
                                <input type="text"
                                       name="banner_button_url"
                                       class="form-control"
                                       value="{{ old('banner_button_url', $settings['banner_button_url'] ?? '/course/categories') }}">
                            </div>
                        </div>

                        

<div class="mb-4">
    <label class="form-label fw-bold">Banner Images</label>

    <input type="file"
           id="bannerImageInput"
           name="banner_images[]"
           class="form-control"
           accept="image/jpeg,image/png,image/webp,image/gif"
           multiple>

    <small class="text-muted d-block mt-2">
        Select multiple images to add. Maximum 10MB per image.
    </small>
    <div class="alert alert-info mt-2">
    <strong>Recommended Image Dimensions:</strong><br>
    Aspect Ratio: 4:3 (Landscape)<br>
    Recommended Resolution: 1200 × 900 pixels<br>
    Please upload a high-quality landscape image with the main subject near the center.
</div>
    <hr>

    <h6 class="fw-bold mb-3">Banner Image Preview</h6>

    <div class="row g-3" id="bannerImagesContainer">
        @php
            $bannerImages = $settings['banner_images'] ?? '[]';

            if (is_string($bannerImages)) {
                $bannerImages = json_decode($bannerImages, true) ?? [];
            }
        @endphp

        @foreach($bannerImages as $index => $image)
            <div class="col-md-4 col-lg-3 banner-image-item">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('storage/' . $image) }}"
                         class="card-img-top"
                         style="height:160px; object-fit:cover;">

                    <div class="card-body">
                        <p class="small mb-2">Existing Banner {{ $index + 1 }}</p>

                        <button type="button"
                                class="btn btn-danger btn-sm remove-banner-image">
                            <i class="fa-solid fa-trash me-1"></i> Remove
                        </button>

                        <input type="hidden"
                               name="existing_banner_images[]"
                               value="{{ $image }}">
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

                        <hr>

                        <h5 class="mb-3">Contact Information</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       value="{{ old('phone', $settings['phone'] ?? '') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email', $settings['email'] ?? '') }}">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-save me-1"></i>
                            Save Website Settings
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.remove-banner-image').forEach(button => {
        button.addEventListener('click', function () {
            this.closest('.banner-image-item').remove();
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('bannerImageInput');
    const container = document.getElementById('bannerImagesContainer');

    let selectedFiles = [];

    input.addEventListener('change', function () {
        selectedFiles = [...selectedFiles, ...Array.from(this.files)];

        updatePreview();
    });

    function updatePreview() {
        container.querySelectorAll('.new-banner-image').forEach(item => item.remove());

        const transfer = new DataTransfer();

        selectedFiles.forEach((file, index) => {
            transfer.items.add(file);

            const reader = new FileReader();

            reader.onload = function (event) {
                const wrapper = document.createElement('div');
                wrapper.className = 'col-md-4 col-lg-3 banner-image-item new-banner-image';

                wrapper.innerHTML = `
                    <div class="card h-100 shadow-sm">
                        <img src="${event.target.result}"
                             class="card-img-top"
                             style="height:160px; object-fit:cover;">

                        <div class="card-body">
                            <p class="small mb-2">New Banner ${index + 1}</p>

                            <button type="button"
                                    class="btn btn-danger btn-sm remove-new-banner">
                                <i class="fa-solid fa-trash me-1"></i> Remove
                            </button>
                        </div>
                    </div>
                `;

                wrapper.querySelector('.remove-new-banner').addEventListener('click', function () {
                    selectedFiles.splice(index, 1);
                    updatePreview();
                });

                container.appendChild(wrapper);
            };

            reader.readAsDataURL(file);
        });

        input.files = transfer.files;
    }

    container.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-banner-image');

        if (button) {
            button.closest('.banner-image-item').remove();
        }
    });
});

</script>
@endsection
