@extends('layouts.app')

@section('content')
@if (session('success'))
    <script>
        Swal.fire({
        title: "Success!",
        text: "{{ session('success') }}",
        icon: "success"
        });
    </script>
@endif

<div class="flex flex-col gap-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-1">Books Library</h1>
            <p class="text-gray-500 text-sm">Manage and explore books in the e-library system</p>
        </div>
        <a href="{{ route('books.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg shadow transition-all duration-150 mt-4 md:mt-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Book
        </a>
    </div>

    <!-- Books Grid Section -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($books as $book)
        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-200 p-6 flex flex-col justify-between min-h-[340px]">
            <div>
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-20 h-28 flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->judul }}" class="object-cover w-full h-full">
                        @else
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h2 class="text-xl font-semibold text-gray-800 mb-1">{{ $book->judul }}</h2>
                        <div class="text-xs text-blue-600 mb-1">{{ $book->genre->name_genre ?? '-' }}</div>
                        <div class="text-xs text-gray-500 mb-1">By {{ $book->author->name_author ?? '-' }}</div>
                    </div>
                </div>
                <div class="text-gray-500 text-sm mb-2 line-clamp-3">{{ $book->sinopsis }}</div>
                <div class="flex items-center gap-2 text-xs text-gray-400 mb-2">
                    <span>Year: {{ $book->tahun_terbit }}</span>
                </div>
            </div>
            <div class="flex gap-2 mt-4 justify-center items-center">
                <a href="{{ route('books.detail', $book->id) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all text-sm font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm6 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Detail
                </a>
                <a href="{{ route('books.edit', $book->id) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-all text-sm font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a4 4 0 01-1.414.94l-4.243 1.415 1.415-4.243a4 4 0 01.94-1.414z"/></svg>
                    Edit
                </a>
                <form action="{{ route('books.delete', $book->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1 px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-all text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection