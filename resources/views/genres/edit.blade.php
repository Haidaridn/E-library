@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[70vh] bg-gray-100">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl p-8 md:p-12">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20l9-5-9-5-9 5 9 5zm0 0V4m0 16v-8"></path>
                </svg>
                <h1 class="text-2xl font-bold text-gray-800">Edit Genre</h1>
            </div>
            <p class="text-gray-500 text-sm">Update genre information in the library</p>
        </div>

        <!-- Main Form Card -->
        <form action="{{ route('genre.update', $edit->id) }}" method="POST" class="space-y-8">
            @method("PUT")
            @csrf

            <!-- Genre Name Field -->
            <div>
                <label for="name_genre" class="block text-sm font-medium text-gray-700 mb-2">
                    Genre Name
                </label>
                <input
                    type="text"
                    id="name_genre"
                    name="name_genre"
                    value="{{ $edit->name_genre }}"
                    required
                    class="block w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 transition-all duration-200 shadow-sm"
                    placeholder="Enter genre name"
                />
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('genre.index') }}"
                   class="rounded-lg px-5 py-2.5 bg-gray-100 text-gray-700 font-medium hover:bg-gray-200 transition-all duration-150 shadow-sm border border-gray-200">
                    Cancel
                </a>
                <button type="submit"
                        class="rounded-lg px-5 py-2.5 bg-blue-600 text-white font-semibold shadow-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-300 transition-all duration-150">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection