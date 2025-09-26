<x-mail::message>
# Password Reset Request

Hello {{ $name }},

We received a request to reset the password for your {{ config('app.name') }} account. Please use the One-Time Password (OTP) below to proceed with resetting your password.

## Your OTP: **{{ $code }}**

This OTP is valid for the next 10 minutes. If you didn't request this, you can safely ignore this email.

If you're having any issues or need further assistance, feel free to contact our support team.

Thanks,<br>
The {{ config('app.name') }} Team
</x-mail::message>
