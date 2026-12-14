@extends('dashboard.layouts.master')

@section('title', 'Popup Advertisements')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Popup Advertisements</h4>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Upload Form --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Add New Advertisement</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.popads.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="row align-items-end">
                    <div class="col-md-8 mb-3">
                        <label for="image" class="form-label">Advertisement Image</label>
                        <input type="file"
                               name="image"
                               id="image"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif"
                               required>
                        <small class="text-muted">
                            JPG, JPEG, PNG, WebP, or GIF. Maximum size: 10MB.
                        </small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-upload"></i> Upload Advertisement
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Advertisement List --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Advertisements</h5>
        </div>

        <div class="card-body">
            @if($popAds->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="80">ID</th>
                                <th>Image</th>
                                <th width="130">Status</th>
                                <th width="250">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($popAds as $popad)
                                <tr>
                                    <td>{{ $popad->id }}</td>

                                    <td>
                                        <img src="{{ asset('storage/' . $popad->image) }}"
                                             alt="Popup Advertisement"
                                             style="width: 180px; height: 100px; object-fit: contain;">
                                    </td>

                                    <td>
                                        @if($popad->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                        <form action="{{ route('admin.popads.toggle', $popad) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-warning">
                                                {{ $popad->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.popads.destroy', $popad) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this advertisement?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <p class="text-muted mb-0">No popup advertisements uploaded yet.</p>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
