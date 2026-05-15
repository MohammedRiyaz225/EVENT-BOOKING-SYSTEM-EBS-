<x-guest-layout>
    <div class="mb-4 text-center">
        <h4 style="font-weight:700;color:#fff;">Welcome Back</h4>
        <p style="color:#8888aa;font-size:0.9rem;">Please enter your details to sign in</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success-custom mb-4">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email" class="form-control-dark w-100" value="{{ old('email') }}" required autofocus autocomplete="username">
            @if($errors->has('email'))
                <div class="invalid-feedback">{{ $errors->first('email') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-link" style="font-size:0.8rem;">Forgot password?</a>
                @endif
            </div>
            <input id="password" type="password" name="password" class="form-control-dark w-100" required autocomplete="current-password">
            @if($errors->has('password'))
                <div class="invalid-feedback">{{ $errors->first('password') }}</div>
            @endif
        </div>

        <div class="mb-4 form-check">
            <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
            <label class="form-check-label" for="remember_me" style="color:#8888aa;font-size:0.85rem;">Remember me</label>
        </div>

        <button type="submit" class="btn btn-primary-custom mb-3">Sign In</button>

        <div class="text-center">
            <p style="color:#8888aa;font-size:0.9rem;">Don't have an account? <a href="{{ route('register') }}" class="text-link">Register</a></p>
        </div>
    </form>
</x-guest-layout>
