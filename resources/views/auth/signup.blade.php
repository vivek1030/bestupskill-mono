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
</form>
@endsection