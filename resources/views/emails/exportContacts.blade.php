@component('mail::message')
# Your Contacts Export

Hello {{ $userName }},

You requested an export of your contacts. Please find the attached ZIP file.

@component('mail::button', ['url' => ''])
Download ZIP File
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
