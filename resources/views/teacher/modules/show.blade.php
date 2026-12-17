<x-dynamic-component component="layouts.teacher">
    <x-slot name="title">Module {{ $currentModuleSequence }}: {{ $module->title }}</x-slot>

    <!-- Header Banner (Full Width) -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-6 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2">
                    <a href="{{ route('teacher.workshops.show', $workshop) }}" class="hover:text-emerald-600 transition font-medium">
                        {{ $workshop->title }}
                    </a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold">Module {{ $currentModuleSequence }}</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Module {{ $currentModuleSequence }}: {{ $module->title }}</h1>
            </div>
            <div>
                <a href="{{ route('teacher.workshops.show', $workshop) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition shadow-xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Workshop
                </a>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">
        @if ($quizResult && (int) ($quizResult['module_id'] ?? 0) !== (int) $module->id)
            <div class="rounded-2xl border p-5 {{ $quizResult['passed'] ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-rose-200 bg-rose-50 text-rose-900' }}">
                <h2 class="font-bold">
                    {{ $quizResult['passed'] ? 'Quiz passed' : 'Quiz not passed yet' }}
                    &mdash; {{ number_format($quizResult['percentage'], 2) }}%
                </h2>
                <p class="mt-1 text-sm">
                    Score {{ $quizResult['score'] }} / {{ $quizResult['total_points'] }} points.
                    Passing score: {{ $quizResult['passing_score'] }}%.
                    @if ($quizResult['passed'] && ! empty($quizResult['next_module_title']))
                        {{ $quizResult['next_module_title'] }} is now unlocked.
                    @elseif (! $quizResult['passed'] && $quizResult['attempts_left'] > 0)
                        You have {{ $quizResult['attempts_left'] }} retake(s) remaining.
                    @elseif (! $quizResult['passed'])
                        No attempts remain. Contact your trainer to review or reset this quiz.
                    @endif
                </p>
            </div>
        @endif

        <!-- Full-Width Layout -->
        <div class="w-full space-y-6">
            <!-- Top Horizontal Module Sequence Navigator -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <div class="mb-3 pb-3 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Module Sequence</h3>
                        <p class="text-xs text-slate-500">Modules unlock strictly in sequential order.</p>
                    </div>
                    <div class="text-xs font-semibold text-slate-500">
                        Module <span class="text-slate-800 font-bold">{{ $currentModuleSequence }}</span> of <span class="text-slate-800 font-bold">{{ $moduleNav->count() }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($moduleNav as $item)
                        @if ($item->is_unlocked)
                            <a href="{{ route('teacher.learning.module', [$workshop, $item->id]) }}"
                               class="flex items-start gap-3 p-3 rounded-xl transition-all {{ $item->is_current ? 'bg-emerald-50/80 border border-emerald-200 text-emerald-900' : 'hover:bg-slate-50 text-slate-700 border border-slate-100' }}">
                                <div class="h-7 w-7 rounded-lg shrink-0 flex items-center justify-center text-xs font-bold {{ $item->is_completed ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : ($item->is_current ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600') }}">
                                    @if ($item->is_completed)
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        {{ $item->sequence }}
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1 overflow-hidden">
                                    <div class="text-xs font-bold truncate {{ $item->is_current ? 'text-emerald-950 font-extrabold' : '' }}">
                                        {{ $item->title }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $item->duration }} mins &bull; 
                                        @if ($item->is_completed)
                                            <span class="text-emerald-700 font-semibold">Completed</span>
                                        @elseif ($item->is_current)
                                            <span class="text-emerald-700 font-semibold">Currently Viewing</span>
                                        @else
                                            <span>Unlocked</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @else
                            <!-- Locked Module Item -->
                            <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 text-slate-400 opacity-60 cursor-not-allowed">
                                <div class="h-7 w-7 rounded-lg shrink-0 bg-slate-200 text-slate-500 flex items-center justify-center text-xs font-bold">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1 overflow-hidden">
                                    <div class="text-xs font-semibold text-slate-500 truncate">{{ $item->title }}</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">🔒 Complete Module {{ $item->sequence - 1 }} first</div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Full-Width Active Module Content & Training Materials -->
            <div class="w-full space-y-6"
                 x-data="{
                     materialFilter: 'all',
                     totalMaterials: {{ $module->materials->count() }},
                     completedMaterials: @js($workshop->isSelfPaced() ? ($currentProgress->reviewed_material_ids ?? []) : (($currentProgress->progress >= 75 || $latestQuizAttempt) ? $module->materials->modelKeys() : [])),
                     checkpointMaterialIds: @js($checkpointQuestions->isNotEmpty() ? $module->checkpointMaterials()->pluck('id')->all() : []),
                     checkpointVideoId: @js($checkpointVideo?->id),
                     videoReachedHalfway: @js($checkpointVideo !== null && $currentProgress->video_checkpoint_material_id === $checkpointVideo->id),
                     checkpointAnswered: @js($checkpointScore !== null || $currentProgress->status === 'completed'),
                     savingVideoCheckpoint: false,
                     reviewError: '',
                     moduleProgress: {{ $currentProgress ? (int) $currentProgress->progress : 25 }},
                     get allMaterialsCompleted() {
                         if (this.checkpointVideoId !== null) {
                             return this.isMaterialCompleted(this.checkpointVideoId);
                         }
                         return this.totalMaterials === 0 || this.completedMaterials.length >= this.totalMaterials;
                     },
                     get checkpointMaterialsReviewed() {
                         if (this.checkpointVideoId !== null) {
                             return this.videoReachedHalfway;
                         }
                         return this.checkpointMaterialIds.every(id => this.completedMaterials.includes(id));
                     },
                     isMaterialCompleted(id) {
                         return this.completedMaterials.includes(id);
                     },
                     async saveMaterialEvent(interactUrl, phase = null) {
                         this.reviewError = '';
                         const response = await fetch(interactUrl, {
                             method: 'POST',
                             headers: {
                                 'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                 'Accept': 'application/json',
                                 'Content-Type': 'application/json',
                                 'X-Requested-With': 'XMLHttpRequest'
                             },
                             body: JSON.stringify({ phase })
                         }).catch(() => null);
                         if (!response || !response.ok) {
                             this.reviewError = 'The review could not be saved. Please try again.';
                             return false;
                         }
                         return true;
                     },
                     async markMaterialCompleted(id, interactUrl, phase = null) {
                         if (this.isMaterialCompleted(id) || !await this.saveMaterialEvent(interactUrl, phase)) return;
                         if (!this.completedMaterials.includes(id)) {
                             this.completedMaterials.push(id);
                         }
                         if (this.allMaterialsCompleted) {
                             this.moduleProgress = Math.max(75, this.moduleProgress);
                         }
                         if (phase === 'ended') {
                             await this.$nextTick();
                             document.getElementById('module-quiz')?.scrollIntoView({ block: 'start' });
                         }
                     },
                     resumeCheckpointVideo(video) {
                         if (this.videoReachedHalfway && !this.isMaterialCompleted(this.checkpointVideoId) && Number.isFinite(video.duration)) {
                             video.currentTime = video.duration / 2;
                         }
                     },
                     async checkVideoPosition(video, interactUrl) {
                         if (this.checkpointAnswered || !Number.isFinite(video.duration) || video.duration <= 0) return;
                         const halfway = video.duration / 2;
                         if (video.currentTime < halfway) return;
                         video.pause();
                         if (video.currentTime > halfway + 0.1) video.currentTime = halfway;
                         if (this.videoReachedHalfway || this.savingVideoCheckpoint) return;
                         this.savingVideoCheckpoint = true;
                         this.videoReachedHalfway = await this.saveMaterialEvent(interactUrl, 'halfway');
                         this.savingVideoCheckpoint = false;
                         if (this.videoReachedHalfway) {
                             await this.$nextTick();
                             document.getElementById('module-checkpoint')?.scrollIntoView({ block: 'start' });
                         }
                     }
                 }">
                <!-- Module Header & Description -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="inline-block text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-md px-2.5 py-1">
                                Sequence {{ $currentModuleSequence }}
                            </span>
                            <span class="text-xs text-slate-500 font-medium">Estimated: {{ $module->estimated_duration ?? '30' }} Minutes</span>
                        </div>

                        @if ($currentProgress && $currentProgress->status === 'completed')
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 border border-emerald-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                Module Completed
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700 border border-amber-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-ping"></span>
                                In Progress
                            </span>
                        @endif
                    </div>

                    <div>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                            {{ $module->title }}
                        </h2>
                        <div class="mt-4 text-sm text-slate-700 leading-relaxed space-y-3">
                            <p>{{ $module->description }}</p>
                        </div>
                    </div>

                    <!-- Visual Progress Bar for Active Module -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                        <div class="flex items-center justify-between text-xs font-semibold mb-1.5">
                            <span class="text-slate-700">Module Completion Progress:</span>
                            <span class="font-bold text-emerald-700 font-mono" x-text="moduleProgress + '%'">{{ $currentProgress ? $currentProgress->progress : 0 }}%</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full transition-all duration-500" :style="'width: ' + moduleProgress + '%'" style="width: {{ $currentProgress ? $currentProgress->progress : 0 }}%"></div>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-2">
                            Review the materials{{ $checkpointQuestions->isNotEmpty() ? ', complete the mid-module quiz,' : '' }} and take the end quiz.
                        </p>
                    </div>

                    <!-- Learning Objectives -->
                    @if ($module->learning_objectives)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Key Learning Objectives
                            </h4>
                            <div class="mt-2 text-xs text-slate-600 leading-relaxed whitespace-pre-line">
                                {{ $module->learning_objectives }}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Interactive Training Materials Presentation Section -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Training Materials &amp; Interactive Presentations</h3>
                            <p class="text-xs text-slate-500">Watch or open each resource, then mark it as reviewed.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold px-3 py-1 rounded-full border transition"
                                  :class="allMaterialsCompleted ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200'">
                                <span x-text="completedMaterials.length">0</span> / <span x-text="totalMaterials">{{ $module->materials->count() }}</span> Completed
                            </span>
                        </div>
                    </div>

                    @php
                        $videoCount = $module->materials->where('type', 'video')->count();
                        $pptxCount = $module->materials->filter(fn ($material) =>
                            $material->type === 'presentation' || in_array(strtolower(pathinfo($material->file_path ?? '', PATHINFO_EXTENSION)), ['ppt', 'pptx'], true)
                        )->count();
                        $docCount = $module->materials->count() - $videoCount - $pptxCount;
                    @endphp

                    <!-- Quick Material Switcher Tabs -->
                    <div class="flex flex-wrap items-center justify-between gap-2 p-2 rounded-2xl bg-slate-100/90 border border-slate-200/90">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" @click="materialFilter = 'all'"
                                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                                    :class="materialFilter === 'all' ? 'bg-white text-slate-900 shadow-xs border border-slate-200' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60'">
                                <span>All Materials</span>
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-slate-200 text-slate-700 font-mono">{{ $module->materials->count() }}</span>
                            </button>

                            @if ($videoCount > 0)
                                <button type="button" @click="materialFilter = 'video'"
                                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                                        :class="materialFilter === 'video' ? 'bg-sky-600 text-white shadow-xs' : 'text-slate-600 hover:text-sky-700 hover:bg-sky-50'">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Video Demonstration</span>
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono" :class="materialFilter === 'video' ? 'bg-sky-500 text-white' : 'bg-slate-200 text-slate-700'">{{ $videoCount }}</span>
                                </button>
                            @endif

                            @if ($pptxCount > 0)
                                <button type="button" @click="materialFilter = 'presentation'"
                                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                                        :class="materialFilter === 'presentation' ? 'bg-orange-600 text-white shadow-xs' : 'text-slate-600 hover:text-orange-700 hover:bg-orange-50'">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                                    <span>PowerPoint Deck (.pptx)</span>
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono" :class="materialFilter === 'presentation' ? 'bg-orange-500 text-white' : 'bg-orange-100 text-orange-800'">{{ $pptxCount }}</span>
                                </button>
                            @endif

                            @if ($docCount > 0)
                                <button type="button" @click="materialFilter = 'document'"
                                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                                        :class="materialFilter === 'document' ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-600 hover:text-rose-700 hover:bg-rose-50'">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    <span>Documents &amp; Checklists</span>
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono" :class="materialFilter === 'document' ? 'bg-rose-500 text-white' : 'bg-slate-200 text-slate-700'">{{ $docCount }}</span>
                                </button>
                            @endif
                        </div>

                        <div class="text-[11px] text-slate-500 font-medium hidden md:block">
                            Jump straight to your materials with the filter tabs above.
                        </div>
                    </div>

                    <p x-show="reviewError" x-text="reviewError" role="alert" class="text-sm text-rose-700"></p>
                    @if ($module->materials->isEmpty())
                        <div class="p-6 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl">
                            All necessary content for this module is provided in the lecture overview above.
                        </div>
                        @if ($checkpointQuestions->isNotEmpty())
                            @include('teacher.modules.checkpoint')
                        @endif
                    @else
                        <div class="space-y-6">
                            @foreach ($checkpointVideo ? $module->materials->sortBy(fn ($item) => $item->id === $checkpointVideo->id ? 0 : 1) : $module->materials as $material)
                                @php
                                    $extension = strtolower(pathinfo($material->file_path ?? '', PATHINFO_EXTENSION));
                                    $isPresentation = $material->type === 'presentation' || in_array($extension, ['ppt', 'pptx'], true);
                                    $category = $material->type === 'video' ? 'video' : ($isPresentation ? 'presentation' : 'document');
                                    $previewUrl = route('teacher.learning.material.preview', [$workshop, $module, $material]);
                                    $downloadUrl = route('teacher.learning.material.download', [$workshop, $module, $material]);
                                    $interactUrl = route('teacher.learning.material.interact', [$workshop, $module, $material]);
                                @endphp
                                <article x-show="materialFilter === 'all' || materialFilter === '{{ $category }}'"
                                         class="space-y-4 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5">
                                    <div>
                                        <p class="text-xs font-bold text-teal-800">
                                            @if ($isPresentation)
                                                PowerPoint Slide Deck (.{{ $extension ?: 'pptx' }})
                                            @else
                                                {{ match ($material->type) {
                                                    'video' => 'Video',
                                                    'pdf' => 'PDF',
                                                    'image' => 'Image',
                                                    'external_resource' => 'External resource',
                                                    default => 'Material',
                                                } }}
                                            @endif
                                        </p>
                                        <h3 class="mt-1 text-base font-bold text-slate-900">{{ $material->title }}</h3>
                                        @if ($material->description)
                                            <p class="mt-1 text-sm text-slate-600">{{ $material->description }}</p>
                                        @endif
                                    </div>

                                    @if ($material->id === $checkpointVideo?->id)
                                        <p class="text-sm text-teal-800">The video pauses halfway for the quiz. After submitting, press Play to continue.</p>
                                        <video controls playsinline preload="metadata" src="{{ $previewUrl }}" class="aspect-video w-full rounded-xl bg-slate-950"
                                               @loadedmetadata="resumeCheckpointVideo($event.target)"
                                               @timeupdate="checkVideoPosition($event.target, @js($interactUrl))"
                                               @play="checkVideoPosition($event.target, @js($interactUrl))"
                                               @ended="markMaterialCompleted({{ $material->id }}, @js($interactUrl), 'ended')"></video>
                                    @elseif ($material->file_path && $material->type === 'video')
                                        <video controls preload="metadata" src="{{ $previewUrl }}" class="aspect-video w-full rounded-xl bg-slate-950"></video>
                                    @elseif ($material->presentationPreviewPath())
                                        @include('teacher.modules.slide-viewer')
                                    @elseif ($material->file_path && $isPresentation && $extension === 'pptx')
                                        @include('teacher.modules.pptx-viewer')
                                    @elseif ($material->file_path && $material->type === 'pdf')
                                        <iframe loading="lazy" src="{{ $previewUrl }}" title="{{ $material->title }}" class="h-96 w-full rounded-xl border border-slate-200 bg-white"></iframe>
                                    @elseif ($material->file_path && $material->type === 'image')
                                        <img loading="lazy" src="{{ $previewUrl }}" alt="{{ $material->title }}" class="max-h-96 rounded-xl object-contain">
                                    @endif

                                    <div class="flex flex-wrap items-center gap-3 text-sm">
                                        @if ($material->id !== $checkpointVideo?->id && ($material->file_path || $material->external_url))
                                            <a href="{{ $downloadUrl }}" @if ($material->external_url) target="_blank" rel="noopener" @endif
                                               class="rounded-lg border border-slate-300 bg-white px-3 py-2 font-semibold text-teal-900 hover:bg-teal-50">
                                                @if ($material->external_url)
                                                    Open resource
                                                @elseif ($isPresentation)
                                                    Download {{ strtoupper($extension ?: 'pptx') }}
                                                @else
                                                    Download file
                                                @endif
                                            </a>
                                        @endif
                                        @if ($material->id !== $checkpointVideo?->id)
                                        <button type="button" x-show="!isMaterialCompleted({{ $material->id }})"
                                                @click="markMaterialCompleted({{ $material->id }}, @js($interactUrl))"
                                                class="rounded-lg bg-teal-700 px-3 py-2 font-semibold text-white hover:bg-teal-900">Mark as reviewed</button>
                                        @endif
                                        <span x-show="isMaterialCompleted({{ $material->id }})" class="font-semibold text-emerald-700">Reviewed</span>
                                    </div>
                                </article>
                                @if ($checkpointQuestions->isNotEmpty() && $loop->iteration === ($checkpointVideo ? 1 : $module->checkpointMaterials()->count()))
                                    @include('teacher.modules.checkpoint')
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($assessment)
                    <section id="module-quiz" class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-5">
                        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100">
                                    {{ $workshop->isSelfPaced() ? 'End-of-module quiz' : 'Final Module Quiz & Activity' }}
                                </span>
                                <h3 class="mt-2 text-lg font-bold text-slate-900">{{ $assessment->title }}</h3>
                                <p class="mt-1 text-xs text-slate-600">
                                    {{ $assessment->description ?? 'Answer the questions below after completing all video and document presentations above.' }}
                                </p>
                            </div>
                            <div class="text-right text-xs text-slate-600">
                                <div>Passing: <strong>{{ $assessment->passing_score }}%</strong></div>
                                <div>Attempts left: <strong>{{ $quizAttemptsLeft }}</strong></div>
                            </div>
                        </div>

                        <!-- Locked Notice Until All Videos & Files Are Played/Reviewed -->
                        <div x-show="!allMaterialsCompleted"
                             class="rounded-2xl border border-amber-200 bg-amber-50/80 p-6 text-center space-y-2">
                            <div class="mx-auto w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <h4 class="text-sm font-bold text-amber-950">{{ $checkpointVideo ? 'Finish the video' : 'Complete All Module Videos & Files First' }}</h4>
                            <p class="text-xs text-amber-800 max-w-md mx-auto">
                                @if ($checkpointVideo)
                                    Submit the halfway quiz and finish the video to unlock the end quiz.
                                @else
                                    Review all module materials above to unlock this quiz.
                                    (<span class="font-bold" x-text="completedMaterials.length"></span> of <span class="font-bold" x-text="totalMaterials"></span> completed)
                                @endif
                            </p>
                        </div>

                        <div x-show="allMaterialsCompleted" class="space-y-5">

                        @if ($latestQuizAttempt)
                            <div class="rounded-xl border p-4 {{ $latestQuizAttempt->result === 'passed' ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-rose-200 bg-rose-50 text-rose-900' }}">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <h4 class="font-bold">Your latest quiz result</h4>
                                        <p class="mt-1 text-sm">
                                            Score {{ number_format((float) $latestQuizAttempt->score, 2) }} / {{ number_format($latestQuizAttempt->total_points, 2) }} points
                                            ({{ number_format($latestQuizAttempt->percentage, 2) }}%).
                                            Passing score: {{ $assessment->passing_score }}%.
                                        </p>
                                    </div>
                                    <span class="text-xs font-bold uppercase">
                                        {{ ucfirst($latestQuizAttempt->result) }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs opacity-80">
                                    Attempt #{{ $latestQuizAttempt->attempt_number }}
                                    @if ($latestQuizAttempt->submitted_at)
                                        · Submitted {{ $latestQuizAttempt->submitted_at->format('M d, Y h:i A') }}
                                    @endif
                                </p>
                            </div>
                        @endif

                        @if ($latestQuizAttempt?->result === 'passed')
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                                This module is complete. Your score is shown above.
                                @if ($hasCertification)
                                    <a class="ml-1 font-bold underline" href="{{ route('teacher.assessments.certificate', $workshop) }}" target="_blank">View certificate</a>
                                @endif
                            </div>
                        @elseif (! $assessment->is_published)
                            <p class="text-sm text-slate-600">The trainer needs to publish this quiz before it can be taken.</p>
                        @elseif (! $canAttemptQuiz)
                            <p class="text-sm text-rose-700">
                                {{ $quizAttemptsLeft > 0 ? 'Complete the previous required modules before taking this quiz.' : 'No attempts remain. Contact your trainer to review or reset this quiz.' }}
                            </p>
                        @elseif ($checkpointQuestions->isNotEmpty() && $checkpointScore === null)
                            <a class="text-sm font-semibold text-teal-800 underline" href="#module-checkpoint">Complete the mid-module quiz first</a>
                        @else
                            <form method="POST" action="{{ route('teacher.learning.module.assessment.submit', [$workshop, $module]) }}" class="space-y-5">
                                @csrf
                                @include('teacher.modules.quiz-questions')

                                @error('answers')
                                    <p class="text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                                <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">
                                    {{ $latestQuizAttempt ? 'Retake Quiz' : 'Submit Quiz' }}
                                </button>
                            </form>
                        @endif
                        </div>
                    </section>
                @else
                    <section id="module-quiz" class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-sm text-amber-900">
                        The required quiz for this module is being prepared. Contact your trainer before continuing.
                    </section>
                @endif

                <!-- Bottom Navigation / Complete Module Action Bar -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        @if ($previousModule)
                            <a href="{{ route('teacher.learning.module', [$workshop, $previousModule]) }}"
                               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 px-3 py-2 rounded-xl hover:bg-slate-100 transition-colors">
                                &larr; Previous: Module {{ $previousModuleSequence }}
                            </a>
                        @else
                            <span class="text-xs text-slate-400">First Module</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        @if ($currentProgress && $currentProgress->status === 'completed')
                            @if ($nextModule)
                                <a href="{{ route('teacher.learning.module', [$workshop, $nextModule]) }}"
                                   class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white px-5 py-2.5 transition-colors shadow-xs">
                                    Next: Module {{ $nextModuleSequence }} &rarr;
                                </a>
                            @elseif ($workshop->isSelfPaced() && $hasCertification)
                                <a href="{{ route('teacher.assessments.certificate', $workshop) }}" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-bold text-white hover:bg-emerald-800">View certificate</a>
                            @elseif (! $workshop->isSelfPaced())
                                <a href="{{ route('teacher.assessments.final', $workshop) }}"
                                   class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white px-5 py-2.5 transition-colors shadow-xs">
                                    Proceed to Final Examination &rarr;
                                </a>
                            @endif
                        @elseif ($assessment)
                            <a href="#module-quiz"
                               class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white px-5 py-2.5 transition-colors shadow-xs">
                                Pass Module Quiz to Continue &darr;
                            </a>
                        @else
                            <span class="text-xs font-semibold text-amber-700">Required quiz is not available yet</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dynamic-component>
