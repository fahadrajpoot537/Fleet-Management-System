@extends('layouts.app')

@section('title', 'Edit Car')
@section('page-title', 'Edit Car')

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}" style="color: var(--body-text); opacity: 0.7; text-decoration: none;">Cars</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Edit Car</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">Edit Car</h5>
                </div>
                <div class="card-body">
                    <form action="{{ auth()->user()->isAdmin() ? route('admin.cars.update', $car->id) : (auth()->user()->isManager() ? route('manager.cars.update', $car->id) : route('employee.cars.update', $car->id)) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="make_model" class="form-label">Car Make & Model <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('make_model') is-invalid @enderror" 
                                       id="make_model" 
                                       name="make_model" 
                                       value="{{ old('make_model', $car->make_model) }}" 
                                       placeholder="e.g., Toyota Camry"
                                       required>
                                @error('make_model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="registration_number" class="form-label">Registration Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('registration_number') is-invalid @enderror" 
                                       id="registration_number" 
                                       name="registration_number" 
                                       value="{{ old('registration_number', $car->registration_number) }}" 
                                       placeholder="e.g., ABC-1234"
                                       required>
                                @error('registration_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="vin" class="form-label">VIN (Vehicle Identification Number) <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('vin') is-invalid @enderror" 
                                       id="vin" 
                                       name="vin" 
                                       value="{{ old('vin', $car->vin) }}" 
                                       placeholder="17-character VIN"
                                       required>
                                @error('vin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="chassis_number" class="form-label">Chassis Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('chassis_number') is-invalid @enderror" 
                                       id="chassis_number" 
                                       name="chassis_number" 
                                       value="{{ old('chassis_number', $car->chassis_number) }}" 
                                       placeholder="Chassis number"
                                       required>
                                @error('chassis_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="manufacturing_year" class="form-label">Manufacturing Year <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('manufacturing_year') is-invalid @enderror" 
                                       id="manufacturing_year" 
                                       name="manufacturing_year" 
                                       value="{{ old('manufacturing_year', $car->manufacturing_year) }}" 
                                       min="1900" 
                                       max="{{ date('Y') }}"
                                       required>
                                @error('manufacturing_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="plate" class="form-label">Plate Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('plate') is-invalid @enderror" 
                                       id="plate" 
                                       name="plate" 
                                       value="{{ old('plate', $car->plate) }}" 
                                       placeholder="e.g., XYZ-5678"
                                       required>
                                @error('plate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="mot" class="form-label">MOT</label>
                                <input type="date" 
                                       class="form-control @error('mot') is-invalid @enderror" 
                                       id="mot" 
                                       name="mot" 
                                       value="{{ old('mot', $car->mot ? $car->mot->format('Y-m-d') : '') }}">
                                @error('mot')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="phv" class="form-label">PHV</label>
                                <input type="date" 
                                       class="form-control @error('phv') is-invalid @enderror" 
                                       id="phv" 
                                       name="phv" 
                                       value="{{ old('phv', $car->phv ? $car->phv->format('Y-m-d') : '') }}">
                                @error('phv')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="road_tax" class="form-label">Road Tax</label>
                                <input type="date" 
                                       class="form-control @error('road_tax') is-invalid @enderror" 
                                       id="road_tax" 
                                       name="road_tax" 
                                       value="{{ old('road_tax', $car->road_tax ? $car->road_tax->format('Y-m-d') : '') }}">
                                @error('road_tax')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fuel_type" class="form-label">Fuel Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('fuel_type') is-invalid @enderror" 
                                        id="fuel_type" 
                                        name="fuel_type" 
                                        required>
                                    <option value="">Select Fuel Type</option>
                                    <option value="petrol" {{ old('fuel_type', $car->fuel_type) == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                    <option value="diesel" {{ old('fuel_type', $car->fuel_type) == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                    <option value="electric" {{ old('fuel_type', $car->fuel_type) == 'electric' ? 'selected' : '' }}>Electric</option>
                                    <option value="hybrid" {{ old('fuel_type', $car->fuel_type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                    <option value="cng" {{ old('fuel_type', $car->fuel_type) == 'cng' ? 'selected' : '' }}>CNG</option>
                                    <option value="lpg" {{ old('fuel_type', $car->fuel_type) == 'lpg' ? 'selected' : '' }}>LPG</option>
                                </select>
                                @error('fuel_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="seating_capacity" class="form-label">Seating Capacity <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('seating_capacity') is-invalid @enderror" 
                                       id="seating_capacity" 
                                       name="seating_capacity" 
                                       value="{{ old('seating_capacity', $car->seating_capacity) }}" 
                                       min="1" 
                                       max="50"
                                       placeholder="e.g., 5"
                                       required>
                                @error('seating_capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="color" class="form-label">Color <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('color') is-invalid @enderror" 
                                       id="color" 
                                       name="color" 
                                       value="{{ old('color', $car->color) }}" 
                                       placeholder="e.g., Red, Blue, Black, White"
                                       required>
                                @error('color')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status"
                                        onchange="togglePriceFields()">
                                    <option value="available" {{ old('status', $car->status) == 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="rented" {{ old('status', $car->status) == 'rented' ? 'selected' : '' }}>Rented</option>
                                    <option value="repair" {{ old('status', $car->status) == 'repair' ? 'selected' : '' }}>Repair</option>
                                    <option value="sold" {{ old('status', $car->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                                    <option value="rent_to_buy" {{ old('status', $car->status) == 'rent_to_buy' ? 'selected' : '' }}>Rent To Buy</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="websites" class="form-label">Website(s)</label>
                                @php
                                    $oldWebsites = old('websites');
                                    if ($oldWebsites !== null) {
                                        $selectedWebsites = is_array($oldWebsites) ? $oldWebsites : [];
                                    } else {
                                        $carWebsites = $car->websites;
                                        if (is_string($carWebsites)) {
                                            $selectedWebsites = json_decode($carWebsites, true) ?? [];
                                        } elseif (is_array($carWebsites)) {
                                            $selectedWebsites = $carWebsites;
                                        } else {
                                            $selectedWebsites = [];
                                        }
                                    }
                                @endphp
                                <select class="form-select @error('websites') is-invalid @enderror" id="websites" name="websites[]" multiple style="min-width:160px;">
                                    <option value="mottocars" {{ in_array('mottocars', $selectedWebsites) ? 'selected' : '' }}>mottocars</option>
                                    <option value="arrowcarhire" {{ in_array('arrowcarhire', $selectedWebsites) ? 'selected' : '' }}>arrowcarhire</option>
                                </select>
                                <small class="text-muted">Select one or both websites where this car will be listed.</small>
                                @error('websites')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Rent Price Fields (for available, rented, repair, sold) -->
                        <div class="row" id="rentPriceFields">
                            <div class="col-md-6 mb-3">
                                <label for="rent_price" class="form-label">Rent Price (£)</label>
                                <input type="number" 
                                       class="form-control @error('rent_price') is-invalid @enderror" 
                                       id="rent_price" 
                                       name="rent_price" 
                                       value="{{ old('rent_price', $car->rent_price) }}" 
                                       step="0.01"
                                       min="0"
                                       placeholder="e.g., 150.00">
                                @error('rent_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="charge_type" class="form-label">Charge Type</label>
                                <select class="form-select @error('charge_type') is-invalid @enderror" 
                                        id="charge_type" 
                                        name="charge_type">
                                    <option value="weekly" {{ old('charge_type', $car->charge_type) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ old('charge_type', $car->charge_type) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                </select>
                                @error('charge_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Rent To Buy Price Field (for rent_to_buy status) -->
                        <div class="row" id="rentToBuyPriceField" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label for="rent_to_buy_price" class="form-label">Rent To Buy Price (£)</label>
                                <input type="number" 
                                       class="form-control @error('rent_to_buy_price') is-invalid @enderror" 
                                       id="rent_to_buy_price" 
                                       name="rent_to_buy_price" 
                                       value="{{ old('rent_to_buy_price', $car->rent_to_buy_price) }}" 
                                       step="0.01"
                                       min="0"
                                       placeholder="e.g., 15000.00">
                                @error('rent_to_buy_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Total price for Rent To Buy option</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Existing Car Images</label>
                                @if($car->images->count() > 0)
                                    <div class="mb-3 d-flex flex-wrap gap-2">
                                        @foreach($car->images as $carImage)
                                            <div class="position-relative" style="width: 150px;">
                                                <img src="{{ asset('storage/' . $carImage->image_path) }}" 
                                                     alt="Car Image" 
                                                     class="rounded img-fluid" 
                                                     style="width: 150px; height: 150px; object-fit: cover; max-width: 100%;">
                                                <div class="position-absolute top-0 end-0 m-1">
                                                    <input type="checkbox" 
                                                           name="delete_images[]" 
                                                           value="{{ $carImage->id }}" 
                                                           class="form-check-input"
                                                           id="delete_image_{{ $carImage->id }}">
                                                    <label class="form-check-label text-white bg-danger rounded-circle p-1" 
                                                           for="delete_image_{{ $carImage->id }}"
                                                           style="cursor: pointer;">
                                                        <i class="bi bi-x"></i>
                                                    </label>
                                                </div>
                                                <small class="d-block text-center mt-1">Delete</small>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif($car->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $car->image) }}" 
                                             alt="Current Image" 
                                             class="rounded img-fluid" 
                                             style="max-width: 200px; max-height: 200px; object-fit: cover;">
                                    </div>
                                @else
                                    <p class="text-muted">No images uploaded yet.</p>
                                @endif
                                
                                <label for="images" class="form-label">Add New Images</label>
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

                            <div class="col-md-6 mb-3">
                                <label for="video" class="form-label">Car Video (Optional)</label>
                                @if($car->video)
                                    <div class="mb-2">
                                        <video controls style="max-width: 200px; max-height: 200px;" class="rounded">
                                            <source src="{{ asset('storage/' . $car->video) }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                @endif
                                <input type="file" 
                                       class="form-control @error('video') is-invalid @enderror" 
                                       id="video" 
                                       name="video" 
                                       accept="video/*">
                                @error('video')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Max size: 50MB. Allowed: MP4, AVI, MOV, WMV, FLV, WEBM</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3"
                                      placeholder="Any additional notes about the car...">{{ old('notes', $car->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Car</button>
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.cars.index') : (auth()->user()->isManager() ? route('manager.cars.index') : route('employee.cars.index')) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Toggle price fields based on status
    function togglePriceFields() {
        const status = document.getElementById('status').value;
        const rentPriceFields = document.getElementById('rentPriceFields');
        const rentToBuyPriceField = document.getElementById('rentToBuyPriceField');
        
        if (status === 'rent_to_buy') {
            rentPriceFields.style.display = 'none';
            rentToBuyPriceField.style.display = 'flex';
        } else {
            rentPriceFields.style.display = 'flex';
            rentToBuyPriceField.style.display = 'none';
        }
    }
    
    // Run on page load
    document.addEventListener('DOMContentLoaded', function() {
        togglePriceFields();
    });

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

