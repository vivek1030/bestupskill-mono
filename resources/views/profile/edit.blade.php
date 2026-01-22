@extends('profile.master')

@section('profile_page_content')

<div x-data="{ editMode: false }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-10 px-2">
        <div>
            <h1 class="text-3xl font-black text-gray-900 dark:text-white tracking-tight">Personal Profile</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Manage your account details and public identity</p>
        </div>
        <button type="button" @click="editMode = !editMode" 
                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl font-bold transition-all shadow-lg active:scale-95"
                :class="editMode ? 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 border border-gray-200 dark:border-gray-700 hover:bg-gray-50' : 'bg-teal-600 text-white shadow-teal-500/20 hover:bg-teal-700'">
            <span x-text="editMode ? 'Cancel Changes' : 'Edit Profile'"></span>
            <svg x-show="!editMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
        </button>
    </div>

    {{-- Feedback Messages --}}
    @if (session('success'))
    <div class="mb-8 p-4 bg-teal-50 dark:bg-teal-900/20 border border-teal-100 dark:border-teal-800 text-teal-700 dark:text-teal-400 rounded-2xl font-bold flex items-center gap-3 animate-fade-in shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span class="text-sm">{{ session('success') }}</span>
    </div>
    @endif

    @if (session('error'))
    <div class="mb-8 p-4 bg-rose-50 dark:bg-rose-900/20 border border-rose-100 dark:border-rose-800 text-rose-700 dark:text-rose-400 rounded-2xl font-bold flex items-center gap-3 animate-fade-in shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span class="text-sm">{{ session('error') }}</span>
    </div>
    @endif

    @if ($errors->any())
    <div class="mb-8 p-4 bg-rose-50 dark:bg-rose-900/20 border border-rose-100 dark:border-rose-800 text-rose-700 dark:text-rose-400 rounded-2xl font-bold animate-fade-in shadow-sm">
        <div class="flex items-center gap-3 mb-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-sm">Please correct the following errors:</span>
        </div>
        <ul class="list-disc list-inside text-xs opacity-80 ml-8">
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('user.update') }}" method="POST" class="space-y-8 pb-20">
        @csrf
        
        <!-- Personal Section -->
        <div class="bg-white dark:bg-gray-900 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 dark:border-gray-800 bg-slate-50/30 dark:bg-gray-800/30">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Personal Information</h3>
            </div>
            
            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $userProfile->first_name ?? '') }}" :readonly="!editMode"
                           class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white read-only:opacity-60 read-only:cursor-not-allowed">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $userProfile->last_name ?? '') }}" :readonly="!editMode"
                           class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white read-only:opacity-60 read-only:cursor-not-allowed">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $userProfile->phone_number ?? '') }}" :readonly="!editMode"
                           class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white read-only:opacity-60 read-only:cursor-not-allowed">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $userProfile->date_of_birth ?? '') }}" :readonly="!editMode"
                               class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white read-only:opacity-60 read-only:cursor-not-allowed">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">Gender</label>
                        <div class="relative">
                            <select name="gender" :disabled="!editMode"
                                    class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-600 dark:text-gray-300 appearance-none disabled:opacity-60 disabled:cursor-not-allowed">
                                <option value="">Select</option>
                                <option value="male" {{ old('gender', $userProfile->gender?->value ?? '') === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $userProfile->gender?->value ?? '') === 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', $userProfile->gender?->value ?? '') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bio Section -->
        <div class="bg-white dark:bg-gray-900 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 dark:border-gray-800 bg-slate-50/30 dark:bg-gray-800/30">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Professional Bio</h3>
            </div>
            <div class="p-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">About You</label>
                    <textarea name="bio" rows="5" :readonly="!editMode" placeholder="Write a short introduction about your technical background..."
                              class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-medium text-slate-600 dark:text-gray-300 leading-relaxed read-only:opacity-60 read-only:cursor-not-allowed resize-none">{{ old('bio', $userProfile->bio ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Address Section -->
        <div class="bg-white dark:bg-gray-900 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 dark:border-gray-800 bg-slate-50/30 dark:bg-gray-800/30">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Location Details</h3>
            </div>
            <div class="p-8 space-y-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">Street Address</label>
                    <input type="text" name="street_address" value="{{ old('street_address', $userAddress->street_address ?? '') }}" :readonly="!editMode"
                           class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white read-only:opacity-60 read-only:cursor-not-allowed">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">City</label>
                        <input type="text" name="city" value="{{ old('city', $userAddress->city ?? '') }}" :readonly="!editMode"
                               class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white read-only:opacity-60 read-only:cursor-not-allowed">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">State</label>
                        <input type="text" name="state" value="{{ old('state', $userAddress->state ?? '') }}" :readonly="!editMode"
                               class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white read-only:opacity-60 read-only:cursor-not-allowed">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">Zip Code</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code', $userAddress->postal_code ?? '') }}" :readonly="!editMode"
                               class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white read-only:opacity-60 read-only:cursor-not-allowed">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 dark:text-gray-500 uppercase tracking-[0.2em] ml-1">Country *</label>
                        <input type="text" name="country" value="{{ old('country', $userAddress->country ?? '') }}" required :readonly="!editMode"
                               class="w-full px-5 py-4 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900 dark:text-white read-only:opacity-60 read-only:cursor-not-allowed">
                    </div>
                </div>
            </div>
        </div>

        <!-- Inline Save Button (Visible at end of form) -->
        <div x-show="editMode" x-cloak class="flex justify-end pt-4">
            <button type="submit" 
                    class="px-10 py-4 bg-teal-600 text-white font-black rounded-2xl shadow-xl shadow-teal-500/20 hover:bg-teal-700 hover:-translate-y-0.5 transition-all uppercase tracking-widest text-xs">
                Save Profile Changes
            </button>
        </div>

        <!-- Sticky Submit Area -->
        <div x-show="editMode" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-10" x-transition:enter-end="opacity-100 translate-y-0"
             class="fixed bottom-8 left-1/2 -translate-x-1/2 z-50 w-full max-w-lg px-4">
            <div class="bg-slate-900 dark:bg-white rounded-3xl p-4 shadow-2xl flex gap-3">
                <button type="button" @click="editMode = false" 
                        class="flex-1 px-6 py-4 bg-slate-800 dark:bg-slate-100 text-slate-300 dark:text-slate-600 font-bold rounded-2xl hover:bg-slate-700 dark:hover:bg-slate-200 transition-all">
                    Discard
                </button>
                <button type="submit" 
                        class="flex-[2] px-6 py-4 bg-teal-600 text-white font-black rounded-2xl shadow-xl shadow-teal-500/20 hover:bg-teal-700 hover:-translate-y-0.5 transition-all uppercase tracking-widest text-xs">
                    Save Profile Changes
                </button>
            </div>
        </div>
    </form>
</div>

@endsection
