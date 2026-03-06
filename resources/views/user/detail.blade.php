<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $detail->judul }} - Detail Buku</title>
    @vite('resources/css/app.css', 'resources/js/app.js')
</head>
<body class="bg-[#F8F9FA] text-gray-800">
    <x-navbar></x-navbar>

    <div class="max-w-[1440px] mx-auto p-4 md:p-6 lg:p-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-slate-800 mb-8 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <span class="font-medium">Back to Dashboard</span>
        </a>

        <div class="bg-white rounded-3xl shadow-[0_4px_24px_rgba(0,0,0,0.02)] overflow-hidden">
            <div class="flex flex-col md:flex-row gap-8 p-6 md:p-10">
                <div class="w-full md:w-1/3 lg:w-1/4">
                    <div class="aspect-[3/4] rounded-2xl overflow-hidden shadow-lg border border-gray-100">
                        <img src="{{ asset('storage/' . $detail->image) }}" alt="{{ $detail->judul }}" class="w-full h-full object-cover">
                    </div>
                </div>

                <div class="flex-1">
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-xs font-bold uppercase tracking-wider">
                            {{ $detail->genre->name_genre }}
                        </span>
                        <span class="px-4 py-1.5 bg-gray-100 text-gray-600 rounded-full text-xs font-bold uppercase tracking-wider">
                            Tahun {{ $detail->tahun_terbit }}
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-black text-slate-800 mb-2">{{ $detail->judul }}</h1>
                    <p class="text-lg text-gray-500 mb-6 italic">By {{ $detail->author->name_author }}</p>

                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-3">Synopsis</h3>
                        <p class="text-gray-600 leading-relaxed text-justify">
                            {{ $detail->sinopsis }}
                        </p>
                    </div>

                    <div class="mt-10 flex flex-wrap gap-4">
                        <button class="px-8 py-3 bg-slate-800 text-white rounded-xl font-bold shadow-lg shadow-slate-200 hover:bg-slate-700 transition-all active:scale-95">
                            Start Reading
                        </button>
                        <button class="px-8 py-3 border-2 border-gray-200 text-gray-600 rounded-xl font-bold hover:bg-gray-50 transition-all">
                            Add to Bookmark
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>