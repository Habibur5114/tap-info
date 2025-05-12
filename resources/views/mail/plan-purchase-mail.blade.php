@component('mail::message')
    # {{ $mailData['title'] }}

    ## Plan Details
    - **Plan Name:** {{ $mailData['data']['plan_name'] }}
    - **Plan Duration (in days):** {{ $mailData['data']['plan_duration'] }} days
    - **Plan Price:** {{ $mailData['data']['currency'] ?? 'USD' }} {{ $mailData['data']['plan_price'] }}
    - **Plan Expired Date:** {{ $mailData['data']['expired_date'] }}

    {{-- @component('mail::button')
View Transaction Details
@endcomponent --}}

    Thanks,
    {{ config('app.name') }}
@endcomponent
