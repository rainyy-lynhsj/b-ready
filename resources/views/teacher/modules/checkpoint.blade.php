<section id="module-checkpoint" class="space-y-4 rounded-2xl border border-teal-200 bg-teal-50 p-5">
    <h3 class="text-lg font-bold text-teal-950">Mid-module quiz</h3>
    @if ($checkpointScore !== null)
        <p role="status" class="text-sm font-semibold text-teal-900">Checkpoint score: {{ number_format($checkpointScore, 2) }}%</p>
    @endif
    <p x-show="!checkpointMaterialsReviewed" class="text-sm text-teal-900">{{ $checkpointVideo ? 'Play the video to its halfway point to unlock this quiz.' : 'Review the materials above to unlock this quiz.' }}</p>
    <form x-show="checkpointMaterialsReviewed" x-cloak method="POST" action="{{ route('teacher.learning.module.checkpoint.submit', [$workshop, $module]) }}" class="space-y-4">
        @csrf
        @include('teacher.modules.quiz-questions', ['questions' => $checkpointQuestions])
        <button type="submit" class="rounded-xl bg-teal-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-teal-950">
            {{ $checkpointScore !== null ? 'Retake checkpoint' : 'Submit checkpoint' }}
        </button>
    </form>
</section>
