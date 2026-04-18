<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ResultPortal — Student Result Management System</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Outfit', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>

    <!-- Custom Design System -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        * { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="glass sticky top-0 z-50 border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-6 py-3.5 flex items-center justify-between">
            <a class="flex items-center gap-2.5 no-underline" href="/">
                <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/></svg>
                </div>
                <span class="text-lg font-bold tracking-tight text-slate-800">ResultPortal</span>
            </a>
            
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-premium bg-indigo-600 text-white hover:bg-indigo-700 shadow-lg shadow-indigo-200/50 no-underline">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors no-underline">Log in</a>
                    <a href="{{ route('login') }}" class="btn-premium bg-indigo-600 text-white hover:bg-indigo-700 shadow-lg shadow-indigo-200/50 no-underline text-sm">
                        Get Started →
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="flex-grow">
        <div class="relative overflow-hidden">
            <!-- Background gradient blobs -->
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-indigo-100 rounded-full filter blur-3xl opacity-30 -translate-y-1/2 translate-x-1/4"></div>
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-purple-100 rounded-full filter blur-3xl opacity-30 translate-y-1/2 -translate-x-1/4"></div>

            <div class="max-w-7xl mx-auto px-6 py-20 lg:py-32 grid lg:grid-cols-2 gap-16 items-center relative z-10">
                <div class="animate-fade-up">
                    <span class="inline-block py-1.5 px-4 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold tracking-widest uppercase mb-6 border border-indigo-100">
                        🎓 Academic Excellence
                    </span>
                    <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold tracking-tight leading-[1.1] text-slate-900 mb-6">
                        Manage results <br/>
                        <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">smarter</span> than ever.
                    </h1>
                    <p class="text-lg text-slate-500 max-w-lg leading-relaxed mb-8">
                        A modern, streamlined portal for students to track their academic progress and for administrators to manage records with precision.
                    </p>

                    <div class="flex flex-wrap gap-4 mb-10">
                        <a href="{{ route('login') }}" class="btn-premium bg-indigo-600 text-white px-8 py-4 text-base hover:bg-indigo-700 shadow-xl shadow-indigo-200/50 no-underline">
                            Get Started Free
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="#features" class="btn-premium bg-white text-slate-700 border border-slate-200 px-8 py-4 text-base hover:shadow-lg hover:border-slate-300 no-underline">
                            Learn More
                        </a>
                    </div>

                    <div class="flex items-center gap-5 pt-8 border-t border-slate-200">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-gradient-to-br from-indigo-400 to-indigo-600 shadow-sm"></div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-gradient-to-br from-purple-400 to-purple-600 shadow-sm"></div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-gradient-to-br from-emerald-400 to-emerald-600 shadow-sm"></div>
                        </div>
                        <p class="text-sm text-slate-500">
                            Trusted by <span class="font-bold text-slate-800">500+</span> students and teachers
                        </p>
                    </div>
                </div>

                <div class="animate-fade-right hero-image-wrap relative">
                    <div class="hero-glow animate-pulse-glow"></div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-white/50 animate-float">
                        <img src="{{ asset('images/hero.png') }}" alt="Academic Success" class="w-full h-auto">
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <section id="features" class="max-w-7xl mx-auto px-6 py-24">
            <div class="text-center mb-16 animate-fade-up">
                <span class="inline-block py-1 px-3 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold tracking-widest uppercase mb-4 border border-indigo-100">Features</span>
                <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-slate-900">Everything you need</h2>
                <p class="text-slate-500 mt-3 max-w-md mx-auto">A complete academic management solution built for modern institutions.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="feature-card animate-fade-up animate-delay-1">
                    <div class="feature-icon indigo" style="background:#eef2ff;color:#6366f1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Admin Portal</h3>
                    <p class="text-slate-500 leading-relaxed">Effortlessly manage students, subjects, and results through a powerful intuitive dashboard.</p>
                </div>

                <div class="feature-card animate-fade-up animate-delay-2">
                    <div class="feature-icon purple" style="background:#f5f3ff;color:#a855f7;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Student Access</h3>
                    <p class="text-slate-500 leading-relaxed">Students can securely view their results and track their academic journey in real-time.</p>
                </div>

                <div class="feature-card animate-fade-up animate-delay-3">
                    <div class="feature-icon emerald" style="background:#ecfdf5;color:#10b981;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Data Security</h3>
                    <p class="text-slate-500 leading-relaxed">Your academic records are safe with our role-based access control and secure database.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-10 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/></svg>
                </div>
                <span class="font-bold text-slate-700">ResultPortal</span>
            </div>
            <p class="text-slate-400 text-sm">© {{ date('Y') }} ResultPortal. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
