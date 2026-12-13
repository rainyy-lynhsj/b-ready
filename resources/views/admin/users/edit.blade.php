<x-layouts.admin>
    <x-slot name="title">Edit User — {{ $user->name }}</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-700 mb-2">
                    &larr; Back to User Directory
                </a>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit User Account &amp; Role</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold 
                        {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-800 border border-indigo-200' : ($user->role === 'trainer' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-sky-100 text-sky-800 border border-sky-200') }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-0.5">Modifying user credentials and assigned system role for <strong>{{ $user->email }}</strong>.</p>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 max-w-5xl">
        @if ($user->verification_status === 'pending')
            <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                <p class="font-bold">Account Request</p>
                <p class="mt-1 text-xs leading-5">Review the submitted information, then create the approved account. The Gmail address is shown in the account details.</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-xs">
                <p class="font-bold mb-1">Please fix the following validation errors:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Account Credentials -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-5">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">1. Account Details</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Last Name *</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">First Name *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Middle Initial (Optional)</label>
                        <input type="text" name="middle_name" maxlength="1" value="{{ old('middle_name', $user->middle_initial ?: $user->middle_name) }}"
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Suffix (Optional)</label>
                        <input type="text" name="suffix" value="{{ old('suffix', $user->suffix) }}"
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required 
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">School / Teacher Number (Optional)</label>
                        <input type="text" name="id_number" value="{{ old('id_number', $user->id_number) }}"
                               placeholder="School name or teacher number"
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20">
                    </div>

                    @if ($user->verification_status !== 'pending')
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Change Password (leave blank to keep current)</label>
                            <input type="password" name="password"
                                   placeholder="Enter new password (min. 8 chars)"
                                   class="w-full text-xs rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Account Status</label>
                            <label class="flex items-center gap-2.5 mt-2 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1"
                                       @checked(old('is_active', $user->is_active ?? true))
                                       @disabled($user->id === auth()->id())
                                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <span class="text-xs font-semibold text-slate-700">Account is Active</span>
                            </label>
                            @if ($user->id === auth()->id())
                                <span class="text-[11px] text-slate-400 block mt-1">You cannot deactivate your own active session.</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Role Selection -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-5">
                <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">2. Assigned Role</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <label class="relative flex flex-col p-4 rounded-xl border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-50 transition">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Teacher</span>
                            <input type="radio" name="role" value="teacher" 
                                   @checked(old('role', $user->role) === 'teacher')
                                   onchange="handleRoleChange('teacher')"
                                   class="text-emerald-600 focus:ring-emerald-500">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-2">Sequential learning, classroom packages, student drills, auto certificate.</p>
                    </label>

                    <label class="relative flex flex-col p-4 rounded-xl border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-50 transition">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">DRR Trainer</span>
                            <input type="radio" name="role" value="trainer" 
                                   @checked(old('role', $user->role) === 'trainer')
                                   onchange="handleRoleChange('trainer')"
                                   class="text-emerald-600 focus:ring-emerald-500">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-2">Workshop cohorts, courses, quizzes, and learner progress tracking.</p>
                    </label>

                    <label class="relative flex flex-col p-4 rounded-xl border border-slate-200 bg-slate-50/50 cursor-pointer hover:bg-slate-50 transition">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Super Administrator</span>
                            <input type="radio" name="role" value="admin" 
                                   @checked(old('role', $user->role) === 'admin')
                                   onchange="handleRoleChange('admin')"
                                   class="text-emerald-600 focus:ring-emerald-500">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-2">Full system authority, roles, and security governance.</p>
                    </label>
                </div>
            </div>

            @if ($user->verification_status === 'pending')
                <section id="invitation" aria-labelledby="invitation-heading" class="scroll-mt-24 rounded-2xl border border-teal-200 bg-teal-50 p-5 sm:p-6">
                    <h2 id="invitation-heading" class="text-lg font-bold text-teal-950">Review and create</h2>
                    <p class="mt-2 text-sm leading-6 text-teal-900">B-READY will send the sign-in details and account setup link to the Gmail address entered above after the account is created.</p>
                    <div class="mt-5 flex flex-wrap justify-end gap-3">
                        <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-teal-200 bg-white px-5 py-2.5 text-sm font-semibold text-teal-950 hover:bg-teal-100">Cancel</a>
                        <button type="submit" class="rounded-xl bg-teal-800 px-5 py-2.5 text-sm font-bold text-white hover:bg-teal-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-700">Create User</button>
                    </div>
                </section>
            @else
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 text-xs font-bold hover:bg-slate-50 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm shadow-emerald-600/30 transition">
                        Save Changes
                    </button>
                </div>
            @endif
        </form>
    </div>
</x-layouts.admin>
