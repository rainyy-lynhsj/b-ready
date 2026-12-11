<x-layouts.admin>
    <x-slot name="title">Platform Analytics &amp; Reports — Super Admin</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="mb-2 inline-flex items-center text-xs font-semibold text-teal-800 hover:underline">&larr; Back to Dashboard</a>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">System Performance &amp; Impact Analytics</h1>
                <p class="text-sm text-slate-500 mt-1">Cross-workshop assessment results, teacher certification throughput, and classroom drill reach.</p>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">
        <!-- Interactive Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Assessment Takers -->
            <a href="#assessments-log" 
               class="group bg-white p-5 rounded-2xl border border-slate-200/80 hover:border-slate-300 hover:shadow-md transition block cursor-pointer">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-slate-700">Assessment Takers</span>
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-slate-500 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <p class="text-3xl font-black text-slate-900 mt-2">{{ $totalTakers }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $passedCount }} passed successfully</p>
            </a>

            <!-- Assessment Pass Rate -->
            <a href="#assessments-log" 
               class="group bg-white p-5 rounded-2xl border border-slate-200/80 hover:border-emerald-300 hover:bg-emerald-50/20 hover:shadow-md transition block cursor-pointer">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-emerald-700">Assessment Pass Rate</span>
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-emerald-600 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <p class="text-3xl font-black text-emerald-600 mt-2">{{ $passingRate }}%</p>
                <p class="text-xs text-slate-500 mt-1">Standard benchmark &ge; 75%</p>
            </a>

            <!-- Certificates Issued -->
            <a href="{{ route('admin.certificates.index') }}" 
               class="group bg-white p-5 rounded-2xl border border-slate-200/80 hover:border-indigo-300 hover:bg-indigo-50/20 hover:shadow-md transition block cursor-pointer">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-indigo-700">Certificates Issued</span>
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-indigo-600 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <p class="text-3xl font-black text-indigo-600 mt-2">{{ $certifications->where('status', 'approved')->count() }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $certifications->where('status', 'pending')->count() }} pending sign-off &rarr;</p>
            </a>

            <!-- Students Reached -->
            <a href="#classroom-drills" 
               class="group bg-white p-5 rounded-2xl border border-slate-200/80 hover:border-sky-300 hover:bg-sky-50/20 hover:shadow-md transition block cursor-pointer">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 group-hover:text-sky-700">Students Reached</span>
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-sky-600 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                <p class="text-3xl font-black text-sky-600 mt-2">{{ $totalStudentsImpacted }}</p>
                <p class="text-xs text-slate-500 mt-1">From recorded classroom drills</p>
            </a>
        </div>

        <!-- Recent Attempts & Certifications -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start" id="assessments-log">
            <!-- Certifications Log -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900">Recent Certifications</h3>
                    <a href="{{ route('admin.certificates.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">
                        {{ $certifications->count() }} records &rarr;
                    </a>
                </div>

                <div class="mt-3 divide-y divide-slate-100 text-xs">
                    @forelse ($certifications->take(5) as $cert)
                        <div class="py-3.5 flex items-center justify-between">
                            <div>
                                <p class="font-bold text-slate-900 text-sm">{{ $cert->teacher?->name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $cert->workshop?->title }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold uppercase {{ $cert->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $cert->status }}
                                </span>
                                <p class="text-xs text-slate-400 mt-1">{{ $cert->certified_at ? $cert->certified_at->format('M d, Y') : '' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-slate-400 text-sm">No certifications recorded yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Classroom Implementations Log -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6" id="classroom-drills">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900">Classroom Drill Implementations</h3>
                    <span class="text-xs font-bold text-slate-600">{{ $implementations->count() }} conducted</span>
                </div>

                <div class="mt-3 divide-y divide-slate-100 text-xs">
                    @forelse ($implementations->take(5) as $imp)
                        <div class="py-3.5 flex items-center justify-between">
                            <div>
                                <p class="font-bold text-slate-900 text-sm">{{ $imp->teacher?->name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $imp->workshop?->title }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-sky-100 text-sky-800">
                                    {{ $imp->students_participated }} Students
                                </span>
                                <p class="text-xs text-slate-400 mt-1">{{ $imp->implementation_date?->format('M d, Y') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-slate-400 text-sm">No classroom implementations logged yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
