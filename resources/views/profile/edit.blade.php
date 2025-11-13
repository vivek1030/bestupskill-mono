@extends('profile.master')

@section('profile_page_content')

<div class="mx-auto" x-data="{ editMode: false }">

    <!-- Profile Header Card -->
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Profile Settings</h1>
                <p class="mt-1 text-sm text-gray-500">Manage your personal details</p>
            </div>
            <button
                type="button"
                @click="editMode = !editMode"
                x-text="editMode ? 'Cancel' : 'Edit'"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm transition-all"
                :class="editMode ? 'text-gray-700 bg-white border-gray-300 hover:bg-gray-50' : 'text-white bg-blue-600 hover:bg-blue-700'"></button>
        </div>

        <!-- Form Content -->
        <form action="" method="POST" class="px-6 py-6">
            <div class="space-y-8">

                <!-- Personal Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <!-- First Name -->
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                            <input
                                type="text"
                                id="first_name"
                                value="Rahul"
                                :readonly="!editMode"
                                class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                        </div>

                        <!-- Last Name -->
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                            <input
                                type="text"
                                id="last_name"
                                value="Sharma"
                                :readonly="!editMode"
                                class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                        </div>

                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <input
                                type="text"
                                id="username"
                                value="rahul123"
                                :readonly="!editMode"
                                class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                            <input
                                type="tel"
                                id="phone"
                                value="+91 9876543210"
                                :readonly="!editMode"
                                class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                        </div>

                        <!-- Date of Birth -->
                        <div>
                            <label for="dob" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                            <input
                                type="date"
                                id="dob"
                                value="2001-06-15"
                                :readonly="!editMode"
                                class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                        </div>

                        <!-- Gender -->
                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                            <select
                                id="gender"
                                :disabled="!editMode"
                                class="block w-full rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                                <option selected>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>

                    </div>
                </div>

                <!-- Address -->
                <div class="pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Address</h3>
                    <div class="grid grid-cols-1 gap-6">

                        <!-- Street -->
                        <div>
                            <label for="street_address" class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                            <input
                                type="text"
                                id="street_address"
                                value="123 MG Road"
                                :readonly="!editMode"
                                class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                        </div>

                        <!-- City/State/Zip -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                                <input type="text" id="city" value="Mumbai" :readonly="!editMode"
                                    class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm"
                                    :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                            </div>
                            <div>
                                <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State</label>
                                <input type="text" id="state" value="Maharashtra" :readonly="!editMode"
                                    class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm"
                                    :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                            </div>
                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-1">Postal Code</label>
                                <input type="text" id="postal_code" value="400001" :readonly="!editMode"
                                    class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm"
                                    :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                            </div>
                        </div>

                        <!-- Country -->
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                            <input type="text" id="country" value="India" :readonly="!editMode"
                                class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm"
                                :class="editMode ? 'bg-white border-gray-300 text-black' : ''">
                        </div>
                    </div>
                </div>

                <!-- Bio -->
                <div class="pt-6 border-t border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">About You</h3>
                    <textarea
                        id="bio"
                        rows="4"
                        :readonly="!editMode"
                        class="block w-full px-3 py-2 rounded-md border-gray-200 bg-gray-50 text-gray-600 shadow-sm sm:text-sm resize-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                        :class="editMode ? 'bg-white border-gray-300 text-black' : ''">I'm a Computer Science student passionate about web technologies and learning new frameworks.</textarea>
                </div>

            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-gray-200 mt-8" x-show="editMode" x-transition>
                <div class="flex justify-end space-x-3">
                    <button type="button" @click="editMode = false"
                        class="px-5 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-all">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-5 py-2 border border-transparent rounded-md text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition-all">
                        Save Changes
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>

@endsection