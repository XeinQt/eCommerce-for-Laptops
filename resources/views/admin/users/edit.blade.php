@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 md:px-8">
    <div class="py-8">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-cyan-400 hover:text-cyan-300 mb-4 transition-colors duration-200 group">
                <svg class="h-5 w-5 mr-2 transform group-hover:-translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="font-medium">Back to Users</span>
            </a>
            <h1 class="text-4xl font-bold bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500 bg-clip-text text-transparent mb-2">
                Edit User
            </h1>
            <p class="text-gray-400">Update user information and permissions</p>
        </div>
        
        <!-- Edit User Card -->
        <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50">
            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="p-8">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Name Field -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Name</label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $user->name) }}" 
                               required
                               class="w-full rounded-xl border-2 border-gray-600/50 bg-gray-700/30 px-4 py-3 text-sm font-medium text-white placeholder-gray-500 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400/50">
                        @error('name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               value="{{ old('email', $user->email) }}" 
                               required
                               class="w-full rounded-xl border-2 border-gray-600/50 bg-gray-700/30 px-4 py-3 text-sm font-medium text-white placeholder-gray-500 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400/50">
                        @error('email')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Role Field -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-300 mb-2">Role</label>
                        <div class="relative">
                            <select name="role" 
                                    id="role" 
                                    required
                                    class="w-full rounded-xl border-2 border-gray-600/50 bg-gray-700/30 px-4 py-3 pr-10 text-sm font-medium text-white shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400/50 appearance-none cursor-pointer">
                                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="h-5 w-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        @error('role')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="mt-8 pt-6 border-t border-gray-700/50 flex space-x-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white px-6 py-3 rounded-xl hover:from-cyan-600 hover:via-blue-600 hover:to-cyan-700 font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                        Update User
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="flex-1 bg-gray-700/50 text-white px-6 py-3 rounded-xl hover:bg-gray-700 font-semibold border border-gray-600/50 transition-all duration-200 text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Custom dropdown styling for dark theme */
    #role option {
        background-color: #1f2937;
        color: #ffffff;
        padding: 0.5rem;
    }
    
    #role option:checked {
        background-color: #0891b2;
        color: #ffffff;
        font-weight: 700;
    }
</style>
@endpush
@endsection

