@extends('layouts.app')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Edit Book  = {{ $edit->judul }}</h1>
    <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-5 py-2.5 rounded-lg shadow-sm border border-gray-200 transition-all duration-150">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Back
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
        
    @endif
    <div class="min-h-screen bg-gray-100 flex items-center justify-center py-10">
        <form action="{{ route('books.update', $edit->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
        <div class="w-full max-w-3xl bg-white shadow-xl rounded-2xl p-8">
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Judul buku</label>
                <input type="text" name="judul" value="{{ $edit->judul }}" id="" class="w-full rounded-lg p-3 border-gray-300 focus-ring2 focus:ring-blue-500 focus:outline-none">
            </div>
       
        <div >
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Sinopsis</label>
                <input type="text" name="sinopsis" value="{{ $edit->sinopsis }}" id="" class="w-full rounded-lg p-3 border-gray-300 focus-ring2 focus:ring-blue-500 focus:outline-none">
            </div>
        </div>
        <div >
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Tahun Terbit</label>
                <input type="text" name="tahun" value="{{ $edit->tahun_terbit }}" id="" class="w-full rounded-lg p-3 border-gray-300 focus-ring2 focus:ring-blue-500 focus:outline-none">
            </div>
        
            <div>
                <label class="block mb-2 font-semibold text-gray-700">genre_id</label>
                <select name="id_genre" id="" class="w-full rounded-lg p-3 border-gray-300 focus-ring2
                 focus:ring-blue-500 focus:outline-none">
                <option value="">----genre----</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre->id }}" {{ $genre->id == $edit->id_genre ? 'selected' : '' }}>{{ $genre->name_genre }}</option>
                @endforeach
                </select>
            </div>
    
            <div>
                <label class="block mb-2 font-semibold text-gray-700">author</label>
                <select name="id_author" id="" class="w-full rounded-lg p-3 border-gray-300 focus-ring2 focus:ring-blue-500 focus:outline-none">
                    <option value="">----authors----</option>
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ $author->id == $edit->id_author ? 'selected' : '' }}>{{ $author->name_author }}</option>
                    @endforeach
                </select>
            </div>
             <div class="w-full max-w-3xl bg-white shadow-xl rounded-2xl p-8">
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Book cover</label>
                <input type="file" name="image" id="imageInput" class="w-full rounded-lg p-3 border-gray-300 focus-ring2 focus:ring-blue-500 focus:outline-none">
                <img id="imagePreview" class="mt-4 w-40 rounded-lg shadow hidden">
            </div>
        </div>
        
        <button type="submit" class="px-6 py-2 rounded-lg bg-blue-500 text-white hover:bg-blue-300 transition">Simpan Buku</button>
        </form>
         </div>
    </div>

    <script>
        document.getElementById('imageInput').addEventListener('change', function(event) {
            const preview = document.getElementById('imagePreview');
            if (event) {
                const preview = document.getElementById('imagePreview');
                const file = event.target.files[0];

                if (file) {
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('hidden');
                } 
        
            }
        });
    </script>
    
@endsection