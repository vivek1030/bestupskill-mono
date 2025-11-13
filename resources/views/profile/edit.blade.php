@extends('profile.master')

@section('profile_page_content')

<div class="mx-auto" x-data="{ editMode: false }">

    {{-- ✅ Global Success / Error Alerts --}}
    @if (session('success'))
    <div class="p-4 mb-6 text-sm text-green-800 bg-green-100 border border-green-200 rounded-lg shadow-sm">
        {{ session('success') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="p-4 mb-6 text-sm text-red-800 bg-red-100 border border-red-200 rounded-lg shadow-sm">
        <strong>There were some problems with your input:</strong>
    </div>
    @endif

    <!-- Profile Header Card -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8 transition-all duration-300 hover:shadow-xl">
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 h-32 relative"></div>

        <div class="px-6 pb-6 -mt-16 relative">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-6">
                <div class="flex items-end">
                    <div class="mr-4">
                        <div class="w-32 h-32 rounded-full border-4 border-white bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white text-4xl font-bold shadow-lg">
                            {{ strtoupper(substr(auth()->user()->username ?? '', 0, 2)) }}
                        </div>
                    </div>

                    <div class="mb-2">
                        <h1 class="text-2xl font-bold text-gray-900">{{ ucfirst($userProfile->first_name ?? '') }} {{ ucfirst($userProfile->last_name ?? '') }}</h1>
                        <p class="text-gray-600">{{ '@' . (auth()->user()->username ?? '') }}</p>
                        <div class="flex items-center mt-1 text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ $userAddress->city ?? '' }}, {{ $userAddress->country ?? '' }}</span>
                        </div>
                    </div>
                </div>

                <button
                    type="button"
                    @click="editMode = !editMode"
                    x-text="editMode ? 'Cancel Editing' : 'Edit Profile'"
                    class="mt-4 sm:mt-0 inline-flex items-center px-6 py-3 border text-sm font-semibold rounded-lg shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2"
                    :class="editMode ? 'text-gray-700 bg-white border-gray-300 hover:bg-gray-50 focus:ring-gray-500' : 'text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 border-transparent focus:ring-blue-500'">
                </button>
            </div>

            <!-- ✅ Profile Form -->
            <form action="{{ route('user.update') }}" method="POST" class="space-y-8">
                @csrf

                <div class="space-y-8">
                    <!-- Personal Information -->
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-6 pb-2 border-b-2 border-gray-200">Personal Information</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                            {{-- First Name --}}
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input
                                    type="text"
                                    name="first_name"
                                    id="first_name"
                                    value="{{ old('first_name', $userProfile->first_name ?? '') }}"
                                    :readonly="!editMode"
                                    placeholder="Enter your first name"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 read-only:bg-slate-50 read-only:text-slate-600 read-only:cursor-not-allowed">
                                @error('first_name')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Last Name --}}
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input
                                    type="text"
                                    name="last_name"
                                    id="last_name"
                                    value="{{ old('last_name', $userProfile->last_name ?? '') }}"
                                    :readonly="!editMode"
                                    placeholder="Enter your last name"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 read-only:bg-slate-50 read-only:text-slate-600 read-only:cursor-not-allowed">
                                @error('last_name')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Phone Number --}}
                            <div>
                                <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input
                                    type="text"
                                    name="phone_number"
                                    id="phone_number"
                                    value="{{ old('phone_number', $userProfile->phone_number ?? '') }}"
                                    :readonly="!editMode"
                                    placeholder="+91 98765 43210"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 read-only:bg-slate-50 read-only:text-slate-600 read-only:cursor-not-allowed">
                                @error('phone_number')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Date of Birth --}}
                            <div>
                                <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                                <input
                                    type="date"
                                    name="date_of_birth"
                                    id="date_of_birth"
                                    value="{{ old('date_of_birth', $userProfile->date_of_birth ?? '') }}"
                                    :readonly="!editMode"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 read-only:bg-slate-50 read-only:text-slate-600 read-only:cursor-not-allowed">
                                @error('date_of_birth')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Gender --}}
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                                <select
                                    name="gender"
                                    id="gender"
                                    :disabled="!editMode"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $userProfile->gender?->value ?? '') === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $userProfile->gender?->value ?? '') === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $userProfile->gender?->value ?? '') === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Address Section -->
                    <div class="pt-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-6 pb-2 border-b-2 border-gray-200">Address Information</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                            {{-- Street --}}
                            <div class="sm:col-span-2">
                                <label for="street_address" class="block text-sm font-medium text-gray-700 mb-2">Street Address</label>
                                <input
                                    type="text"
                                    name="street_address"
                                    id="street_address"
                                    value="{{ old('street_address', $userAddress->street_address ?? '') }}"
                                    :readonly="!editMode"
                                    placeholder="House/Flat No., Street Name"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 read-only:bg-slate-50 read-only:text-slate-600 read-only:cursor-not-allowed">
                                @error('street_address')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- City --}}
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 mb-2">City</label>
                                <input
                                    type="text"
                                    name="city"
                                    id="city"
                                    value="{{ old('city', $userAddress->city ?? '') }}"
                                    :readonly="!editMode"
                                    placeholder="e.g., Bokaro"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 read-only:bg-slate-50 read-only:text-slate-600 read-only:cursor-not-allowed">
                                @error('city')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- State --}}
                            <div>
                                <label for="state" class="block text-sm font-medium text-gray-700 mb-2">State</label>
                                <input
                                    type="text"
                                    name="state"
                                    id="state"
                                    value="{{ old('state', $userAddress->state ?? '') }}"
                                    :readonly="!editMode"
                                    placeholder="e.g., Jharkhand"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 read-only:bg-slate-50 read-only:text-slate-600 read-only:cursor-not-allowed">
                                @error('state')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Postal Code --}}
                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-2">Postal Code</label>
                                <input
                                    type="text"
                                    name="postal_code"
                                    id="postal_code"
                                    value="{{ old('postal_code', $userAddress->postal_code ?? '') }}"
                                    :readonly="!editMode"
                                    placeholder="e.g., 827001"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 read-only:bg-slate-50 read-only:text-slate-600 read-only:cursor-not-allowed">
                                @error('postal_code')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Country (Required) --}}
                            <div>
                                <label for="country" class="block text-sm font-medium text-gray-700 mb-2">
                                    Country <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="country"
                                    id="country"
                                    required
                                    value="{{ old('country', $userAddress->country ?? '') }}"
                                    :readonly="!editMode"
                                    placeholder="e.g., India"
                                    class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 read-only:bg-slate-50 read-only:text-slate-600 read-only:cursor-not-allowed">
                                @error('country')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Bio -->
                    <div class="pt-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-6 pb-2 border-b-2 border-gray-200">About You</h3>
                        <div>
                            <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                            <textarea
                                name="bio"
                                id="bio"
                                rows="5"
                                :readonly="!editMode"
                                placeholder="Tell us a bit about yourself..."
                                class="block w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-base text-slate-700 shadow-sm transition duration-300 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none read-only:bg-slate-50 read-only:text-slate-600 read-only:cursor-not-allowed">{{ old('bio', $userProfile->bio ?? '') }}</textarea>
                            @error('bio')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="pt-8 border-t border-gray-200 mt-8" x-show="editMode" x-transition>
                    <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-4">
                        <button type="button" @click="editMode = false"
                            class="px-6 py-3 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition-all duration-200 shadow-sm hover:shadow focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-6 py-3 border border-transparent rounded-lg text-sm font-semibold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection