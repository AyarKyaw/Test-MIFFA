@extends('dashboard.layouts.master')

@section('title', 'Website Settings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Website Settings</h4>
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

                    <form action="{{ route('admin.website-settings.update') }}"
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
                            <label class="form-label">Banner Main Image</label>
                            <input type="file"
                                   name="banner_image"
                                   class="form-control"
                                   accept="image/jpeg,image/png,image/webp,image/gif">

                            <small class="text-muted d-block mt-2">
                                Accepted formats: JPG, PNG, WebP or GIF.
                                Maximum file size: 10MB.
                            </small>

                            <div class="alert alert-info mt-2 mb-0">
                                <strong>Recommended Image Dimensions:</strong>
                                <br>
                                Aspect Ratio: 4:3 (Landscape)
                                <br>
                                Recommended Resolution: 1200 × 900 pixels
                                <br>
                                Please upload a high-quality landscape image
                                with the main subject near the center.
                            </div>

                            @if(!empty($settings['banner_image']))
                                <div class="mt-3">
                                    <p>Current Image:</p>
                                    <img src="{{ asset('storage/' . $settings['banner_image']) }}"
                                         alt="Current banner image"
                                         style="max-width:250px; max-height:200px; object-fit:contain;">
                                </div>
                            @endif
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
@endsection
