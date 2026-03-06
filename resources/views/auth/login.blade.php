<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - E-Book System</title>
    @vite('resources/css/app.css', 'resources/js/app.js')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F8F9FA] antialiased">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-[440px]">
            <div class="flex items-center justify-center gap-3 mb-8">
                <div class="bg-slate-800 p-2 rounded-xl shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <span class="text-2xl font-extrabold text-slate-800 tracking-tight">E-Book</span>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-[0_8px_40px_rgba(0,0,0,0.04)] p-8 md:p-12 border border-gray-50">
                <div class="mb-10 text-center">
                    <h1 class="text-2xl font-bold text-slate-800 mb-2">Welcome Back</h1>
                    <p class="text-sm text-gray-400 font-medium">Please enter your details to sign in</p>
                </div>

                @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 rounded-2xl border border-red-100 flex items-center gap-3 text-red-600 text-sm">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                <form action="{{ route('auth.actionlogin') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-widest mb-2 ml-1">Email Address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-slate-800 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path></svg>
                            </div>
                            <input type="email" name="email" id="email" required
                                class="w-full pl-12 pr-4 py-4 bg-gray-50 border-transparent rounded-2xl text-sm focus:bg-white focus:border-slate-300 focus:ring-0 transition-all duration-200 placeholder-gray-300"
                                placeholder="name@company.com">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-widest">Password</label>
                            <a href="#" class="text-[11px] font-bold text-blue-600 hover:text-blue-700 transition-colors">Forgot Password?</a>
                        </div>
                        <div class="relative group border-none">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-slate-800 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input type="password" name="password" id="password" required
                                class="w-full pl-12 pr-4 py-4 bg-gray-50 border-transparent rounded-2xl text-sm focus:bg-white focus:border-slate-300 focus:ring-0 transition-all duration-200 placeholder-gray-300"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <div class="flex items-center px-1">
                        <input type="checkbox" id="remember" class="w-4 h-4 text-slate-800 border-gray-300 rounded focus:ring-slate-800 cursor-pointer">
                        <label for="remember" class="ml-2 text-sm text-gray-500 cursor-pointer select-none">Remember this device</label>
                    </div>

                    <button type="submit" 
                        class="w-full bg-slate-800 text-white py-4 rounded-2xl font-bold text-sm shadow-xl shadow-slate-200 hover:bg-slate-700 hover:-translate-y-0.5 transition-all duration-200 active:scale-[0.98]">
                        Sign In to Dashboard
                    </button>
                </form>

                <div class="mt-10 pt-8 border-t border-gray-50 text-center">
                    <p class="text-sm text-gray-400 font-medium">
                        Don't have an account? 
                        <a href="{{ route('auth.register') }}" class="text-blue-600 font-bold hover:underline underline-offset-4 decoration-2 transition-all ml-1">Create Account</a>
                    </p>
                </div>
            </div>
            
            <p class="mt-8 text-center text-[11px] text-gray-300 font-medium uppercase tracking-[0.2em]">
                &copy; 2026 E-Book Library Management System
            </p>
        </div>
    </div>
</body>
</html>