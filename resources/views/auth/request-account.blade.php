<x-guest-layout>
    <div class="mb-6 text-center">
        <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700">Account request</span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950">Request a B-READY Account</h1>
        <p class="mt-1.5 text-sm leading-6 text-slate-500">Submit your details for administrator review.</p>
    </div>

    @if (session('request_submitted'))
        @php $req = session('request_submitted'); @endphp
        <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            <p class="text-sm font-bold">Request submitted</p>
            <p class="mt-1 text-xs leading-5">Your request for <strong>{{ $req['email'] }}</strong> has been recorded.</p>
            <a href="{{ $req['gmail_url'] }}" target="_blank" class="mt-3 inline-flex w-full items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-emerald-700">Send email to administrator</a>
        </div>
    @endif

    <form method="POST" action="{{ route('account.request.store') }}" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="last_name" :value="__('Last name')" />
                <x-text-input id="last_name" class="mt-1.5 block w-full text-sm" type="text" name="last_name" :value="old('last_name')" required autofocus placeholder="Dela Cruz" />
                <x-input-error :messages="$errors->get('last_name')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="first_name" :value="__('First name')" />
                <x-text-input id="first_name" class="mt-1.5 block w-full text-sm" type="text" name="first_name" :value="old('first_name')" required placeholder="Maria" />
                <x-input-error :messages="$errors->get('first_name')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="middle_name" :value="__('Middle Initial (Optional)')" />
                <x-text-input id="middle_name" class="mt-1.5 block w-full text-sm" type="text" name="middle_name" :value="old('middle_name')" maxlength="1" placeholder="S" />
                <x-input-error :messages="$errors->get('middle_name')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="suffix" :value="__('Suffix (Optional)')" />
                <x-text-input id="suffix" class="mt-1.5 block w-full text-sm" type="text" name="suffix" :value="old('suffix')" placeholder="Jr., III" />
                <x-input-error :messages="$errors->get('suffix')" class="mt-1" />
            </div>
        </div>

        <div>
            <x-input-label for="email" :value="__('Gmail address')" />
            <x-text-input id="email" class="mt-1.5 block w-full text-sm" type="email" name="email" :value="old('email')" required placeholder="name@gmail.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="role" :value="__('Account type')" />
            <select id="role" name="role" class="mt-1.5 block w-full rounded-xl text-sm border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="teacher" @selected(old('role', 'teacher') === 'teacher')>Teacher</option>
                <option value="trainer" @selected(old('role') === 'trainer')>Trainer</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="id_number" :value="__('School / Teacher number (Optional)')" />
            <x-text-input id="id_number" class="mt-1.5 block w-full text-sm" type="text" name="id_number" :value="old('id_number')" placeholder="School name or teacher number" />
            <x-input-error :messages="$errors->get('id_number')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between gap-4 pt-3">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-600 underline decoration-slate-300 underline-offset-4 hover:text-slate-900">Back to sign in</a>
            <x-primary-button class="bg-emerald-600 px-5 py-2.5 hover:bg-emerald-700">Submit request</x-primary-button>
        </div>
    </form>
</x-guest-layout>
