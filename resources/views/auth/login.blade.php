<x-guest-layout>
    <form method="POST" action="{{ route('login') }}">
        @csrf

        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Enter your email"
                   required
                   autofocus>

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <input type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Enter your password"
                   required>

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input"
                   type="checkbox"
                   name="remember"
                   id="remember">

            <label class="form-check-label" for="remember">
                Remember me
            </label>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('register') }}" class="text-decoration-none">
                Create Account
            </a>

            <button type="submit" class="btn btn-primary">
                Login
            </button>
        </div>

        @if (Route::has('password.request'))
            <div class="mt-3 text-center">
                <a href="{{ route('password.request') }}" class="text-decoration-none small">
                    Forgot Password?
                </a>
            </div>
        @endif
    </form>
</x-guest-layout>