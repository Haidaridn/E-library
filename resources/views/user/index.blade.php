<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite('resources/css/app.css', 'resources/js/app.js')
    <title>E-Book Dashboard</title>
    <style>
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</head>
<body class="bg-[#F8F9FA] text-gray-800 font-sans">

    <x-navbar></x-navbar>

    @if (session('success'))
    <script>
        Swal.fire({
            title: "Success!",
            text: "{{ session('success') }}",
            icon: "success",
            confirmButtonColor: '#1E293B'
        });
    </script>
    @endif
    
    @if (session('error'))
    <script>
        Swal.fire({
            title: "Error!",
            text: "{{ session('error') }}",
            icon: "error",
            confirmButtonColor: '#1E293B'
        });
    </script>
    @endif

    <div class="max-w-[1440px] mx-auto p-4 md:p-6 lg:p-8">
        
        <header class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-8 bg-white p-4 rounded-2xl shadow-[0_2px_15px_rgba(0,0,0,0.02)]">
    
    <form action="{{ route('home') }}" method="GET" class="relative w-full max-w-md">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
        <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}" 
            class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-transparent rounded-xl text-sm focus:bg-white focus:border-slate-300 focus:ring-0 transition-colors" 
            placeholder="Search books, authors, or genres..."
        >
        
        @if(request('search'))
            <a href="{{ route('home') }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </a>
        @endif
    </form>
    <div class="flex items-center gap-4">
        ...
    </div>
</header>

        <div class="flex flex-col xl:flex-row gap-8">
            
            <main class="flex-1 bg-white p-6 md:p-8 rounded-3xl shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
                
                <div class="flex items-center justify-between mb-8 overflow-x-auto pb-2">
                    <div class="flex gap-2">
                        <button class="px-5 py-2 bg-slate-800 text-white text-sm font-medium rounded-full shadow-sm">Popular</button>
                        <button class="px-5 py-2 text-gray-500 hover:bg-gray-100 text-sm font-medium rounded-full transition">Top Selling</button>
                        <button class="px-5 py-2 text-gray-500 hover:bg-gray-100 text-sm font-medium rounded-full transition">Following</button>
                        <button class="px-5 py-2 text-gray-500 hover:bg-gray-100 text-sm font-medium rounded-full transition">New</button>
                    </div>
                    <button class="text-blue-600 text-sm font-medium flex items-center gap-1 hover:text-blue-700 whitespace-nowrap">
                        Next <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-6 gap-y-10">
                    @foreach ($books as $book)
                    <a href="{{ route('books.detailuser', $book->id) }}" class="group block relative rounded-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="w-full aspect-[3/4] rounded-xl overflow-hidden mb-4 shadow-sm group-hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                            <img alt="{{$book->judul}}" src="{{asset('storage/'. $book->image)}}" class="w-full h-full object-cover">
                        </div>
                        
                        <h3 class="font-bold text-slate-800 text-base line-clamp-1 leading-tight">{{$book->judul}}</h3>
                        <p class="text-sm text-gray-500 mt-1.5 line-clamp-1">{{$book->author->name_author}}</p>
                        
                        <div class="flex items-center justify-between mt-3 opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="text-xs font-medium bg-gray-100 text-gray-600 px-3 py-1 rounded-full">{{$book->genre->name_genre}}</span>
                            <span class="text-xs text-gray-400">{{$book->tahun_terbit}}</span>
                        </div>
                    </a>
                    @endforeach
                </div>

                <div class="mt-16 pt-10 border-t border-gray-100">
                    <h3 class="text-lg font-bold text-slate-800 mb-6">Continue Reading</h3>
                    <div class="space-y-6">
                        @foreach ($books->take(3) as $index => $book)
                        <a href="{{ route('books.detailuser', $book->id) }}" class="flex items-center gap-5 group cursor-pointer p-2 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-12 h-16 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0 shadow-sm transition-transform group-hover:scale-105">
                                <img src="{{asset('storage/'. $book->image)}}" class="w-full h-full object-cover" alt="{{$book->judul}}">
                            </div>
                            
                            <div class="flex-1">
                                <div class="flex justify-between items-end text-sm mb-2">
                                    <div>
                                        <h4 class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors line-clamp-1">{{$book->judul}}</h4>
                                        <p class="text-xs text-gray-500">{{$book->author->name_author}}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-gray-400 text-xs">Page {{ 10 + ($index * 5) }} • <b class="text-slate-700">{{ 30 + ($index * 22) }}% complete</b></span>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                                    <div class="bg-slate-800 h-2 rounded-full transition-all duration-1000" style="width: {{ 30 + ($index * 22) }}%"></div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

            </main>

            <aside class="w-full xl:w-80 space-y-8 flex-shrink-0">
                <div class="bg-white p-6 rounded-3xl shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
                    <h3 class="font-bold text-slate-800 mb-6">Trending Author</h3>
                    <div class="space-y-5">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name=James+Elijah&background=random" class="w-10 h-10 rounded-full" alt="author">
                                <span class="text-sm font-medium text-slate-700">James Elijah</span>
                            </div>
                            <button class="px-4 py-1.5 text-xs font-medium text-slate-600 bg-gray-50 hover:bg-slate-800 hover:text-white rounded-full transition-colors">Follow</button>
                        </div>
                        </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
                    <h3 class="font-bold text-slate-800 mb-6">Popular Blogs</h3>
                    <div class="space-y-5">
                        <div class="flex gap-4 group cursor-pointer">
                            <div class="w-16 h-16 rounded-xl bg-gray-100 flex-shrink-0 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=200&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" alt="blog">
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800 leading-snug mb-1 group-hover:text-blue-600 transition-colors">The Week All you need to know about</h4>
                                <p class="text-[11px] text-gray-500 mb-1">Published by Sheita</p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>
</html>