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

        $smtpPassword = config('mail.mailers.smtp.password');
        $smtpUsername = config('mail.mailers.smtp.username');

        if (empty($smtpPassword) || empty($smtpUsername) || empty(config('mail.from.address'))) {
            return [
                'success' => false,
                'method' => 'brevo_smtp',
                'message' => 'Brevo SMTP credentials are missing. Configure MAIL_USERNAME, MAIL_PASSWORD, and MAIL_FROM_ADDRESS in .env.',
            ];
        }

        try {
            Mail::mailer('smtp')->to($user->email)->send(
                new UserInvitationMail($user, $plainPassword, $loginUrl)
            );

            return [
                'success' => true,
                'method' => 'brevo_smtp',
                'message' => "Brevo accepted the invitation for {$user->email}.",
            ];
        } catch (\Throwable $e) {
            Log::warning('Brevo SMTP delivery error: ' . $e->getMessage());

            $message = $e->getMessage();
            $userMessage = str_contains($message, '535')
                ? 'Brevo rejected the SMTP login. Update MAIL_USERNAME and MAIL_PASSWORD with current Brevo SMTP credentials.'
                : (str_contains($message, '550')
                    ? 'Brevo rejected the sender address. Verify MAIL_FROM_ADDRESS in Brevo and try again.'
                    : 'Brevo could not accept the invitation. Check the SMTP settings and try again.');

            return [
                'success' => false,
                'method' => 'failed',
                'message' => $userMessage,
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
                $response = Http::withHeaders([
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
