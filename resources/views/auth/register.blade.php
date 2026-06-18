@extends('layouts.app')

@section('title', 'Create Account - THE MATRIX')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-matrix-green/10 via-white to-matrix-blue/10 flex items-center justify-center px-4 py-12">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header with gradient -->
            <div class="bg-gradient-to-r from-matrix-green to-matrix-blue px-6 py-8 text-center">
                <h2 class="text-3xl font-bold text-white">Create Account</h2>
                <p class="text-white/80 mt-2">Join THE MATRIX Pharmacy</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}" class="px-6 py-8 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green focus:border-matrix-green transition"
                           placeholder="Enter your full name">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green focus:border-matrix-green transition"
                           placeholder="you@example.com">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green focus:border-matrix-green transition"
                           placeholder="Create a password (min. 8 characters)">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green focus:border-matrix-green transition"
                           placeholder="Repeat your password">
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-matrix-green to-matrix-blue text-white font-semibold py-2.5 rounded-lg hover:shadow-lg transition transform hover:-translate-y-0.5">
                    Register
                </button>

                <div class="text-center text-sm text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-matrix-green font-medium hover:underline">Sign in</a>
                </div>
            </form>

            <!-- Footer note -->
            <div class="bg-gray-50 px-6 py-3 text-center text-xs text-gray-500 border-t">
                First user becomes <span class="font-semibold text-matrix-green">Admin</span> – subsequent users are Cashier by default
            </div>
        </div>
    </div>
@endsection
