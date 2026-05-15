@extends('layouts.admin')
@section('title', 'Edit Event')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card-dark p-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('admin.events.index') }}" class="btn-sm-edit"><i class="bi bi-arrow-left"></i></a>
                <h5 style="font-weight:700;color:#fff;margin:0">Edit Event: {{ $event->title }}</h5>
            </div>

            <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="mb-4">
                            <label class="form-label">Event Title</label>
                            <input type="text" name="title" class="form-control form-control-dark @error('title') is-invalid @enderror" value="{{ old('title', $event->title) }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control form-control-dark @error('description') is-invalid @enderror" rows="10" required>{{ old('description', $event->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-4 text-center">
                            <label class="form-label d-block text-start">Current Image</label>
                            <div style="width:100%;height:180px;border-radius:12px;background:#2a2a45;overflow:hidden;display:flex;align-items:center;justify-content:center;margin-bottom:.5rem">
                                @if($event->image)
                                    <img src="{{ asset('storage/'.$event->image) }}" style="width:100%;height:100%;object-fit:cover">
                                @else
                                    <i class="bi bi-image text-muted" style="font-size:3rem"></i>
                                @endif
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Update Banner</label>
                            <input type="file" name="image" class="form-control form-control-dark @error('image') is-invalid @enderror">
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control form-control-dark @error('category') is-invalid @enderror" value="{{ old('category', $event->category) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control form-control-dark @error('location') is-invalid @enderror" value="{{ old('location', $event->location) }}" required>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label">Date</label>
                                <input type="date" name="date" class="form-control form-control-dark" value="{{ old('date', $event->date->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Time</label>
                                <input type="time" name="time" class="form-control form-control-dark" value="{{ old('time', $event->time ? \Carbon\Carbon::parse($event->time)->format('H:i') : '') }}">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label">Price (₹)</label>
                                <input type="number" name="price" class="form-control form-control-dark" value="{{ old('price', $event->price) }}" min="0" step="0.01" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Capacity</label>
                                <input type="number" name="capacity" class="form-control form-control-dark" value="{{ old('capacity', $event->capacity) }}" min="1" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $event->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active" style="color:#fff">Event Active</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 py-3 mt-2">
                            <i class="bi bi-check-lg me-2"></i>Update Event
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
