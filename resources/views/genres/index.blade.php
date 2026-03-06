@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f6f8fb] py-8 px-2 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-1">Genres Library</h1>
                <p class="text-gray-500 text-base">Browse and manage all book genres in your library. Add, edit, or remove genres as needed.</p>
            </div>
            <a href="{{route('genre.create')}}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow transition-all focus:outline-none focus:ring-2 focus:ring-blue-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Add Genre
            </a>
        </div>

        <!-- Success Notification -->
        @if (session('success'))
            <script>
                Swal.fire({
                    title: "Success!",
                    text: "{{ session('success') }}",
                    icon: "success"
                });
            </script>
        @endif

        <!-- Genres Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($genres as $item)
            <div class="bg-white rounded-2xl shadow-lg p-6 flex flex-col justify-between transition-transform hover:-translate-y-1 hover:shadow-2xl">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 014-4h4m0 0V7a4 4 0 00-4-4H7a4 4 0 00-4 4v10a4 4 0 004 4h4" /></svg>
                        <span class="text-lg font-semibold text-gray-800">{{$item->name_genre}}</span>
                    </div>
                    @if (!empty($item->description))
                        <p class="text-gray-500 text-sm mb-2">{{$item->description}}</p>
                    @endif
                    @if (isset($item->books_count))
                        <div class="text-xs text-gray-400 mb-2">{{$item->books_count}} books</div>
                    @endif
                </div>
                <div class="flex gap-2 mt-4">
                    <a href="{{route('genre.edit', $item->id)}}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg shadow-sm transition-all focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13h3l8-8a2.828 2.828 0 00-4-4l-8 8v3z" /></svg>
                        Edit
                    </a>
                    <form action="{{route('genre.destroy', $item->id)}}" method="POST" onsubmit="return confirm('Are you sure you want to delete this genre?')">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-100 hover:bg-red-200 text-red-600 font-medium rounded-lg shadow-sm transition-all focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection