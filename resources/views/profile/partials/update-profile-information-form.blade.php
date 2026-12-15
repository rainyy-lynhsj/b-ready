<section>
    <header>
        <h2 class="text-lg font-bold text-slate-900 tracking-tight">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Last Name -->
            <div>
                <x-input-label for="last_name" :value="__('Last Name')" class="text-xs font-semibold uppercase tracking-wider text-slate-600" />
                <x-text-input id="last_name" name="last_name" type="text" class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm" :value="old('last_name', $user->last_name)" required autofocus autocomplete="family-name" />
                <x-input-error class="mt-1.5" :messages="$errors->get('last_name')" />
            </div>

            <!-- First Name -->
            <div>
                <x-input-label for="first_name" :value="__('First Name')" class="text-xs font-semibold uppercase tracking-wider text-slate-600" />
                <x-text-input id="first_name" name="first_name" type="text" class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm" :value="old('first_name', $user->first_name)" required autocomplete="given-name" />
                <x-input-error class="mt-1.5" :messages="$errors->get('first_name')" />
            </div>

            <!-- Middle Initial -->
            <div>
                <x-input-label for="middle_initial" :value="__('Middle Initial')" class="text-xs font-semibold uppercase tracking-wider text-slate-600" />
                <x-text-input id="middle_initial" name="middle_initial" type="text" maxlength="10" class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm" :value="old('middle_initial', $user->middle_initial)" placeholder="e.g. A." autocomplete="additional-name" />
                <x-input-error class="mt-1.5" :messages="$errors->get('middle_initial')" />
            </div>

            <!-- Suffix -->
            <div>
                <x-input-label for="suffix" :value="__('Suffix')" class="text-xs font-semibold uppercase tracking-wider text-slate-600" />
                <x-text-input id="suffix" name="suffix" type="text" maxlength="20" class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm" :value="old('suffix', $user->suffix)" placeholder="e.g. Jr., III (optional)" autocomplete="honorific-suffix" />
                <x-input-error class="mt-1.5" :messages="$errors->get('suffix')" />
            </div>
        </div>

        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-xs font-semibold uppercase tracking-wider text-slate-600" />
            <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-slate-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-slate-600 hover:text-slate-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button class="bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 focus:ring-emerald-500 px-5 py-2.5 rounded-xl text-sm font-bold shadow-xs cursor-pointer">{{ __('Save Changes') }}</x-primary-button>

        </div>
    </form>
</section>
