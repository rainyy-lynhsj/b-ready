<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your B-READY account is ready</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #111827; font-size: 14px; line-height: 1.5;">
    <p>Hello {{ $user->name }},</p>

    <p>Your B-READY Disaster Preparedness Portal account ({{ $user->role === 'trainer' ? 'DRR Trainer' : ($user->role === 'admin' ? 'Super Administrator' : 'Teacher') }}) is ready!</p>

    <p>
        Click your personal DRR Registration &amp; Account Setup Link below to set your credentials and log in:<br>
        <a href="{{ $loginUrl }}">{{ $loginUrl }}</a>
    </p>

    <p>
        Temporary password: <strong>{{ $plainPassword }}</strong><br>
        Use this temporary password for your first sign-in, then set a new password for your account.
    </p>

    <p>
        Approved Gmail: <a href="mailto:{{ $user->email }}">{{ $user->email }}</a><br>
        Portal Login URL: <a href="{{ rtrim(config('app.url'), '/') . route('login', absolute: false) }}">{{ rtrim(config('app.url'), '/') . route('login', absolute: false) }}</a>
    </p>

    <p>Thank you,<br>B-READY DRR Administration</p>
</body>
</html>
