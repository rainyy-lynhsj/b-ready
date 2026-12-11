<x-layouts.admin>
    <x-slot name="title">Create User Account</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-7">
            <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-teal-800 hover:underline">&larr; Back to Users &amp; Roles</a>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950">Create User Account</h1>
        </header>

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_18rem]">
            <nav aria-label="Account setup steps" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:sticky lg:top-24 lg:col-start-2 lg:row-start-1">
                <h2 class="mb-4 flex items-center gap-2 border-b border-slate-100 pb-3 text-sm font-bold text-slate-900"><span aria-hidden="true" class="h-2 w-2 rounded-full bg-emerald-500"></span>Account setup</h2>
                <ol class="space-y-2">
                    @foreach ([
                        ['identity', 'Account details', 'Name, email, and temporary password'],
                        ['access', 'Role and access', 'Permissions and account status'],
                        ['invitation', 'Review and create', 'Confirm the invitation recipient'],
                    ] as [$section, $title, $description])
                        <li>
                            <a href="#{{ $section }}" class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3 hover:bg-emerald-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-700">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-emerald-100 text-sm font-bold text-emerald-800">{{ $loop->iteration }}</span>
                                <span>
                                    <span class="block text-sm font-bold text-slate-900">{{ $title }}</span>
                                    <span class="mt-1 block text-xs leading-5 text-slate-600">{{ $description }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </nav>

            <form method="POST" action="{{ route('admin.users.store') }}" class="min-w-0 space-y-5 lg:col-start-1 lg:row-start-1">
                @csrf

                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
                        <p class="font-bold">Review the following fields</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->getMessages() as $field => $messages)
                                @foreach ($messages as $message)
                                    <li><a href="#{{ $field }}" class="underline">{{ $message }}</a></li>
                                @endforeach
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section id="identity" aria-labelledby="identity-heading" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <h2 id="identity-heading" class="mb-5 text-lg font-bold text-slate-950">Account details</h2>

                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach ([
                            ['last_name', 'Last name', 'text', 'family-name', 'Dela Cruz', 255, true],
                            ['first_name', 'First name', 'text', 'given-name', 'Juan', 255, true],
                            ['middle_name', 'Middle name', 'text', 'additional-name', 'Santos', 255, false],
                            ['suffix', 'Suffix', 'text', 'honorific-suffix', 'Jr., III', 20, false],
                            ['email', 'Email address', 'email', 'off', 'name@gmail.com', 255, true],
                            ['password', 'Temporary password', 'password', 'new-password', 'Minimum 8 characters', null, true],
                        ] as [$field, $label, $type, $autocomplete, $placeholder, $maxLength, $required])
                            <div>
                                <label for="{{ $field }}" class="mb-1.5 block text-sm font-semibold text-slate-800">
                                    {{ $label }}
                                    @if ($required)
                                        <span aria-hidden="true" class="text-teal-700">*</span>
                                    @else
                                        <span class="font-normal text-slate-500">(optional)</span>
                                    @endif
                                </label>
                                <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                                       placeholder="{{ $placeholder }}" @if ($type !== 'password') value="{{ old($field) }}" @endif
                                       @if ($required) required @endif
                                       @if ($maxLength) maxlength="{{ $maxLength }}" @endif
                                       @if ($type === 'password') minlength="8" @endif
                                       @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror
                                       class="w-full rounded-xl border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-teal-600 focus:ring-teal-600">
                                @error($field)
                                    <p id="{{ $field }}-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </section>

                <section id="access" aria-labelledby="access-heading" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <h2 id="access-heading" class="mb-5 text-lg font-bold text-slate-950">Role and access</h2>
                    <fieldset id="role">
                        <legend class="mb-3 text-sm font-semibold text-slate-800">Primary system role</legend>
                        <div class="grid gap-3 sm:grid-cols-3">
                            @foreach ([
                                ['teacher', 'Teacher', 'Attends workshops, completes quizzes, and implements classroom drills.'],
                                ['trainer', 'DRR Trainer', 'Manages courses, modules, assessments, and workshops.'],
                                ['admin', 'Super Administrator', 'Manages accounts, roles, permissions, and platform activity.'],
                            ] as [$value, $label, $description])
                                <label class="cursor-pointer rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:border-teal-400 has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50">
                                    <span class="flex items-start gap-2">
                                        <input type="radio" name="role" value="{{ $value }}" required @checked(old('role', 'teacher') === $value)
                                               class="mt-0.5 shrink-0 text-teal-700 focus:ring-teal-600">
                                        <span class="text-sm font-bold text-slate-900">{{ $label }}</span>
                                    </span>
                                    <span class="mt-2 block text-xs leading-5 text-slate-600">{{ $description }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <label for="is_active" class="mt-5 flex cursor-pointer items-start gap-3 border-t border-slate-100 pt-5">
                        <input type="hidden" name="is_active" value="0">
                        <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', '1'))
                               class="mt-0.5 rounded border-slate-300 text-teal-700 focus:ring-teal-600">
                        <span>
                            <span class="block text-sm font-semibold text-slate-900">Active account</span>
                            <span class="block text-sm text-slate-600">Allow the user to sign in.</span>
                        </span>
                    </label>
                </section>

                <section id="invitation" aria-labelledby="invitation-heading" class="scroll-mt-24 rounded-2xl border border-teal-200 bg-teal-50 p-5 sm:p-6">
                    <h2 id="invitation-heading" class="text-lg font-bold text-teal-950">Review and create</h2>
                    <p class="mt-2 text-sm leading-6 text-teal-900">B-READY automatically emails the sign-in details to the address entered above when you create the account.</p>
                    <div class="mt-5 flex flex-wrap justify-end gap-3">
                        <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-teal-200 bg-white px-5 py-2.5 text-sm font-semibold text-teal-950 hover:bg-teal-100">Cancel</a>
                        <button type="submit" class="rounded-xl bg-teal-800 px-5 py-2.5 text-sm font-bold text-white hover:bg-teal-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-700">Create User</button>
                    </div>
                </section>
            </form>
        </div>
    </div>
</x-layouts.admin>
