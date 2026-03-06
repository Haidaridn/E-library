<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | E-Book Digital Library</title>
    @vite('resources/css/app.css', 'resources/js/app.js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
    </style>
</head>
<body class="bg-[#F8F9FA] text-slate-800 font-sans min-h-screen flex items-center justify-center p-4">

    @if (session('error'))
    <script>
        Swal.fire({
            icon: "error",
            title: "Login Failed",
            text: "{{ session('error') }}",
            confirmButtonColor: '#1E293B'
        });
    </script>
    @endif

    <div class="w-full max-w-[440px] animate-fade-in-up">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-white rounded-2xl mb-4 shadow-sm border border-gray-100">
                <svg class="w-7 h-7 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Welcome Back</h1>
            <p class="text-slate-500 mt-2 text-sm">Log in to continue your reading journey.</p>
        </div>

        <div class="bg-white p-8 md:p-10 rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-50">
            <form action="{{ route('auth.actionlogin') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="space-y-2">
                    <label for="email" class="text-xs font-bold text-slate-500 uppercase tracking-widest ml-1">Email Address</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-slate-800 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path></svg>
                        </div>
                        <input type="email" name="email" id="email" required
                            class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-transparent rounded-2xl text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-slate-200 focus:ring-4 focus:ring-slate-50 transition-all"
                            placeholder="example@mail.com">
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center ml-1">
                        <label for="password" class="text-xs font-bold text-slate-500 uppercase tracking-widest">Password</label>
                        <a href="#" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition">Forgot?</a>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-slate-800 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" name="password" id="password" required
                            class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-transparent rounded-2xl text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-slate-200 focus:ring-4 focus:ring-slate-50 transition-all"
                            placeholder="••••••••">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" 
                        class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-4 rounded-2xl shadow-xl shadow-slate-200 transform transition-all active:scale-[0.98]">
                        Sign In
                    </button>
                </div>
            </form>

            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
                <div class="relative flex justify-center text-[10px] uppercase tracking-widest font-bold text-gray-400">
                    <span class="bg-white px-4">New to our platform?</span>
                </div>
            </div>

            <a href="{{ route('auth.register') }}" class="block w-full text-center py-3.5 border-2 border-gray-100 text-slate-600 font-bold rounded-2xl hover:bg-gray-50 transition-colors">
                Create Free Account
            </a>
        </div>

        <p class="text-center text-gray-400 text-[11px] mt-10 font-medium">
            &copy; 2026 E-BOOK DASHBOARD &bull; ALL RIGHTS RESERVED
        </p>
    </div>

</body>
</html>