@extends('layouts.app')

@section('title', 'Sign Up | BestUpSkill')
@section('meta_description', 'Create your free BestUpSkill account to start learning coding, web development, and real-world tech skills at your own pace.')

@section('content')

<!-- ✅ Global Success / Error / Validation Messages -->
<div class="max-w-md mx-auto mt-10">
    @if (session('success'))
    <div class="mb-4 p-3 text-sm text-green-700 bg-green-100 dark:bg-green-900/40 rounded-lg border border-green-200 dark:border-green-800">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="mb-4 p-3 text-sm text-red-700 bg-red-100 dark:bg-red-900/40 rounded-lg border border-red-200 dark:border-red-800">
        {{ session('error') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="mb-4 p-3 text-sm text-red-700 bg-red-100 dark:bg-red-900/40 rounded-lg border border-red-200 dark:border-red-800">
        <strong class="block font-semibold mb-1">⚠️ Please fix the following errors:</strong>
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>

<form action="{{ route('register') }}" method="POST"
    class="max-w-md mx-auto mt-6 p-8 bg-white/80 dark:bg-gray-900/70 border border-gray-200/60 dark:border-gray-800/60 rounded-2xl shadow-sm backdrop-blur">
    @csrf

    <h2 class="text-2xl font-bold text-center text-gray-900 dark:text-white mb-6">
        Create your free account
    </h2>

    <!-- Email -->
    <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email address</label>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="you@example.com"
            required
            class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
        @error('email')
        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
        <input
            id="password"
            type="password"
            name="password"
            placeholder="••••••••"
            required
            class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
        @error('password')
        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div class="mb-6">
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm password</label>
        <input
            id="password_confirmation"
            type="password"
            name="password_confirmation"
            placeholder="••••••••"
            required
            class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
    </div>

    <!-- Submit button -->
    <button
        type="submit"
        class="w-full py-2.5 px-4 font-semibold text-white bg-teal-600 rounded-lg shadow hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
        Sign up
    </button>

    <p class="mt-4 text-center text-sm text-gray-600 dark:text-gray-400">
        Already have an account?
        <a href="{{ route('login') }}" class="text-teal-600 hover:underline dark:text-teal-400">Log in</a>
    </p>

    <!-- Divider -->
    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-300 dark:border-gray-700"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="px-2 bg-white dark:bg-gray-900 text-gray-500 dark:text-gray-400">or</span>
        </div>
    </div>

    <!-- Google Sign-Up -->
    <a href="{{ route('google.redirect') }}"
        class="flex items-center justify-center gap-3 w-full py-2.5 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">
        <svg class="w-5 h-5" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg">
            <path fill="#4285F4" d="M533.5 278.4c0-17.4-1.6-34.1-4.7-50.4H272v95.4h147.6c-6.4 34.9-25.3 64.4-54.2 84.3v69h87.7c51.3-47.3 80.4-117.1 80.4-198.3z" />
            <path fill="#34A853" d="M272 544.3c73.4 0 135.2-24.3 180.3-66.5l-87.7-69c-24.3 16.3-55.4 25.9-92.6 25.9-71 0-131.2-47.9-152.7-112.2H28.7v70.4c45.3 89.4 137.6 151.4 243.3 151.4z" />
            <path fill="#FBBC05" d="M119.3 322.5c-10.9-32.7-10.9-67.9 0-100.6V151.5H28.7c-39.5 78.9-39.5 172.4 0 251.3l90.6-70.3z" />
            <path fill="#EA4335" d="M272 107.7c39.9-.6 78.3 13.9 107.6 40.9l80.3-80.3C405.9 24.2 344.6 0 272 0 166.3 0 74 62 28.7 151.5l90.6 70.4C140.8 155.6 201 107.7 272 107.7z" />
        </svg>
        <span class="text-gray-700 dark:text-gray-200 font-medium">Continue with Google</span>
    </a>
</form>
@endsection