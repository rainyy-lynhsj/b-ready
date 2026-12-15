<x-layouts.trainer>
    <x-slot name="title">Teacher Training Progress — B-READY</x-slot>

    <div class="border-b border-slate-200/80 bg-white">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-2 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('trainer.workshops.index') }}" class="font-medium hover:text-emerald-600">Workshops</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('trainer.workshops.show', $workshop) }}" class="max-w-xs truncate font-medium hover:text-emerald-600">{{ $workshop->title }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="font-semibold text-slate-800">Progress</span>
            </nav>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Teacher Training Progress</h1>
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $workshop->status === 'published' ? 'bg-emerald-100 text-emerald-800' : ($workshop->status === 'unpublished' ? 'bg-slate-100 text-slate-700' : 'bg-amber-100 text-amber-800') }}">
                    {{ ucfirst($workshop->status) }}
                </span>
            </div>
            <p class="mt-1 text-sm text-slate-500">Required module completion and final assessment status for each participant.</p>
        </div>
    </div>

    @include('trainer.workshops._navigation', ['workshop' => $workshop, 'activeTab' => 'progress'])

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6">
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            @if ($participants->isEmpty())
                <div class="p-10 text-center text-sm text-slate-500">No participants are registered or invited for this workshop.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Teacher</th>
                                <th class="px-5 py-3.5 text-left">Participation</th>
                                <th class="px-5 py-3.5 text-left">Required Modules</th>
                                <th class="px-5 py-3.5 text-left">Final Assessment</th>
                                <th class="px-5 py-3.5 text-left">Training Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($participants as $participant)
                                <tr>
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-slate-900">{{ $participant->teacher->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $participant->teacher->email }}</div>
                                    </td>
                                    <td class="px-5 py-4 capitalize">{{ $participant->enrollment->status }}</td>
                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-slate-900">{{ $participant->completed_required }} / {{ $participant->required_count }}</div>
                                        <div class="mt-1 h-1.5 w-32 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full bg-emerald-500" style="width: {{ $participant->module_percentage }}%"></div>
                                        </div>
                                        <div class="mt-1 text-xs text-slate-500">{{ $participant->module_percentage }}% complete</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($participant->latest_attempt)
                                            <div class="font-semibold {{ $participant->latest_attempt->result === 'passed' ? 'text-emerald-700' : 'text-rose-700' }}">
                                                {{ ucfirst($participant->latest_attempt->result) }} — {{ $participant->latest_attempt->percentage }}%
                                            </div>
                                            <div class="text-xs text-slate-500">Attempt {{ $participant->latest_attempt->attempt_number }} of {{ $participant->attempt_count }}</div>
                                        @else
                                            <span class="text-slate-600">
                                                @if (! $participant->assessment_published)
                                                    Assessment not published
                                                @else
                                                    {{ $participant->eligible_for_final ? 'Eligible' : 'Locked until modules are complete' }}
                                                @endif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $participant->certification ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $participant->training_status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-bold text-slate-900">Module Quiz Attempt Recovery</h2>
                <p class="mt-1 text-xs text-slate-500">Reset failed attempts for a teacher if additional attempts should be allowed.</p>
            </div>
            @foreach ($participants as $participant)
                @foreach ($participant->module_attempts as $moduleAttempt)
                    @if ($moduleAttempt->attempt_count > 0)
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 last:border-b-0">
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $participant->teacher->name }} — {{ $moduleAttempt->module->title }}</p>
                                <p class="mt-1 text-xs {{ $moduleAttempt->exhausted ? 'text-rose-700' : 'text-slate-500' }}">
                                    {{ $moduleAttempt->attempt_count }} / {{ $moduleAttempt->assessment->max_attempts }} attempts
                                    @if ($moduleAttempt->latest_attempt)
                                        · Latest result: {{ ucfirst($moduleAttempt->latest_attempt->result) }}
                                    @endif
                                </p>
                            </div>
                            @if ($moduleAttempt->exhausted)
                                <form method="POST"
                                      action="{{ route('trainer.workshops.modules.reset-quiz', [$workshop, $moduleAttempt->module, $participant->teacher]) }}"
                                      onsubmit="return confirm('Reset failed quiz attempts for this teacher and module?');">
                                    @csrf
                                    <button type="submit"
                                            class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-2 text-xs font-bold text-amber-800 hover:bg-amber-100">
                                        Reset Quiz Attempts
                                    </button>
                                </form>
                            @else
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                    No reset needed
                                </span>
                            @endif
                        </div>
                    @endif
                @endforeach
            @endforeach
        </div>
    </div>
</x-layouts.trainer>
