<x-guest-layout>
    <div class="mb-4 text-center">
        <h4 style="font-weight:700;color:#fff;">Create Account</h4>
        <p style="color:#8888aa;font-size:0.9rem;">Join us to start booking events</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input id="name" type="text" name="name" class="form-control-dark w-100" value="{{ old('name') }}" required autofocus autocomplete="name">
            @if($errors->has('name'))
                <div class="invalid-feedback">{{ $errors->first('name') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email" class="form-control-dark w-100" value="{{ old('email') }}" required autocomplete="username">
            @if($errors->has('email'))
                <div class="invalid-feedback">{{ $errors->first('email') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control-dark w-100" required autocomplete="new-password">
            @if($errors->has('password'))
                <div class="invalid-feedback">{{ $errors->first('password') }}</div>
            @endif
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control-dark w-100" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primary-custom mb-3">Register Now</button>

        <div class="text-center">
            <p style="color:#8888aa;font-size:0.9rem;">Already have an account? <a href="{{ route('login') }}" class="text-link">Sign In</a></p>
        </div>
    </form>
</x-guest-layout>
