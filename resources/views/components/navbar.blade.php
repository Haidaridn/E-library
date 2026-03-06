@vite('resources/css/app.css', 'resources/js/app.js')

<div class="mx-auto max-w-[1440px] px-4 md:px-6 lg:px-8 pt-6">
    <nav class="rounded-2xl border border-gray-100 bg-white shadow-[0_2px_15px_rgba(0,0,0,0.02)] transition-all duration-300">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="relative flex h-20 items-center justify-between">
                
                <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
                    <button type="button" command="--toggle" commandfor="mobile-menu" class="relative inline-flex items-center justify-center rounded-xl p-2 text-gray-500 hover:bg-gray-100 focus:outline-none transition-all duration-200">
                        <span class="sr-only">Open main menu</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="size-6 in-aria-expanded:hidden">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>

                <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="flex shrink-0 items-center">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-800 shadow-sm">
                            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=white" alt="E-Library" class="h-6 w-auto" />
                        </div>
                        <span class="ml-3 text-xl font-bold tracking-tight text-slate-800 hidden md:block">E-Library</span>
                    </div>

                    <div class="hidden sm:ml-10 sm:block">
                        <div class="flex items-center space-x-1">
                            <a href="#" class="rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white transition-all duration-200">Dashboard</a>
                            <a href="#" class="rounded-xl px-4 py-2.5 text-sm font-medium text-gray-500 transition-all duration-200 hover:bg-gray-50 hover:text-slate-800">Explore</a>
                        </div>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    @guest
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-800 px-6 py-2.5 text-sm font-bold text-white transition-all duration-300 hover:bg-slate-700 active:scale-95">
                        Login
                    </a>
                    @endguest

                    @auth
                    <div class="flex items-center gap-4">
                        <div class="hidden lg:flex flex-col items-end leading-tight">
                            <span class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</span>
                            <span class="text-[11px] text-slate-500 font-medium">{{ Auth::user()->email }}</span>
                        </div>

                        <div class="h-10 w-10 rounded-full border-2 border-slate-100 p-0.5 shadow-sm">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1E293B&color=fff" class="h-full w-full rounded-full object-cover" alt="User Avatar">
                        </div>

                        <form id="logout-form" action="{{ route('auth.actionlogout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                        
                        <a href="{{ route('auth.actionlogout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="inline-flex items-center justify-center rounded-xl bg-rose-50 px-5 py-2.5 text-sm font-bold text-rose-600 transition-all duration-300 hover:bg-rose-600 hover:text-white group">
                            <svg class="w-4 h-4 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Logout
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</div>