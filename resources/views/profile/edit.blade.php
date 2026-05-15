@extends('layouts.app')
@section('title', 'Profile')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 style="font-size:1.8rem;font-weight:800;color:#fff;margin-bottom:2rem">
                <i class="bi bi-person-circle me-2" style="color:#6c63ff"></i>Account Settings
            </h1>

            <!-- Profile Info -->
            <div class="card-dark p-4 mb-4 shadow-sm">
                <h5 style="color:#fff;font-weight:700;margin-bottom:1.5rem">Profile Information</h5>
                <p style="color:#8888aa;font-size:0.9rem;margin-bottom:1.5rem">Update your account's profile information and email address.</p>

                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" name="name" class="form-control-dark w-100 @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autocomplete="name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control-dark w-100 @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary-custom px-4">Save Changes</button>
                </form>
            </div>

            <!-- Update Password -->
            <div class="card-dark p-4 mb-4 shadow-sm">
                <h5 style="color:#fff;font-weight:700;margin-bottom:1.5rem">Update Password</h5>
                <p style="color:#8888aa;font-size:0.9rem;margin-bottom:1.5rem">Ensure your account is using a long, random password to stay secure.</p>

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control-dark w-100 @error('current_password', 'updatePassword') is-invalid @enderror" autocomplete="current-password">
                        @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" id="password" name="password" class="form-control-dark w-100 @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
                        @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control-dark w-100" autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-primary-custom px-4">Update Password</button>
                </form>
            </div>

            <!-- Delete Account -->
            <div class="card-dark p-4 mb-5 border-danger shadow-sm" style="border-style: dashed; background: rgba(255,101,132,0.02)">
                <h5 style="color:#ff6584;font-weight:700;margin-bottom:1rem">Delete Account</h5>
                <p style="color:#8888aa;font-size:0.9rem;margin-bottom:1.5rem">Once your account is deleted, all of its resources and data will be permanently deleted.</p>

                <button type="button" class="btn btn-danger-custom px-4" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                    Delete Account
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="background:var(--dark-card); border-radius: 20px;">
            <div class="modal-body p-4">
                <h5 style="color:#fff;font-weight:700;margin-bottom:1rem">Are you sure?</h5>
                <p style="color:#8888aa;margin-bottom:2rem">Please enter your password to confirm you would like to permanently delete your account.</p>

                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="mb-4">
                        <input type="password" name="password" class="form-control-dark w-100" placeholder="Password" required>
                        @error('password', 'userDeletion')<div class="text-danger mt-1" style="font-size:0.8rem">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-link text-muted text-decoration-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger-custom px-4">Delete Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
