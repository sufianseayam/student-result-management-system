@extends('layouts.app')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center">
    <div class="w-full max-w-md animate-fade-up">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-indigo-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
            </div>
            <h2 class="text-3xl font-bold tracking-tight text-slate-900">Welcome back</h2>
            <p class="text-slate-400 mt-2">Sign in to your ResultPortal account</p>
        </div>

        <div class="login-card">
            @if (session('error'))
                <div class="bg-rose-50 text-rose-600 px-4 py-3 rounded-xl text-sm font-medium mb-6 border border-rose-100">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label for="inputEmail" class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="inputEmail" type="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" required />
                    @error('email')
                        <div class="text-rose-500 text-sm mt-2">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-5">
                    <div class="flex justify-between items-center mb-2">
                        <label for="inputPassword" class="block text-sm font-semibold text-slate-700">Password</label>
                    </div>
                    <input class="form-control @error('password') is-invalid @enderror" id="inputPassword" type="password" name="password" placeholder="••••••••" required />
                    @error('password')
                        <div class="text-rose-500 text-sm mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex items-center mb-6">
                    <input class="form-check-input rounded border-slate-300" id="remember" type="checkbox" name="remember" />
                    <label class="ml-2.5 text-sm text-slate-500" for="remember">Keep me signed in</label>
                </div>

                <button class="login-btn" type="submit">
                    Sign In
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="inline ml-2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </form>
        </div>

        <p class="text-center mt-8 text-sm text-slate-400">
            Need an account? <span class="text-indigo-600 font-semibold">Contact your administrator</span>
        </p>
    </div>
</div>
@endsection
