<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BrevoMailService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        protected BrevoMailService $brevoMailService
    ) {}
    /**
     * Display a listing of all system users.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, ['admin', 'trainer', 'teacher'])) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'pending') {
                $query->where('verification_status', 'pending');
            }
        }

        $users = $query->orderBy('name', 'asc')->paginate(15)->withQueryString();

        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'trainers' => User::where('role', 'trainer')->count(),
            'teachers' => User::where('role', 'teacher')->count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'pending' => User::where('verification_status', 'pending')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Show form for creating a new user with role & permissions.
     */
    public function create(): View
    {
        $allPermissions = User::allAvailablePermissions();
        $defaultTrainerPermissions = User::defaultPermissionsForRole('trainer');
        $defaultTeacherPermissions = User::defaultPermissionsForRole('teacher');

        return view('admin.users.create', compact('allPermissions', 'defaultTrainerPermissions', 'defaultTeacherPermissions'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $allPermKeys = array_keys(User::allAvailablePermissions());
        $usesNameParts = $request->hasAny(['last_name', 'first_name', 'middle_name', 'suffix']);
        $requiredNamePart = Rule::requiredIf($usesNameParts || ! $request->filled('name'));

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'last_name' => [$requiredNamePart, 'nullable', 'string', 'max:255'],
            'first_name' => [$requiredNamePart, 'nullable', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,trainer,teacher'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($allPermKeys)],
        ]);

        $nameParts = $usesNameParts ? Arr::only($validated, ['first_name', 'middle_name', 'last_name', 'suffix']) : [];
        $middleName = $nameParts['middle_name'] ?? null;
        $name = $usesNameParts
            ? implode(' ', array_filter([
                $nameParts['first_name'], $middleName, $nameParts['last_name'], $nameParts['suffix'] ?? null,
            ], fn ($part) => $part !== null))
            : $validated['name'];

        if (Str::length($name) > 255) {
            throw ValidationException::withMessages(['first_name' => 'The combined name may not exceed 255 characters.']);
        }

        $permissions = $validated['role'] === 'admin'
            ? $allPermKeys
            : ($validated['permissions'] ?? User::defaultPermissionsForRole($validated['role']));

        $token = Str::random(48);

        $user = User::create([
            ...$nameParts,
            'name' => $name,
            'middle_initial' => $middleName === null ? null : Str::upper(Str::substr($middleName, 0, 1)),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
            'permissions' => $permissions,
            'email_verified_at' => now(),
            'must_change_password' => true,
            'verification_status' => 'approved',
            'invitation_token' => $token,
            'invitation_sent_at' => now(),
        ]);

        $portalUrl = rtrim(config('app.url'), '/');
        $invitationUrl = $portalUrl . route('invitation.accept', $token, absolute: false);
        $mailResult = $this->brevoMailService->sendInvitation($user, $validated['password'], $invitationUrl);

        $redirect = redirect()->route('admin.users.index')
            ->with('new_user_provisioned', [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'login_url' => $portalUrl . route('login', absolute: false),
                'invitation_url' => $invitationUrl,
                'mail_sent' => $mailResult['success'],
                'mail_message' => $mailResult['message'],
            ]);

        if ($mailResult['success']) {
            return $redirect;
        }

        return $redirect->with('warning', "Account created for {$user->name}. The invitation could not be emailed. {$mailResult['message']}");
    }

    /**
     * Show form for editing an existing user and their permissions.
     */
    public function edit(User $user): View
    {
        $allPermissions = User::allAvailablePermissions();
        $userEffectivePermissions = $user->getEffectivePermissions();

        return view('admin.users.edit', compact('user', 'allPermissions', 'userEffectivePermissions'));
    }

    /**
     * Update the user and their assigned role/permissions.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $allPermKeys = array_keys(User::allAvailablePermissions());

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'in:admin,trainer,teacher'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($allPermKeys)],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->is_active = $request->boolean('is_active', true);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($validated['role'] === 'admin') {
            $user->permissions = $allPermKeys;
        } else {
            // If permissions were explicitly submitted, use them, otherwise assign role defaults
            $user->permissions = $request->has('permissions')
                ? ($validated['permissions'] ?? [])
                : User::defaultPermissionsForRole($validated['role']);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', "Account and access permissions for '{$user->name}' updated successfully.");
    }

    /**
     * Toggle active/inactive status of a user.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own administrative account.');
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        $statusLabel = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "User '{$user->name}' has been {$statusLabel}.");
    }

    /**
     * Generate/refresh a unique DRR Invitation Link for a user and send it to their Gmail.
     */
    public function sendInvitationLink(User $user): RedirectResponse
    {
        $token = $user->invitation_token ?: Str::random(48);
        $tempPassword = 'BReady-' . Str::upper(Str::random(4)) . '!';

        $user->update([
            'invitation_token' => $token,
            'invitation_sent_at' => now(),
        ]);

        $invitationUrl = route('invitation.accept', $token);
        $mailResult = $this->brevoMailService->sendInvitation($user, $tempPassword, $invitationUrl);

        return redirect()->route('admin.users.index')
            ->with('new_user_provisioned', [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $tempPassword,
                'role' => $user->role,
                'login_url' => route('login'),
                'invitation_url' => $invitationUrl,
                'mail_sent' => $mailResult['success'],
                'mail_message' => $mailResult['message'],
            ])
            ->with('success', "Generated DRR Invitation Link for '{$user->name}' ({$user->email}). You can copy the link or send it directly via Gmail below!");
    }

    /**
     * Delete a user account.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own administrative account.');
        }

        if ($user->email === 'adminbready@gmail.com') {
            return back()->with('error', 'The primary Super Admin account cannot be deleted.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$name}' was successfully deleted from the platform.");
    }
}
