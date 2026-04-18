@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Admin Dashboard</h1>
            <p class="text-slate-500 mt-1">overview of institutional performance</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.marks.create') }}" class="btn-premium bg-indigo-600 text-white hover:bg-indigo-700 shadow-lg shadow-indigo-200/50 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                Add New Marks
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid md:grid-cols-3 gap-6">
        <div class="premium-card border-l-4 border-l-indigo-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Total Students</p>
                    <h2 class="text-4xl font-bold text-slate-900 mt-2">{{ $totalStudents ?? 0 }}</h2>
                </div>
                <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-indigo-600 font-medium">
                <span>View all students</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-1"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>
        </div>

        <div class="premium-card border-l-4 border-l-emerald-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Passed Students</p>
                    <h2 class="text-4xl font-bold text-slate-900 mt-2">{{ $passedStudents ?? 0 }}</h2>
                </div>
                <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-emerald-600 font-medium">
                <span>Performance: {{ $totalStudents > 0 ? round(($passedStudents/$totalStudents)*100, 1) : 0 }}%</span>
            </div>
        </div>

        <div class="premium-card border-l-4 border-l-rose-500">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Failed Students</p>
                    <h2 class="text-4xl font-bold text-slate-900 mt-2">{{ $failedStudents ?? 0 }}</h2>
                </div>
                <div class="p-3 bg-rose-50 rounded-xl text-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-rose-600 font-medium">
                <span>Requires attention</span>
            </div>
        </div>
    </div>

    <!-- Quick Navigation -->
    <div class="grid md:grid-cols-2 gap-8">
        <div class="premium-card">
            <h3 class="text-xl font-bold text-slate-800 mb-4">Quick Management</h3>
            <div class="grid gap-3">
                <a href="{{ route('admin.students.index') }}" class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100 hover:border-indigo-200 hover:bg-indigo-50/30 transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-white rounded-lg shadow-sm text-slate-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        </div>
                        <span class="font-semibold text-slate-700">Manage Students</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all"><path d="m9 18 6-6-6-6"/></svg>
                </a>
                
                <a href="{{ route('admin.subjects.index') }}" class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100 hover:border-indigo-200 hover:bg-indigo-50/30 transition-all group">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-white rounded-lg shadow-sm text-slate-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </div>
                        <span class="font-semibold text-slate-700">Manage Subjects</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            </div>
        </div>

        <div class="premium-card">
            <h3 class="text-xl font-bold text-slate-800 mb-4">System Utilities</h3>
            <div class="p-6 bg-indigo-600 rounded-2xl text-white relative overflow-hidden group">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-all duration-700"></div>
                <h4 class="text-lg font-bold mb-2">Technical Dashboard</h4>
                <p class="text-indigo-100 text-sm mb-4">Access raw database management and system logs.</p>
                <a href="/adminer" target="_blank" class="inline-flex items-center gap-2 bg-white text-indigo-600 px-4 py-2 rounded-xl text-sm font-bold shadow-sm hover:bg-indigo-50 transition-all">
                    Open Adminer
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
