@php
    $notifications = collect();

    foreach (['success', 'warning', 'error', 'info'] as $type) {
        if (filled(session($type))) {
            $notifications->push(['type' => $type, 'message' => session($type)]);
        }
    }

    $status = session('status');
    if (filled($status)) {
        [$statusType, $statusMessage] = match ($status) {
            'profile-updated' => ['success', 'Profile updated successfully.'],
            'password-updated' => ['success', 'Password updated successfully.'],
            'verification-link-sent' => ['success', 'A new verification link has been sent to your email address.'],
            default => [str_contains(strtolower((string) $status), 'already has an active') ? 'error' : 'info', $status],
        };

        $notifications->push(['type' => $statusType, 'message' => $statusMessage]);
    }

    $requestSubmitted = session('request_submitted');
    $validationErrors = $errors->all();

    $styles = [
        'success' => ['border' => 'border-emerald-200', 'background' => 'bg-emerald-50', 'text' => 'text-emerald-950', 'muted' => 'text-emerald-800', 'icon' => 'text-emerald-600', 'label' => 'Success'],
        'warning' => ['border' => 'border-amber-200', 'background' => 'bg-amber-50', 'text' => 'text-amber-950', 'muted' => 'text-amber-800', 'icon' => 'text-amber-600', 'label' => 'Attention'],
        'error' => ['border' => 'border-rose-200', 'background' => 'bg-rose-50', 'text' => 'text-rose-950', 'muted' => 'text-rose-800', 'icon' => 'text-rose-600', 'label' => 'Please review'],
        'info' => ['border' => 'border-sky-200', 'background' => 'bg-sky-50', 'text' => 'text-sky-950', 'muted' => 'text-sky-800', 'icon' => 'text-sky-600', 'label' => 'Information'],
    ];
@endphp

@if ($notifications->isNotEmpty() || $requestSubmitted || count($validationErrors))
    <section class="mb-5 space-y-3" aria-label="Notifications">
        @foreach ($notifications as $notification)
            @php($style = $styles[$notification['type']])
            <div x-data="{ visible: true }" x-show="visible" x-transition.opacity.duration.200ms
                 role="{{ in_array($notification['type'], ['error', 'warning'], true) ? 'alert' : 'status' }}"
                 class="flex items-start gap-3 rounded-2xl border {{ $style['border'] }} {{ $style['background'] }} px-4 py-3.5 shadow-sm sm:px-5">
                <span class="mt-0.5 shrink-0 {{ $style['icon'] }}">
                    @if ($notification['type'] === 'success')
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    @elseif ($notification['type'] === 'warning')
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.72-1.36 3.486 0l6.516 11.59c.75 1.335-.214 2.99-1.743 2.99H3.484c-1.53 0-2.493-1.655-1.743-2.99l6.516-11.59zM11 14a1 1 0 11-2 0 1 1 0 012 0zm-1-2a1 1 0 01-1-1V8a1 1 0 112 0v3a1 1 0 01-1 1z" clip-rule="evenodd"/></svg>
                    @elseif ($notification['type'] === 'error')
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm2.707-10.707a1 1 0 00-1.414-1.414L10 7.172 8.707 5.879a1 1 0 00-1.414 1.414L8.586 7.586 7.293 8.879a1 1 0 101.414 1.414L10 9l1.293 1.293a1 1 0 001.414-1.414L11.414 7.586l1.293-1.293z" clip-rule="evenodd"/></svg>
                    @else
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-7-4a1 1 0 10-2 0 1 1 0 002 0zm-1 3a1 1 0 00-1 1v3a1 1 0 102 0v-3a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    @endif
                </span>

                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] {{ $style['muted'] }}">{{ $style['label'] }}</p>
                    <p class="mt-0.5 text-sm font-medium leading-6 {{ $style['text'] }}">{{ $notification['message'] }}</p>
                </div>

                <button type="button" @click="visible = false" aria-label="Dismiss notification"
                        class="-mr-1 rounded-lg p-1 text-slate-400 transition hover:bg-white/70 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                </button>
            </div>
        @endforeach

        @if ($requestSubmitted)
            <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-emerald-950 shadow-sm sm:px-5" role="status">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-emerald-800">Request submitted</p>
                    <p class="mt-0.5 text-sm font-medium leading-6">Your request for <strong>{{ $requestSubmitted['email'] }}</strong> has been recorded.</p>
                    <a href="{{ $requestSubmitted['gmail_url'] }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex rounded-lg bg-emerald-700 px-3 py-2 text-xs font-bold text-white transition hover:bg-emerald-800">Send email to administrator</a>
                </div>
            </div>
        @endif

        @if (count($validationErrors))
            <div class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-rose-950 shadow-sm sm:px-5" role="alert">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm2.707-10.707a1 1 0 00-1.414-1.414L10 7.172 8.707 5.879a1 1 0 00-1.414 1.414L8.586 7.586 7.293 8.879a1 1 0 101.414 1.414L10 9l1.293 1.293a1 1 0 001.414-1.414L11.414 7.586l1.293-1.293z" clip-rule="evenodd"/></svg>
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-rose-800">Please review these fields</p>
                    <ul class="mt-1 list-inside list-disc space-y-1 text-sm leading-5 text-rose-900">
                        @foreach ($validationErrors as $validationError)
                            <li>{{ $validationError }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </section>
@endif
