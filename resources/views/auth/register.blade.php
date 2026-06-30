<x-guest-layout>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold">Full Name</label>

        <input type="text"
               name="name"
               value="{{ old('name') }}"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Enter your full name">

        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>

        <input type="email"
               name="email"
               value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               placeholder="Enter your email">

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
               placeholder="Enter password">

        @error('password')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Confirm Password</label>

        <input type="password"
               name="password_confirmation"
               class="form-control"
               placeholder="Confirm password">
    </div>

    <div class="d-flex justify-content-between align-items-center">

        <a href="{{ route('login') }}" class="text-decoration-none">
            Already have an account?
        </a>

        <button class="btn btn-primary">
            Register
        </button>

    </div>

</form>

</x-guest-layout>