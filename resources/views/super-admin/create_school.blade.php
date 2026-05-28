@extends('layouts.app')

@section('title', 'Create School')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        <h1 class="text-3xl font-bold text-gray-900 mb-8">Add New School</h1>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <form method="POST" action="{{ route('super-admin.schools.store') }}" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- School Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">School Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('name') border-red-500 @enderror" placeholder="e.g., Monrovia High School" required>
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- School Code -->
                    <div>
                        <label for="school_code" class="block text-sm font-medium text-gray-700 mb-1">School Code *</label>
                        <input type="text" id="school_code" name="school_code" value="{{ old('school_code') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('school_code') border-red-500 @enderror" placeholder="e.g., MRVA-HS-001" required>
                        <p class="mt-1 text-xs text-gray-500">Unique identifier for school portal access</p>
                        @error('school_code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Package -->
                    <div>
                        <label for="package" class="block text-sm font-medium text-gray-700 mb-1">Package *</label>
                        <select id="package" name="package" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('package') border-red-500 @enderror" required>
                            <option value="">Select package...</option>
                            @foreach (App\Models\School::PACKAGES as $key => $label)
                            <option value="{{ $key }}" {{ old('package') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                        @error('package') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">School Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('email') border-red-500 @enderror" placeholder="school@example.com">
                        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Admin Email -->
                    <div>
                        <label for="admin_email" class="block text-sm font-medium text-gray-700 mb-1">Admin Email *</label>
                        <input type="email" id="admin_email" name="admin_email" value="{{ old('admin_email') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('admin_email') border-red-500 @enderror" placeholder="admin@school.com" required>
                        @error('admin_email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('phone') border-red-500 @enderror" placeholder="+231...">
                        @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Principal Name -->
                    <div>
                        <label for="principal_name" class="block text-sm font-medium text-gray-700 mb-1">Principal Name</label>
                        <input type="text" id="principal_name" name="principal_name" value="{{ old('principal_name') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('principal_name') border-red-500 @enderror" placeholder="Full name">
                        @error('principal_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- School Logo -->
                    <div>
                        <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">School Logo</label>
                        <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('logo') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">PNG, JPG, or WebP. Max 2MB.</p>
                        @error('logo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none @error('address') border-red-500 @enderror" placeholder="School location">
                        @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition">
                        Create School
                    </button>
                    <a href="{{ route('super-admin.schools.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-6 rounded-lg transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
