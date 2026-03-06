@extends('layouts.app')

@section('content')


<div class="flex flex-col items-center justify-center min-h-[70vh] bg-gray-100">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl p-8 md:p-10">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Edit Author</h1>
                <p class="text-gray-500 text-sm">Update author information in the e-library system</p>
            </div>
            <a href="{{ route('authors.index') }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-5 py-2.5 rounded-lg shadow-sm border border-gray-200 transition-all duration-150 mt-4 md:mt-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Back
            </a>
        </div>

        <!-- Main Form Card -->
        <form action="{{ route('authors.update', $edit->id) }}" method="POST" class="space-y-7">
            @csrf
            @method("PUT")
            <!-- Author Name -->
            <div>
                <label for="name_author" class="block text-sm font-medium text-gray-700 mb-2">Author Name</label>
                <input type="text" name="name_author" id="name_author" value="{{$edit->name_author}}" required class="block w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 shadow-sm" placeholder="Enter author name">
            </div>
            <!-- Age -->
            <div>
                <label for="age_author" class="block text-sm font-medium text-gray-700 mb-2">Age</label>
                <input type="number" name="age_author" id="age_author" value="{{$edit->age_author}}" required class="block w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 shadow-sm" placeholder="Enter author age">
            </div>
            <!-- Address -->
            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                <input type="text" name="alamat" id="alamat" value="{{$edit->alamat}}" required class="block w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 shadow-sm" placeholder="Enter address">
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('authors.index') }}" class="rounded-lg px-5 py-2.5 bg-gray-100 text-gray-700 font-medium hover:bg-gray-200 transition-all duration-150 shadow-sm border border-gray-200">
                    Cancel
                </a>
                <button type="submit" class="rounded-lg px-5 py-2.5 bg-blue-600 text-white font-semibold shadow-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-300 transition-all duration-150">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
    
@endsection