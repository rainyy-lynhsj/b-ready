@foreach ($questions as $index => $question)
    <fieldset class="rounded-xl border border-slate-200 p-4">
        <legend class="px-1 text-sm font-semibold text-slate-900">
            {{ $index + 1 }}. {{ $question->question_text }}
            <span class="text-xs font-normal text-slate-500">({{ $question->points }} pts)</span>
        </legend>
        @if ($question->question_type === 'fill_blank')
            <input type="text" name="answers[{{ $question->id }}]" maxlength="1000" required
                value="{{ old('answers.' . $question->id) }}"
                placeholder="Type your answer"
                class="mt-3 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
        @else
            <div class="mt-3 space-y-2">
                @foreach ($question->choices as $choice)
                    <label class="flex items-start gap-2 rounded-lg border border-slate-200 p-3 text-sm hover:bg-slate-50">
                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $choice->id }}"
                            @checked((string) old('answers.' . $question->id) === (string) $choice->id)
                            required class="mt-1 text-emerald-600 focus:ring-emerald-500">
                        <span>{{ $choice->choice_text }}</span>
                    </label>
                @endforeach
            </div>
        @endif
    </fieldset>
@endforeach
