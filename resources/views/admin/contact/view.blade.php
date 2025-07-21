@php
    $row = $data['row'];
@endphp
<div class="card-body table-responsive p-0">
    <table class="table">
        <tr>
            <td>{{ __('main.name') }}</td>
            <td>{{ $row->name }}</td>
        </tr>
        <tr>
            <td>{{ __('main.email') }}</td>
            <td>
                <a href="mailto:{{ $row->email }}">{{ $row->email }}</a>
            </td>
        </tr>

        @if(!empty($row->jobtitle))
        <tr>
            <td>{{ __('main.job_title') }}</td>
            <td>{{ $row->jobtitle }}</td>
        </tr>
        @endif
        
        <tr>
            <td>{{ __('main.phone') }}</td>
            <td>
                <a href="tel:+{{ $row->country_code.$row->phone }}">{{!empty($row->country_code) ? '+' : ''}}{{ $row->country_code.$row->phone }}</a>
            </td>
        </tr>
        <tr>
            <td>{{ __('main.reason_inquiry') }}</td>
            <td>{{ $row->reason }}</td>
        </tr>

        @if(!empty($row->website_url))
        <tr>
            <td>{{ __('main.website_url') }}</td>
            <td>
                <a href="{{ $row->website_url }}" target="_blank" rel="noopener noreferrer">{{ $row->website_url }}</a>
            </td>
        </tr>
        @endif

        @if(!empty($row->employee_number))
        <tr>
            <td>{{ __('main.number_of_employees_at_company') }}</td>
            <td>{{ $row->employee_number }}</td>
        </tr>
        @endif

        <tr>
            <td>{{ __('main.date') }}</td>
            <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>
        </tr>
        <tr>
            <td colspan="2">
                {{ __('main.message') }}
                <br>
                <br>
                {{ $row->message }}
            </td>
        </tr>
    </table>
</div>
