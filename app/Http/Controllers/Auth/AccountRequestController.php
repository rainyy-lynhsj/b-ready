<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BrevoMailService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class AccountRequestController extends Controller
{
    public function __construct(
        protected BrevoMailService $brevoMailService
    ) {}

    /**
     * Show the "Request DRR Account" form for teachers/trainers.
     */
    public function create(): View
    {
        return view('auth.request-account');
    }

    /**
     * Store a new account request and notify the DRR Super Admin via Gmail/Brevo.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'first_name' => ['nullable', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:1'],
            'suffix' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'role' => ['required', 'in:teacher,trainer'],
            'id_number' => [
                'exclude_unless:role,teacher',
                'required_if:role,teacher',
                'string',
                'max:100',
            ],
        ]);

        if (! filled($validated['first_name'] ?? null) && ! filled($validated['name'] ?? null)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'first_name' => 'The first name field is required.',
            ]);
        }
        if (! filled($validated['last_name'] ?? null) && ! filled($validated['name'] ?? null)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'last_name' => 'The last name field is required.',
            ]);
        }

        $fullName = filled($validated['name'] ?? null)
            ? $validated['name']
            : collect([
                $validated['first_name'] ?? null,
                $validated['middle_name'] ?? null,
                $validated['last_name'] ?? null,
                $validated['suffix'] ?? null,
            ])
                ->filter(fn ($part) => filled($part))
                ->implode(' ');

        $existing = User::where('email', $validated['email'])->first();

        if ($existing && ($existing->is_active ?? false) && $existing->verification_status === 'approved') {
            return redirect()->route('login')
                ->with('status', 'This email already has an active B-READY account. Please sign in.');
        }

        $token = Str::random(48);

        $user = User::updateOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $fullName,
                'first_name' => $validated['first_name'] ?? null,
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'] ?? null,
                'suffix' => $validated['suffix'] ?? null,
                'password' => Hash::make(Str::random(24)),
                'role' => $validated['role'],
                'id_number' => $validated['id_number'] ?? null,
                'is_active' => false,
                'verification_status' => 'pending',
                'invitation_token' => $token,
                'permissions' => User::defaultPermissionsForRole($validated['role']),
            ]
        );

        // Notify DRR Admin via Brevo/Mail
        $this->brevoMailService->sendAccountRequestAlertToAdmin($user);

        $adminEmail = config('mail.admin_notification_email', env('ADMIN_NOTIFICATION_EMAIL', 'zhardsnathanj@gmail.com'));
        $subject = rawurlencode("[B-READY DRR] Account Request from {$user->name} ({$user->email})");
        $body = rawurlencode(
            "Hello DRR Administrator,\n\n" .
            "I would like to request a B-READY " . ucfirst($user->role) . " account.\n\n" .
            "Full Name: {$user->name}\n" .
            "Gmail: {$user->email}\n" .
            "Role: " . ucfirst($user->role) . "\n" .
            "ID / School Info: " . ($user->id_number ?: 'N/A') . "\n\n" .
            "Please approve my request and send me my B-READY Account Setup Link.\n\n" .
            "Thank you!"
        );
        $gmailComposeToDrr = "https://mail.google.com/mail/?view=cm&fs=1&to={$adminEmail}&su={$subject}&body={$body}";

        return redirect()->route('account.request.create')
            ->with('request_submitted', [
                'name' => $user->name,
                'email' => $user->email,
                'role' => ucfirst($user->role),
                'admin_email' => $adminEmail,
                'gmail_url' => $gmailComposeToDrr,
            ]);
    }

    /**
     * Show the invitation link page where the teacher inputs their credentials to complete account creation.
     */
    public function showAcceptForm(string $token): View
    {
        $user = $this->invitedUser($token);

        return view('auth.accept-invitation', compact('user', 'token'));
    }

    /**
     * Complete account setup from the DRR invitation link.
     */
    public function acceptInvitation(Request $request, string $token): RedirectResponse
    {
        $user = $this->invitedUser($token);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'id_number' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user->update([
            'name' => $validated['name'],
            'id_number' => $validated['id_number'] ?? $user->id_number,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
            'verification_status' => 'approved',
            'email_verified_at' => now(),
            'must_change_password' => false,
            'invitation_token' => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $destination = match ($user->role) {
            'admin' => route('admin.dashboard', absolute: false),
            'trainer' => route('trainer.dashboard', absolute: false),
            default => route('teacher.dashboard', absolute: false),
        };

        return redirect($destination)
            ->with('success', "Welcome to B-READY, {$user->name}! Your account has been activated.");
    }

    private function invitedUser(string $token): User
    {
        $user = User::where('invitation_token', $token)->firstOrFail();

        abort_if(Auth::check() && Auth::id() !== $user->id, 403,
            'Open this invitation in a private browser window to keep your current account signed in.');

        return $user;
    }
}
