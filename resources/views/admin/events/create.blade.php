@extends('layouts.admin')
@section('title', 'Create Event')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card-dark p-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('admin.events.index') }}" class="btn-sm-edit"><i class="bi bi-arrow-left"></i></a>
                <h5 style="font-weight:700;color:#fff;margin:0">Create New Event</h5>
            </div>

            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="mb-4">
                            <label class="form-label">Event Title</label>
                            <input type="text" name="title" class="form-control form-control-dark @error('title') is-invalid @enderror" value="{{ old('title') }}" required placeholder="e.g. Annual Music Festival">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control form-control-dark @error('description') is-invalid @enderror" rows="6" required placeholder="Describe what the event is about...">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-4">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control form-control-dark @error('category') is-invalid @enderror" value="{{ old('category') }}" required placeholder="e.g. Music, Tech">
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control form-control-dark @error('location') is-invalid @enderror" value="{{ old('location') }}" required placeholder="e.g. New York City">
                            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label">Date</label>
                                <input type="date" name="date" class="form-control form-control-dark @error('date') is-invalid @enderror" value="{{ old('date') }}" required>
                                @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label">Time</label>
                                <input type="time" name="time" class="form-control form-control-dark @error('time') is-invalid @enderror" value="{{ old('time') }}">
                                @error('time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label">Price (₹)</label>
                                <input type="number" name="price" class="form-control form-control-dark @error('price') is-invalid @enderror" value="{{ old('price') }}" min="1" step="1" required placeholder="e.g. 499">
                                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label">Capacity</label>
                                <input type="number" name="capacity" class="form-control form-control-dark @error('capacity') is-invalid @enderror" value="{{ old('capacity', 100) }}" min="1" required>
                                @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Event Banner</label>
                            <input type="file" name="image" class="form-control form-control-dark @error('image') is-invalid @enderror">
                            <div class="form-text text-muted">Max size: 2MB. Format: JPG, PNG, WEBP.</div>
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active" style="color:#fff">Mark as Active</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 py-3 mt-2">
                            <i class="bi bi-save me-2"></i>Publish Event
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
