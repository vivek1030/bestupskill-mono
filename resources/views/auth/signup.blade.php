@extends('layouts.app')

@section('title', 'Create Account | BestUpSkill')
@section('meta_description', 'Join BestUpSkill today and start your journey towards technical excellence.')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center py-20 px-4 sm:px-6 lg:px-8 bg-gray-50 dark:bg-gray-950 relative overflow-hidden">
    <!-- Decorative Blurs -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-teal-500/10 rounded-full -ml-20 -mt-20 blur-3xl opacity-50"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-500/10 rounded-full -mr-20 -mb-20 blur-3xl opacity-50"></div>

    <div class="max-w-md w-full space-y-8 relative z-10">
        <div class="text-center">
            <h1 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight mb-2">Join BestUpSkill</h1>
            <p class="text-slate-500 dark:text-gray-400 font-medium">Start building real-world expertise</p>
        </div>

        {{-- Feedback Messages --}}
        @if (session('success') || session('error') || $errors->any())
        <div class="animate-fade-in">
            @if (session('success'))
                <div class="p-4 bg-teal-50 dark:bg-teal-900/20 border border-teal-100 dark:border-teal-800 text-teal-700 dark:text-teal-400 rounded-2xl font-bold flex items-center gap-3 text-sm shadow-sm">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div class="p-4 bg-rose-50 dark:bg-rose-900/20 border border-rose-100 dark:border-rose-800 text-rose-700 dark:text-rose-400 rounded-2xl font-bold text-sm shadow-sm">
                    <div class="flex items-center gap-3 mb-1">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('error') ?? 'Registration failed' }}
                    </div>
                    @if($errors->any())
                        <ul class="list-disc list-inside text-xs opacity-80 ml-8 font-medium">
                            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    @endif
                </div>
            @endif
        </div>
        @endif

        <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl rounded-[2.5rem] shadow-2xl shadow-slate-200/50 dark:shadow-black/20 border border-white dark:border-gray-800 p-8 sm:p-10">
            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="space-y-2">
                    <label for="email" class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="e.g., name@company.com"
                           class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white">
                </div>

                <div class="space-y-2">
                    <label for="password" class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">Choose Password</label>
                    <input id="password" type="password" name="password" required placeholder="••••••••"
                           class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white">
                </div>

                <div class="space-y-2">
                    <label for="password_confirmation" class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="••••••••"
                           class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white">
                </div>

                <button type="submit" 
                        class="w-full py-4 bg-teal-600 text-white font-black rounded-2xl shadow-xl shadow-teal-500/20 hover:bg-teal-700 hover:-translate-y-0.5 transition-all uppercase tracking-widest text-xs active:scale-95">
                    Create Account
                </button>

                <!-- Divider -->
                <div class="relative flex items-center py-2">
                    <div class="flex-grow border-t border-slate-100 dark:border-gray-800"></div>
                    <span class="flex-shrink mx-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">or register with</span>
                    <div class="flex-grow border-t border-slate-100 dark:border-gray-800"></div>
                </div>

                <!-- Google Sign-in -->
                <a href="{{ route('google.redirect') }}"
                   class="flex items-center justify-center gap-3 w-full py-4 bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl hover:bg-slate-50 dark:hover:bg-gray-700 transition-all shadow-sm">
                    <svg class="w-5 h-5" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#4285F4" d="M533.5 278.4c0-17.4-1.6-34.1-4.7-50.4H272v95.4h147.6c-6.4 34.9-25.3 64.4-54.2 84.3v69h87.7c51.3-47.3 80.4-117.1 80.4-198.3z" />
                        <path fill="#34A853" d="M272 544.3c73.4 0 135.2-24.3 180.3-66.5l-87.7-69c-24.3 16.3-55.4 25.9-92.6 25.9-71 0-131.2-47.9-152.7-112.2H28.7v70.4c45.3 89.4 137.6 151.4 243.3 151.4z" />
                        <path fill="#FBBC05" d="M119.3 322.5c-10.9-32.7-10.9-67.9 0-100.6V151.5H28.7c-39.5 78.9-39.5 172.4 0 251.3l90.6-70.3z" />
                        <path fill="#EA4335" d="M272 107.7c39.9-.6 78.3 13.9 107.6 40.9l80.3-80.3C405.9 24.2 344.6 0 272 0 166.3 0 74 62 28.7 151.5l90.6 70.4C140.8 155.6 201 107.7 272 107.7z" />
                    </svg>
                    <span class="text-sm font-bold text-slate-700 dark:text-gray-200">Google Account</span>
                </a>
            </form>

            <p class="mt-8 text-center text-sm font-medium text-slate-500 dark:text-gray-400">
                Already have an account? 
                <a href="{{ route('login') }}" class="text-teal-600 font-bold hover:underline">Sign in here</a>
            </p>
        </div>
    </div>
</div>
@endsection
