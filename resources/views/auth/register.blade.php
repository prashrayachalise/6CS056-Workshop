<x-layouts.app>
    <div style="max-width: 450px; margin: 40px auto; padding: 25px;">

        <h1>Register</h1>
        <p>Create your Training Institute account.</p>

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <!-- Name -->
            <div style="margin-bottom: 15px;">
                <label for="name">Full Name</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                    style="display: block; width: 100%; padding: 10px;"
                >
                @error('name')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div style="margin-bottom: 15px;">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    style="display: block; width: 100%; padding: 10px;"
                >
                @error('email')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div style="margin-bottom: 15px;">
                <label for="password">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    style="display: block; width: 100%; padding: 10px;"
                >
                @error('password')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div style="margin-bottom: 15px;">
                <label for="password_confirmation">
                    Confirm Password
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    style="display: block; width: 100%; padding: 10px;"
                >
            </div>

            <!-- Register Button -->
            <button
                type="submit"
                style="padding: 10px 20px; cursor: pointer;"
            >
                Register
            </button>
        </form>

        <p style="margin-top: 20px;">
            Already have an account?
            <a href="{{ route('login') }}">
                Login here
            </a>
        </p>

    </div>
</x-layouts.app>
