@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4">
    <div class="bg-white rounded-xl shadow-lg flex flex-col md:flex-row overflow-hidden">
        <div class="md:w-1/3 w-full flex items-center justify-center p-6 bg-gray-50">
            <img src="{{ $detail->image ? asset('storage/' . $detail->image) : asset('images/default-book.png') }}" alt="Book Cover" class="w-full h-72 object-cover rounded-lg shadow-md">
        </div>
        <div class="md:w-2/3 w-full p-8 flex flex-col justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $detail->judul }}</h1>
                <h2 class="text-lg text-gray-600 mb-4">by <span class="font-semibold text-gray-800">{{ $detail->author->name_author ?? 'Unknown Author' }}</span></h2>
                <div class="flex flex-wrap items-center gap-2 mb-6">
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">{{ $detail->genre->name_genre ?? 'N/A' }}</span>
                    <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">{{ $detail->tahun_terbit ?? 'N/A' }}</span>
                </div>
                <p class="text-gray-700 text-base leading-relaxed mb-8">{{ $detail->sinopsis ?? 'No description available.' }}</p>
            </div>
            <div class="mt-auto">
                <a href="{{ route('books.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition">Back to List</a>
            </div>
        </div>
    </div>
</div>
@endsection