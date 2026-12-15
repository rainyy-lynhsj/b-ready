<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\BrevoMailService;
use Illuminate\Console\Command;

class TestBrevoMailCommand extends Command
{
    protected $signature = 'mail:test-brevo {email? : The recipient email address}';
    protected $description = 'Send a test invitation email via Brevo to verify SMTP or API configuration';

    public function handle(BrevoMailService $brevoService): int
    {
        $recipientEmail = $this->argument('email') ?? config('mail.from.address', 'mvillarosa709@gmail.com');
        $this->info("Initiating Brevo test email to: {$recipientEmail}...");

        // Keep this diagnostic command read-only: never overwrite a real
        // account's password just to send a test invitation.
        $tempUser = new User([
            'name' => 'Teacher',
            'email' => $recipientEmail,
            'role' => 'teacher',
        ]);

        $password = 'teacherbready123!';
        $result = $brevoService->sendInvitation($tempUser, $password, url('/login'));

        if ($result['success']) {
            $this->info("✓ SUCCESS ({$result['method']}): {$result['message']}");
            return Command::SUCCESS;
        }

        $this->error("✗ FAILED: {$result['message']}");
        return Command::FAILURE;
    }
}
