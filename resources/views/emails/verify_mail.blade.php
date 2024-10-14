@component('mail::message')

# Hello {{ $data['name'] }},
<div style="text-align: center;">
    <p>To complete your login process, please use the following verification code:</p>
    <div style="background-color: #f0f0f0; padding: 20px; width:100%; border-radius: 5px; display: inline-block; font-size: 24px; font-weight: bold; color: #007bff;">
        {{ $verificationCode }}
    </div>
    <p>If you encounter any issues or need assistance, our support team is here to help. You can reach us at contact@hihello.com.</p>
</div>
{{-- To complete your login process, please use the following verification code:

<div style="background-color: #f0f0f0; padding: 10px; border-radius: 5px; display: inline-block;">
    <strong>{{ $verificationCode }}</strong>
</div>

Please enter this code in the application to verify your email address.

If you encounter any issues or need assistance, our support team is here to help. You can reach us at contact@hihello.com. --}}

Thank you!<br>
{{ config('app.name') }}
@endcomponent
