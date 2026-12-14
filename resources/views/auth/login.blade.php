<x-layouts.app title="Login">

    <div class="mx-auto w-full max-w-md py-8 sm:py-12">

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <!-- Heading -->
            <div class="mb-8 text-center">

                <h1 class="text-3xl font-bold text-gray-900">
                    Welcome Back
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Sign in to your Training Institute account.
                </p>

            </div>

            <!-- Login Form -->
            <form action="{{ route('login.submit') }}"
                  method="POST"
                  class="space-y-5">

                @csrf

                <!-- Email -->
                <div>
                    <label
                        for="email"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="Enter your email"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                    >

                    @error('email')
                        <p class="mt-2 text-sm text-red-600" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label
                        for="password"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                    >

                    @error('password')
                        <p class="mt-2 text-sm text-red-600" role="alert">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Sign In
                </button>

            </form>

            <!-- Register Link -->
            <p class="mt-7 text-center text-sm text-gray-600">
                Don't have an account?

                <a
                    href="{{ route('register') }}"
                    class="font-semibold text-blue-600 transition hover:text-blue-700 hover:underline"
                >
                    Register here
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>
