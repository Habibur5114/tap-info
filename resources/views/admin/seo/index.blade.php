@extends('admin.layouts.master')

@section('seo', 'active')
@section('title') {{ $data['title'] ?? '' }} @endsection

@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">{{$data['title']}}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{__('messages.common.dashboard')}}</a></li>
                            <li class="breadcrumb-item active">{{$data['title']}}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h3 class="card-title">{{__('messages.seo.manage_seo')}}</h3>
                                    </div>

                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead class="text-center">
                                        <tr>
                                            <th width="5%">SN</th>
                                            <th>{{__('messages.seo.page_name')}}</th>
                                            <th>{{__('messages.seo.meta_title')}}</th>
                                            <th>{{__('messages.seo.meta_desc')}}</th>
                                            <th width="15%">{{__('messages.common.image')}}</th>
                                            <th width="15%">{{__('messages.common.action')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach (($data['rows']) as $key => $seo)
                                            <tr class="text-center">
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    {{ $seo->page_slug }}
                                                </td>
                                                <td>{{ Str::limit($seo->title, 25) }}</td>
                                                <td>
                                                    {{ Str::limit($seo->description, 35) }}
                                                </td>
                                                <td>
                                                    <img width="20%" src="{{ asset($seo->image) }}" alt="image">
                                                </td>

                                                <td>
                                                    @if (Auth::user()->can('admin.seo.view'))
                                                        <a href="javascript:void(0)" class="btn btn-primary btn-xs view" data-id="{{$seo->id}}">{{__('messages.common.view')}}</a>
                                                    @endif
                                                    @if (Auth::user()->can('admin.seo.edit'))
                                                        <a href="{{ route('admin.seo.edit', $seo->id) }}"
                                                            class="btn btn-secondary btn-xs">{{__('messages.common.edit')}}
                                                        </a>
                                                    @endif
                                                    {{-- @if (Auth::user()->can('admin.seo.delete'))
                                                        <a href="{{ route('admin.seo.delete',$seo->id) }}" id="deleteData" class="btn btn-danger btn-xs">Delete</a>
                                                    @endif --}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

{{-- View modal --}}
<div class="modal fade" id="viewSeoModal" tabindex="-1" aria-labelledby="viewSeoModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewSeoModalLabel">{{__('messages.seo.view_seo_info')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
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
        $.get('seo/'+cat_id+'/view', function(data) {
            console.log(data);
            $('#viewSeoModal').modal('show');
            $('#modal_body').html(data);
        });
    });
</script>
@endpush
