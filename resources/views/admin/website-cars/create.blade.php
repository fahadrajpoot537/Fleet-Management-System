@extends('layouts.app')

@section('title', 'Add Car for Website')
@section('page-title', 'Add Car for Website')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.website-cars.index') }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Cars for Websites</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Add Car</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Add Car for Website</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.website-cars.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Display Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" 
                                       placeholder="e.g., Toyota Prius Hybrid" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="make_model" class="form-label">Make & Model <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('make_model') is-invalid @enderror" 
                                       id="make_model" name="make_model" value="{{ old('make_model') }}" 
                                       placeholder="e.g., Toyota Prius" required>
                                @error('make_model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Year(s) <small class="text-muted">(Select multiple if applicable)</small></label>
                                <div class="d-flex flex-wrap gap-2" id="yearsContainer">
                                    <select class="form-select" name="years[]" style="width: auto; min-width: 100px;">
                                        <option value="">Year</option>
                                        @for($y = date('Y') + 1; $y >= 2000; $y--)
                                            <option value="{{ $y }}" {{ old('years.0') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="addYear">
                                        <i class="bi bi-plus"></i> Add Year
                                    </button>
                                </div>
                                @error('years')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="color" class="form-label">Color</label>
                                <input type="text" class="form-control @error('color') is-invalid @enderror" 
                                       id="color" name="color" value="{{ old('color') }}" 
                                       placeholder="e.g., White, Black, Silver">
                                @error('color')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="seating_capacity" class="form-label">Seating Capacity</label>
                                <input type="number" class="form-control @error('seating_capacity') is-invalid @enderror" 
                                       id="seating_capacity" name="seating_capacity" value="{{ old('seating_capacity') }}" 
                                       min="1" max="50" placeholder="e.g., 5">
                                @error('seating_capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="fuel_type" class="form-label">Fuel Type</label>
                                <select class="form-select @error('fuel_type') is-invalid @enderror" id="fuel_type" name="fuel_type">
                                    <option value="">Select Fuel Type</option>
                                    <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                    <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                    <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>Electric</option>
                                    <option value="hybrid" {{ old('fuel_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                </select>
                                @error('fuel_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="weekly_price" class="form-label">Weekly Price (£) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('weekly_price') is-invalid @enderror" 
                                       id="weekly_price" name="weekly_price" value="{{ old('weekly_price') }}" 
                                       step="0.01" min="0" placeholder="e.g., 150.00" required>
                                @error('weekly_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="websites" class="form-label">Website(s) <span class="text-danger">*</span></label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="websites[]" value="arrowcarhire" 
                                               id="website_arrow" {{ in_array('arrowcarhire', old('websites', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="website_arrow">
                                            <span class="badge bg-primary">ArrowCarHire</span>
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="websites[]" value="mottocars" 
                                               id="website_motto" {{ in_array('mottocars', old('websites', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="website_motto">
                                            <span class="badge bg-warning text-dark">MottoCars</span>
                                        </label>
                                    </div>
                                </div>
                                @error('websites')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="sort_order" class="form-label">Sort Order</label>
                                <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                       id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                                <small class="text-muted">Lower numbers appear first</small>
                                @error('sort_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="image" class="form-label">Main Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="imagePreview" class="mt-2"></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="gallery" class="form-label">Gallery Images</label>
                                <input type="file" class="form-control @error('gallery') is-invalid @enderror" 
                                       id="gallery" name="gallery[]" accept="image/*" multiple>
                                @error('gallery')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">You can select multiple images</small>
                                <div id="galleryPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" 
                                      placeholder="Car description for website...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="features" class="form-label">Features</label>
                            <textarea class="form-control @error('features') is-invalid @enderror" 
                                      id="features" name="features" rows="2" 
                                      placeholder="e.g., Air Conditioning, Bluetooth, GPS, Leather Seats">{{ old('features') }}</textarea>
                            <small class="text-muted">Comma separated list of features</small>
                            @error('features')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                       value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active (Show on website)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Add Car</button>
                            <a href="{{ route('admin.website-cars.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add more year fields
    document.getElementById('addYear').addEventListener('click', function() {
        var container = document.getElementById('yearsContainer');
        var select = document.createElement('select');
        select.className = 'form-select';
        select.name = 'years[]';
        select.style.width = 'auto';
        select.style.minWidth = '100px';
        
        var options = '<option value="">Year</option>';
        for (var y = {{ date('Y') + 1 }}; y >= 2000; y--) {
            options += '<option value="' + y + '">' + y + '</option>';
        }
        select.innerHTML = options;
        
        // Insert before the Add button
        container.insertBefore(select, this);
    });

    // Image preview
    document.getElementById('image').addEventListener('change', function(e) {
        var preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        if (e.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '200px';
                img.style.borderRadius = '8px';
                preview.appendChild(img);
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    // Gallery preview
    document.getElementById('gallery').addEventListener('change', function(e) {
        var preview = document.getElementById('galleryPreview');
        preview.innerHTML = '';
        Array.from(e.target.files).forEach(function(file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = document.createElement('img');
                img.src = e.target.result;
                img.style.width = '100px';
                img.style.height = '100px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '8px';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });
});
</script>
@endpush
@endsection
