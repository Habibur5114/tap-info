@component('mail::message')
    # {{ $mailData['title'] }}

    ## Purchase Details
    - **Product Name:** {{ $mailData['data']['plan_name'] }}
    - **Product Duration (in days):** {{ $mailData['data']['plan_duration'] }} days
    - **Product Price:** {{ $mailData['data']['plan_price'] }}
    - **Product Expired Date:** {{ $mailData['data']['expired_date'] }}

    {{-- @component('mail::button')
View Transaction Details
@endcomponent --}}

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
