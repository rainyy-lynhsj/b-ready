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

        // Prefer the Brevo API when configured. Do not retry through SMTP after
        // an API error because a timeout may mean Brevo already accepted it.
        if (is_string($brevoApiKey) && trim($brevoApiKey) !== '') {
            if (! str_starts_with(trim($brevoApiKey), 'xkeysib-')) {
                return [
                    'success' => false,
                    'method' => 'brevo_api',
                    'message' => 'The Brevo API key is not valid. Add the API key from Brevo (it starts with xkeysib-) to BREVO_API_KEY.',
                ];
            }

            $result = $this->sendViaBrevoApi($user, $plainPassword, $loginUrl, trim($brevoApiKey));
            if (! $result['success']) {
                Log::warning('Brevo API delivery failed: ' . $result['message']);
            }

            return $result;
        }

        // SMTP remains a Brevo delivery option for installations that do not
        // use the REST API. Explicitly select SMTP so the default Laravel
        // mailer (for example, log or array) cannot report a false success.
        $smtp = config('mail.mailers.smtp');
        $smtpPassword = trim((string) ($smtp['password'] ?? ''));
        $hasPlaceholderPassword = preg_match('/^(your_.*_here|placeholder|changeme)$/i', $smtpPassword) === 1;

        $mailIsFaked = Mail::getFacadeRoot() instanceof \Illuminate\Support\Testing\Fakes\MailFake;

        if (! $mailIsFaked && (empty($smtp['host']) || empty($smtp['username']) || $smtpPassword === '' || $hasPlaceholderPassword)) {
            return [
                'success' => false,
                'method' => 'brevo_smtp',
                'message' => 'Brevo is not configured yet. Add a Brevo API key to BREVO_API_KEY, or set the Brevo SMTP username and password in MAIL_USERNAME and MAIL_PASSWORD.',
            ];
        }

        try {
            Mail::mailer('smtp')->to($user->email)->send(
                new UserInvitationMail($user, $plainPassword, $loginUrl)
            );

            return [
                'success' => true,
                'method' => 'brevo_smtp',
                'message' => 'Brevo SMTP accepted the invitation.',
            ];
        } catch (\Throwable $e) {
            $exceptionMessage = $e->getMessage();
            Log::warning('Brevo SMTP delivery error: ' . $exceptionMessage);

            $userMessage = str_contains(strtolower($exceptionMessage), 'unauthorized ip address')
                || str_contains($exceptionMessage, '525 5.7.1')
                ? 'Brevo blocked this send because the server IP is not authorized. In Brevo, open Settings → Security → Authorized IPs and authorize the current public IP of the computer running B-READY, or turn off SMTP IP blocking. Then try sending again.'
                : 'Brevo SMTP could not send the email. Check the SMTP key, verified sender address, and connection settings.';

            return [
                'success' => false,
                'method' => 'brevo_smtp',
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
                    'message' => "Brevo accepted the account setup email for {$user->email}.",
                ];
            }

            $errorMessage = $response->json('message')
                ?? $response->json('code')
                ?? 'Brevo rejected the request. Check the API key and verified sender.';

            return [
                'success' => false,
                'method' => 'brevo_api',
                'message' => "Brevo API error: {$errorMessage}",
            ];
        } catch (\Throwable $e) {
            Log::warning('Brevo API network error: ' . $e->getMessage());

            return [
                'success' => false,
                'method' => 'brevo_api',
                'message' => 'Could not connect to Brevo. Check the server network connection and try again.',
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
