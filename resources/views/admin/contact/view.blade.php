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
            <td>{{ $row->email }}</td>
        </tr>
        <tr>
            <td>{{ __('main.phone') }}</td>
            <td>{{ $row->phone }}</td>
        </tr>
        <tr>
            <td>{{ __('main.reason_inquiry') }}</td>
            <td>{{ $row->reason }}</td>
        </tr>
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
