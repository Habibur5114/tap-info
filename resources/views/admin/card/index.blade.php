@extends('admin.layouts.master')
@section('card', 'active')

@section('title') {{ $title ?? '' }} @endsection
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">{{ $title ?? 'Cards' }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{__('messages.common.dashboard')}}</a></li>
                            <li class="breadcrumb-item active">{{$title}}</li>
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
                                <h4 class="card-title">{{__('messages.common.cards')}}</h4>
                            </div>
                            <div class="card-body p-0 table-responsive">
                                <table id="dataTables" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>{{__('messages.common.image')}}</th>
                                            <th>{{__('messages.common.card_name')}}</th>
                                            <th>{{__('messages.common.user')}}</th>
                                            <th>{{__('messages.customer.contact_info')}}</th>
                                            <th>{{__('messages.common.link')}}</th>
                                            <th>{{__('messages.common.views')}}</th>
                                            <th>{{__('messages.card.last_update')}}</th>
                                            <th>{{__('messages.common.status')}}</th>
                                            <th>{{__('messages.common.actions')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($cards as $row)

                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>
                                                <img src="{{ getIcon($row->profile_image) }}" width="50"
                                                class="rounded-pill" alt="">
                                            </td>
                                            <td>{{$row?->first_name}} {{$row?->last_name}}</td>
                                            <td><a href="{{route('admin.customer.view',['id'=>$row->user_id])}}">{{$row?->user?->name}}</a></td>
                                            <td>
                                                @if($row?->email)
                                                    <p class="mb-0"><strong>Email : </strong> <a href="mailto:{{$row?->email}}">{{$row?->email}}</a>
                                                    </p>

                                                @endif

                                                @if($row?->phone)
                                                    <p class="mb-0"><strong>Phone : </strong> <a href="tel:{{$row?->phone}}">{{$row?->phone}}</a>
                                                    </p>
                                                @endif


                                            </td>
                                            <td><a href="{{route('card.preview',['card_url'=>$row->url_alias])}}" class="text-info" target="_blank">{{$row?->url_alias}}</a></td>
                                            <td>{{$row->analytics_count ?? 0}}</td>
                                            <td>{{date('d-m-Y',strtotime($row?->updated_at))}}</td>
                                            <td>
                                                @if($row->status == '1')

                                                <span class="badge badge-success">{{__('messages.common.active')}}</span>
                                                @else
                                                <span class="badge badge-danger">{{__('messages.common.deactive')}}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm" type="button"
                                                        data-toggle="dropdown" aria-expanded="false">
                                                        {{__('messages.common.actions')}}
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a href="{{route('card.preview',['card_url'=>$row->url_alias])}}" target="_blank" class="dropdown-item">{{__('messages.common.preview')}}</a>
                                                        <a href="{{route('admin.card.status',['id'=>$row->id])}}"
                                                            onclick="return confirm('Are you sure to change status?')"
                                                            class="dropdown-item">
                                                            @if($row->status == '1')

                                                                {{__('messages.common.deactive')}}
                                                            @else
                                                                {{__('messages.common.active')}}
                                                            @endif

                                                        </a>
                                                        <a href="{{route('admin.card.edit',['id'=>$row->id])}}"
                                                            class="dropdown-item">{{__('messages.common.edit')}}</a>
                                                        <a href="{{route('admin.card.delete',['id'=>$row->id])}}" id="deleteData" class="dropdown-item text-danger">{{__('messages.common.delete')}}</a>
                                                    </div>
                                                </div>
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

@endsection
