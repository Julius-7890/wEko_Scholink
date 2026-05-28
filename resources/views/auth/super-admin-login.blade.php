@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md">
        <!-- Logo/Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">wEkO-Scholink</h1>
            <p class="text-blue-100">Super Admin Portal</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-lg shadow-xl overflow-hidden">
            <div class="bg-blue-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">Super Admin Login</h2>
            </div>

            <form method="POST" action="{{ route('super-admin.login') }}" class="p-6">
                @csrf

                <!-- Login ID -->
                <div class="mb-4">
                    <label for="login_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Login ID or Email
                    </label>
                    <input
                        type="text"
                        id="login_id"
                        name="login_id"
                        value="{{ old('login_id') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('login_id') border-red-500 @enderror"
                        placeholder="superadmin or email@example.com"
                        required
                        autofocus>
                    @error('login_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        Password
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('password') border-red-500 @enderror"
                        placeholder="Enter your password"
                        required>
                    @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600" />
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                    Sign In
                </button>
            </form>

            <!-- Info -->
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-600 text-center">
                    Super Admin access only.<br>
                    <a href="/" class="text-blue-600 hover:text-blue-700 font-medium">Back to Home</a>
                </p>
            </div>
        </div>

        <!-- Help Text -->
        <div class="mt-8 bg-blue-700 bg-opacity-20 border border-blue-300 rounded-lg p-4">
            <p class="text-blue-100 text-sm">
                <strong>Default Credentials:</strong><br>
                Login ID: <code class="bg-blue-900 px-2 py-1 rounded text-blue-50">superadmin</code><br>
                Password: <code class="bg-blue-900 px-2 py-1 rounded text-blue-50">SuperAdmin@2024</code>
            </p>
        </div>
    </div>
</div>
@endsection