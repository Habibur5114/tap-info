@component('mail::message')
    Dear Customer,<br>
    Order #{{ $mailData['order_id'] }} is {{ $mailData['status'] }}.

    {{ config('app.name') }}
    {{ config('app.url') }}
@endcomponent
