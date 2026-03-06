@extends('layouts.app')

@section('content')


<div class="flex flex-col items-center justify-center min-h-[70vh] bg-gray-100 py-8">
    <div class="w-full max-w-3xl mx-auto">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Author Details</h1>
                <p class="text-gray-500 text-sm">View detailed information about this author</p>
            </div>
            <div class="flex gap-2 mt-4 md:mt-0">
                <a href="{{ route('authors.edit', $writter->id) }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a4 4 0 01-1.414.94l-4.243 1.415 1.415-4.243a4 4 0 01.94-1.414z"/></svg>
                    Edit Author
                </a>
                <a href="{{ route('authors.index') }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-5 py-2.5 rounded-lg shadow-sm border border-gray-200 transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Back
                </a>
            </div>
        </div>

        <!-- Main Content Layout -->
        <div class="grid grid-cols-1 gap-8">
            <!-- Author Profile Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center">
                <div class="flex flex-col items-center mb-6">
                    <div class="w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-3xl font-bold mb-4">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-1">{{$writter->name_author}}</h2>
                    <span class="bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded-full mb-2">Age: {{$writter->age_author}}</span>
                </div>
                <div class="w-full text-center">
                    <div class="mb-4">
                        <span class="block text-gray-500 text-sm font-medium mb-1">Address</span>
                        <p class="text-lg text-gray-700">{{$writter->alamat}}</p>
                    </div>
                    <div class="mb-2">
                        <span class="block text-gray-500 text-sm font-medium mb-1">Joined</span>
                        <p class="text-gray-600 text-sm">{{$writter->created_at->format('d M Y')}}</p>
                    </div>
                </div>
            </div>

            <!-- Author Books Section (if available) -->
            @if(isset($writter->books) && count($writter->books))
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Books by this Author</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($writter->books as $book)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 p-5 flex flex-col items-center">
                        @if(isset($book->image))
                        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->judul }}" class="w-24 h-32 object-cover rounded mb-3">
                        @else
                        <div class="w-24 h-32 bg-gray-200 rounded mb-3 flex items-center justify-center text-gray-400">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        @endif
                        <div class="text-center">
                            <h4 class="text-base font-bold text-gray-800 mb-1">{{ $book->judul }}</h4>
                            @if(isset($book->genre) && isset($book->genre->name_genre))
                            <div class="text-xs text-blue-600 mb-1">{{ $book->genre->name_genre }}</div>
                            @endif
                            @if(isset($book->sinopsis))
                            <p class="text-xs text-gray-500 line-clamp-3">{{ $book->sinopsis }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection