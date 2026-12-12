<?php

namespace App\Services;

use App\Mail\UserInvitationMail;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BrevoMailService
{
    /**
     * Send user invitation email via Brevo API or SMTP.
     *
     * @return array{success: bool, message: string, method: string}
     */
    public function sendInvitation(User $user, string $plainPassword, string $loginUrl): array
    {
        $brevoApiKey = config('services.brevo.api_key', env('BREVO_API_KEY'));

        // 1. If Brevo REST API Key is configured (starts with xkeysib-), prioritize sending via Brevo v3 API directly
        if (! empty($brevoApiKey) && str_starts_with($brevoApiKey, 'xkeysib-')) {
            $apiResult = $this->sendViaBrevoApi($user, $plainPassword, $loginUrl, $brevoApiKey);
            if ($apiResult['success']) {
                return $apiResult;
            }
            Log::warning('Brevo API delivery failed, falling back to SMTP: ' . $apiResult['message']);
        }

        $driver = config('mail.default');
        if ($driver === 'log') {
            return [
                'success' => false,
                'method' => $driver,
                'message' => 'The configured mailer writes to a log. Configure Brevo SMTP or its API to send invitations.',
            ];
        }

        try {
            Mail::to($user->email)->send(
                new UserInvitationMail($user, $plainPassword, $loginUrl)
            );

            return [
                'success' => $driver !== 'array',
                'method' => $driver,
                'message' => $driver === 'array'
                    ? 'The test mailer does not deliver email.'
                    : 'The mail provider accepted the invitation.',
            ];
        } catch (\Throwable $e) {
            Log::warning('Brevo SMTP delivery error: ' . $e->getMessage());

            return [
                'success' => false,
                'method' => 'failed',
                'message' => 'Check the mail provider settings or use the invitation link below.',
            ];
        }
    }

    public function sendViaBrevoApi(User $user, string $plainPassword, string $loginUrl, string $apiKey): array
    {
        try {
            $senderEmail = config('mail.from.address', 'mvillarosa709@gmail.com');
            $senderName = config('mail.from.name', 'B-READY Disaster Preparedness');

            $mailable = new UserInvitationMail($user, $plainPassword, $loginUrl);
            $htmlContent = $mailable->render();
            $subject = $mailable->envelope()->subject;

            $response = Http::withHeaders([
                'api-key' => $apiKey,
                'accept' => 'application/json',
                'content-type' => 'application/json',
            ])->timeout(12)->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => [
                    'name' => $senderName,
                    'email' => $senderEmail,
                ],
                'to' => [
                    [
                        'email' => $user->email,
                        'name' => $user->name,
                    ],
                ],
                'subject' => $subject,
                'htmlContent' => $htmlContent,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'method' => 'brevo_api',
                    'message' => "Matagumpay na naipadala ang login credentials at link kay {$user->email} gamit ang Brevo API!",
                ];
            }

            $errorMessage = $response->json('message') ?? $response->body();

            return [
                'success' => false,
                'method' => 'brevo_api',
                'message' => "Brevo API error: {$errorMessage}",
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'method' => 'brevo_api',
                'message' => "Brevo API network exception: " . $e->getMessage(),
            ];
        }
    }

    /**
     * Send an email notification to the DRR Super Admin when a teacher requests an account.
     */
    public function sendAccountRequestAlertToAdmin(User $requester): array
    {
        $adminEmail = config('mail.admin_notification_email', env('ADMIN_NOTIFICATION_EMAIL', 'zhardsnathanj@gmail.com'));
        $brevoApiKey = config('services.brevo.api_key', env('BREVO_API_KEY'));
        $reviewUrl = route('admin.users.index', ['status' => 'pending']);

        $subject = "[B-READY DRR] New Account Request: {$requester->name} ({$requester->email})";
        $htmlContent = "
            <div style='font-family: Arial, sans-serif; max-width: 580px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;'>
                <div style='background: #059669; color: #fff; padding: 20px 24px;'>
                    <h2 style='margin:0; font-size: 18px;'>New B-READY Account Request</h2>
                </div>
                <div style='padding: 24px; color: #1e293b; font-size: 14px; line-height: 1.6;'>
                    <p>Hello DRR Administrator,</p>
                    <p>A new user has submitted an account request on B-READY:</p>
                    <ul style='background: #f8fafc; padding: 16px 28px; border-radius: 8px; border: 1px solid #e2e8f0;'>
                        <li><strong>Name:</strong> {$requester->name}</li>
                        <li><strong>Gmail:</strong> {$requester->email}</li>
                        <li><strong>Requested Role:</strong> " . ucfirst($requester->role) . "</li>
                        <li><strong>ID / School:</strong> " . ($requester->id_number ?: 'N/A') . "</li>
                    </ul>
                    <p>Log in to the Super Admin User Directory to approve this request and send their unique registration link:</p>
                    <p style='margin-top: 20px;'>
                        <a href='{$reviewUrl}' style='background: #059669; color: #fff; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: bold;'>Review Account Request &rarr;</a>
                    </p>
                </div>
            </div>
        ";

        if (! empty($brevoApiKey) && str_starts_with($brevoApiKey, 'xkeysib-')) {
            try {
                $response = Http::withoutVerifying()->withHeaders([
                    'api-key' => $brevoApiKey,
                    'accept' => 'application/json',
                    'content-type' => 'application/json',
                ])->timeout(10)->post('https://api.brevo.com/v3/smtp/email', [
                    'sender' => [
                        'name' => config('mail.from.name', 'B-READY Disaster Preparedness'),
                        'email' => config('mail.from.address', 'mvillarosa709@gmail.com'),
                    ],
                    'to' => [['email' => $adminEmail, 'name' => 'DRR Super Admin']],
                    'subject' => $subject,
                    'htmlContent' => $htmlContent,
                ]);

                if ($response->successful()) {
                    return ['success' => true, 'method' => 'brevo_api', 'message' => "Sent admin alert to {$adminEmail}"];
                }
            } catch (\Throwable $e) {
                Log::warning('Admin alert Brevo API error: ' . $e->getMessage());
            }
        }

        try {
            Mail::html($htmlContent, function ($message) use ($adminEmail, $subject) {
                $message->to($adminEmail)->subject($subject);
            });
            return ['success' => true, 'method' => config('mail.default'), 'message' => "Recorded admin alert for {$adminEmail}"];
        } catch (\Throwable $e) {
            Log::warning('Admin alert mail error: ' . $e->getMessage());
            return ['success' => false, 'method' => 'failed', 'message' => $e->getMessage()];
        }
    }
}
