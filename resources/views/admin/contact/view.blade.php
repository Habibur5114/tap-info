
@php
$row = $data['row']
@endphp
<div class="card-body table-responsive p-4">
    <table class="table">
        <tr>
            <td>{{__('messages.common.name')}}</td>
            <td>{{ $row->name }}</td>
        </tr>
        <tr>
            <td>{{__('messages.common.email')}}</td>
            <td>{{ $row->email }}</td>
        </tr>
        <tr>
            <td>{{__('messages.common.phone')}}</td>
            <td>{{ $row->phone }}</td>
        </tr>
        <tr>
            <td>{{__('messages.contact.reason_inquiry')}}</td>
            <td>{{ $row->reason }}</td>
        </tr>
        <tr>
            <td>{{__('messages.common.date')}}</td>
            <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>
        </tr>
        <tr>
            <td>{{__('messages.common.message')}}</td>
            <td>{{ $row->message }}</td>
        </tr>
    </table>
</div>

