@extends('layouts.app')

@section('title', 'Edit Driver')
@section('page-title', 'Edit Driver')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Drivers</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Edit Driver</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Edit Driver</h5>
                </div>
                <div class="card-body">
                    <form action="{{ auth()->user()->isAdmin() ? route('admin.drivers.update', $driver->id) : (auth()->user()->isManager() ? route('manager.drivers.update', $driver->id) : route('employee.drivers.update', $driver->id)) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Driver Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $driver->name) }}" 
                                       placeholder="e.g., John Doe"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone', $driver->phone) }}" 
                                       placeholder="e.g., +1234567890"
                                       required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $driver->email) }}" 
                                       placeholder="e.g., john.doe@example.com"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="insurance_number" class="form-label">Insurance Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('insurance_number') is-invalid @enderror" 
                                       id="insurance_number" 
                                       name="insurance_number" 
                                       value="{{ old('insurance_number', $driver->insurance_number) }}" 
                                       placeholder="e.g., INS-123456"
                                       required>
                                @error('insurance_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Existing Document Images</label>
                            @if($driver->images->count() > 0)
                                <div class="mb-3 d-flex flex-wrap gap-2">
                                    @foreach($driver->images as $driverImage)
                                        <div class="position-relative" style="width: 150px;">
                                            <img src="{{ asset('storage/' . $driverImage->image_path) }}" 
                                                 alt="Document Image" 
                                                 class="rounded img-fluid" 
                                                 style="width: 150px; height: 150px; object-fit: cover;">
                                            <div class="position-absolute top-0 end-0 m-1">
                                                <input type="checkbox" 
                                                       name="delete_images[]" 
                                                       value="{{ $driverImage->id }}" 
                                                       class="form-check-input"
                                                       id="delete_image_{{ $driverImage->id }}">
                                                <label class="form-check-label text-white bg-danger rounded-circle p-1" 
                                                       for="delete_image_{{ $driverImage->id }}"
                                                       style="cursor: pointer;">
                                                    <i class="bi bi-x"></i>
                                                </label>
                                            </div>
                                            <small class="d-block text-center mt-1">Delete</small>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">No document images uploaded yet.</p>
                            @endif
                            
                            <label for="images" class="form-label">Add New Document Images</label>
                            <input type="file" 
                                   class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" 
                                   id="images" 
                                   name="images[]" 
                                   accept="image/*"
                                   multiple>
                            @error('images')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @error('images.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">You can select multiple images. Max size per image: 5MB. Allowed: JPEG, PNG, JPG, GIF, WEBP</small>
                            <div id="imagePreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Driver</button>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.drivers.index') : (auth()->user()->isManager() ? route('manager.drivers.index') : route('employee.drivers.index')) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Multiple images preview
    document.getElementById('images').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        
        if (e.target.files && e.target.files.length > 0) {
            Array.from(e.target.files).forEach(function(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.maxWidth = '150px';
                    img.style.maxHeight = '150px';
                    img.style.borderRadius = '8px';
                    img.style.objectFit = 'cover';
                    img.style.marginBottom = '10px';
                    preview.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        }
    });
</script>
@endpush
@endsection

