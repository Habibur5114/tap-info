@extends('admin.layouts.master')

@section('contact', 'active')
@section('title') {{ $data['title'] ?? __('main.contact') }} @endsection

@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h3 class="card-title">{{__('main.manage_contact')}} </h3>
                                    </div>

                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table ">
                                    <thead>
                                        <tr>
                                            <th width="5%">{{ __('main.sl') }}</th>
                                            <th width="10%">{{__('main.name')}}</th>
                                            <th width="10%">{{__('main.email')}}</th>
                                            {{-- <th width="10%">Phone</th> --}}
                                            {{-- <th width="15%">Reason for Inquiry</th> --}}
                                            <th width="15%">{{__('main.message')}}</th>
                                            <th width="10%">{{__('main.date')}}</th>
                                            <th width="10%">{{__('main.action')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data['rows']) && count($data['rows']) > 0)
                                            @foreach ($data['rows'] as $key => $row)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $row->name }}</td>
                                                    <td>
                                                        <a href="mailto:{{ $row->email }}">{{ $row->email }}</a>
                                                    </td>
                                                    {{-- <td>{{ $row->phone }}</td>
                                                    <td>{{ $row->reason }}</td> --}}
                                                    <td>{{ \Illuminate\Support\Str::limit($row->message,100,"...") }}</td>

                                                    <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>

                                                    </td>
                                                    <td>

                                                        <div class="dropdown">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                                type="button" data-toggle="dropdown" aria-expanded="false">
                                                                {{ __('main.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                @if (Auth::user()->can('admin.contact.view'))
                                                                    <a href="javascript:void(0)" class="dropdown-item view" data-id="{{$row->id}}">
                                                                        <i class="fa-solid fa-eye"></i> {{__('main.view')}}
                                                                    </a>
                                                                @endif
                                                                {{-- @if (Auth::user()->can('admin.contact.edit'))
                                                                    <a href="javascript:void(0)" class="btn btn-secondary edit btn-xs" data-id="{{$row->id}}" >Edit</a>
                                                                @endif --}}
                                                                @if (Auth::user()->can('admin.contact.delete'))
                                                                <a href="{{ route('admin.contact.delete',$row->id) }}" id="deleteData" class="dropdown-item">
                                                                    <i class="fa-solid fa-trash-can"></i> {{__('main.delete')}}
                                                                </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

{{-- edit modal --}}
<div class="modal fade" id="viewContactModal" tabindex="-1" aria-labelledby="viewContactModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewContactModalLabel">{{__('main.view_contact')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                   <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Close">
                </button>
            </div>
            <div class="modal-body p-0">
                <div id="modal_body"></div>

            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script type="text/javascript">
    $(document).on('click', '.view', function() {
        let cat_id = $(this).data('id');
        $.get('contact/'+cat_id+'/view', function(data) {
            console.log(data);
            $('#viewContactModal').modal('show');
            $('#modal_body').html(data);
        });
    });
</script>
@endpush
