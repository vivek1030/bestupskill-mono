@extends('profile.master')

@section('profile_page_content')

<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8" x-data="{ editMode: false }">
    <div class="max-w-4xl mx-auto">
        
        <!-- Profile Header Card -->
        <div class="bg-white shadow rounded-lg mb-6">
            <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Profile Settings</h1>
                    <p class="mt-1 text-sm text-gray-500">Manage your personal information and contact details</p>
                </div>
                <button 
                    type="button" 
                    @click="editMode = !editMode"
                    x-text="editMode ? 'Cancel' : 'Edit'"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm transition-all"
                    :class="editMode ? 'text-gray-700 bg-white border-gray-300 hover:bg-gray-50' : 'text-white bg-blue-600 hover:bg-blue-700'"
                ></button>
            </div>

            <!-- Form Content -->
            <form action="" method="POST" class="px-6 py-6">
                @csrf
                @method('PUT')

                <div class="space-y-8">
                    
                    <!-- Personal Information Section -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            
                            <!-- First Name -->
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                                <input 
                                    type="text" 
                                    id="first_name" 
                                    name="first_name" 
                                    value="{{ old('first_name', $user->first_name ?? '') }}"
                                    :readonly="!editMode"
                                    class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    :class="editMode ? 'border-gray-300 bg-white' : 'border-gray-200 bg-gray-50 text-gray-600'"
                                >
                                @error('first_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Last Name -->
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                                <input 
                                    type="text" 
                                    id="last_name" 
                                    name="last_name" 
                                    value="{{ old('last_name', $user->last_name ?? '') }}"
                                    :readonly="!editMode"
                                    class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    :class="editMode ? 'border-gray-300 bg-white' : 'border-gray-200 bg-gray-50 text-gray-600'"
                                >
                                @error('last_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email', $user->email ?? '') }}"
                                    :readonly="!editMode"
                                    class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    :class="editMode ? 'border-gray-300 bg-white' : 'border-gray-200 bg-gray-50 text-gray-600'"
                                >
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    value="{{ old('phone', $user->phone ?? '') }}"
                                    :readonly="!editMode"
                                    class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    :class="editMode ? 'border-gray-300 bg-white' : 'border-gray-200 bg-gray-50 text-gray-600'"
                                >
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <!-- Address Section -->
                    <div class="pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Address</h3>
                        <div class="grid grid-cols-1 gap-6">
                            
                            <!-- Street Address -->
                            <div>
                                <label for="street_address" class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                                <input 
                                    type="text" 
                                    id="street_address" 
                                    name="street_address" 
                                    value="{{ old('street_address', $user->street_address ?? '') }}"
                                    :readonly="!editMode"
                                    placeholder="House number and street name"
                                    class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    :class="editMode ? 'border-gray-300 bg-white placeholder-gray-400' : 'border-gray-200 bg-gray-50 text-gray-600 placeholder-gray-500'"
                                >
                                @error('street_address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Address Line 2 (Optional) -->
                            <div>
                                <label for="address_line_2" class="block text-sm font-medium text-gray-700 mb-1">
                                    Apartment, Suite, etc. <span class="text-gray-500 text-xs">(Optional)</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="address_line_2" 
                                    name="address_line_2" 
                                    value="{{ old('address_line_2', $user->address_line_2 ?? '') }}"
                                    :readonly="!editMode"
                                    placeholder="Apartment, suite, unit, building, floor, etc."
                                    class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    :class="editMode ? 'border-gray-300 bg-white placeholder-gray-400' : 'border-gray-200 bg-gray-50 text-gray-600 placeholder-gray-500'"
                                >
                                @error('address_line_2')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                                
                                <!-- City -->
                                <div>
                                    <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                                    <input 
                                        type="text" 
                                        id="city" 
                                        name="city" 
                                        value="{{ old('city', $user->city ?? '') }}"
                                        :readonly="!editMode"
                                        class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                        :class="editMode ? 'border-gray-300 bg-white' : 'border-gray-200 bg-gray-50 text-gray-600'"
                                    >
                                    @error('city')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- State/Province -->
                                <div>
                                    <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State/Province</label>
                                    <input 
                                        type="text" 
                                        id="state" 
                                        name="state" 
                                        value="{{ old('state', $user->state ?? '') }}"
                                        :readonly="!editMode"
                                        class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                        :class="editMode ? 'border-gray-300 bg-white' : 'border-gray-200 bg-gray-50 text-gray-600'"
                                    >
                                    @error('state')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Postal Code -->
                                <div>
                                    <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-1">Postal Code</label>
                                    <input 
                                        type="text" 
                                        id="postal_code" 
                                        name="postal_code" 
                                        value="{{ old('postal_code', $user->postal_code ?? '') }}"
                                        :readonly="!editMode"
                                        class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                        :class="editMode ? 'border-gray-300 bg-white' : 'border-gray-200 bg-gray-50 text-gray-600'"
                                    >
                                    @error('postal_code')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            <!-- Country -->
                            <div>
                                <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                                <input 
                                    type="text" 
                                    id="country" 
                                    name="country" 
                                    value="{{ old('country', $user->country ?? 'India') }}"
                                    :readonly="!editMode"
                                    class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    :class="editMode ? 'border-gray-300 bg-white' : 'border-gray-200 bg-gray-50 text-gray-600'"
                                >
                                @error('country')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <!-- Additional Information Section -->
                    <div class="pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Additional Information</h3>
                        <div>
                            <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                            <textarea 
                                id="bio" 
                                name="bio" 
                                rows="4"
                                :readonly="!editMode"
                                placeholder="Write a brief description about yourself..."
                                class="block w-full px-3 py-2 rounded-md shadow-sm transition-all duration-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm resize-none"
                                :class="editMode ? 'border-gray-300 bg-white placeholder-gray-400' : 'border-gray-200 bg-gray-50 text-gray-600 placeholder-gray-500'"
                            >{{ old('bio', $user->bio ?? '') }}</textarea>
                            @error('bio')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                </div>

                <!-- Action Buttons -->
                <div class="pt-6 border-t border-gray-200 mt-8" x-show="editMode" x-transition>
                    <div class="flex justify-end space-x-3">
                        <button 
                            type="button"
                            @click="editMode = false"
                            class="px-5 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            class="px-5 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all"
                        >
                            Save Changes
                        </button>
                    </div>
                </div>

            </form>
        </div>

    </div>
</div>

@endsection
