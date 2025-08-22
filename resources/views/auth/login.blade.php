<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 via-white to-indigo-100">
        <div class="w-full max-w-md bg-white shadow-2xl rounded-2xl p-8 space-y-6 border border-gray-200">
            
            <!-- Hotel Logo -->
            <div class="flex flex-col items-center space-y-2">
                <a href="/" class="flex flex-col items-center">
                    <img src="{{ asset('assets/images/hotelimage.jpg') }}" alt="Hotel Logo" class="w-20 h-20 rounded-full shadow-md">
                    <h1 class="text-xl font-bold text-gray-800 mt-2">Hotel Management System</h1>
                </a>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 text-sm text-green-600 text-center" :status="session('status')" />

            <!-- Validation Errors -->
            <x-auth-validation-errors class="mb-4 text-sm text-red-600 text-center" :errors="$errors" />

            <h2 class="text-center text-2xl font-bold text-indigo-700">Welcome Back 👋</h2>
            <p class="text-center text-gray-500 text-sm">Login to manage your hotels, rooms & bookings</p>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <x-input id="email" type="email" name="email" :value="old('email')" required autofocus
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <x-input id="password" type="password" name="password" required autocomplete="current-password"
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2.5" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-gray-600">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-indigo-600 hover:underline font-medium" href="{{ route('password.request') }}">
                            Forgot Password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <div>
                    <x-button class="w-full justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg shadow-md transition">
                        {{ __('Log in') }}
                    </x-button>
                </div>
            </form>

            <!-- Register link -->
            <div class="text-center text-sm text-gray-600">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Register</a>
            </div>
        </div>
    </div>
</x-guest-layout>
