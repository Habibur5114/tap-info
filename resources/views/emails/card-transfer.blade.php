@component('mail::message')
# {{ $userName }} has created a digital business card for you

You have received a digital business card transfer request.

Please follow the instructions below to claim your card:

### Ready to start using your Taponlink card? Follow these steps:
1. Tap the button below to create an account and claim your card. (If you already have a Taponlink account, your new card will appear in your existing account.)
2. Share your new digital business card (here's how)!

@component('mail::button', ['url' => $url])
Claim your card
@endcomponent

Please note that the link above will expire in 60 days. Please reply to this email if you have issues with claiming your card.

Happy sharing!
{{ config('app.name') }}
@endcomponent

