<x-layouts.app>
    <div style="max-width: 450px; margin: 40px auto; padding: 25px;">

        <h1>Login</h1>
        <p>Sign in to your Training Institute account.</p>

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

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
                    autocomplete="current-password"
                    style="display: block; width: 100%; padding: 10px;"
                >

                @error('password')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Login Button -->
            <button
                type="submit"
                style="padding: 10px 20px; cursor: pointer;"
            >
                Login
            </button>
        </form>

        <p style="margin-top: 20px;">
            Don't have an account?
            <a href="{{ route('register') }}">
                Register here
            </a>
        </p>

    </div>
</x-layouts.app>
