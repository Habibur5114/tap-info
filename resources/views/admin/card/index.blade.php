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
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.dashboard') }}">{{ __('main.dashboard') }}</a></li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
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
                                <h4 class="card-title">{{ __('main.cards') }}</h4>
                            </div>
                            <div class="card-body p-0 table-responsive">
                                <table id="dataTables" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>{{ __('main.image') }}</th>
                                            <th>{{ __('main.card_name') }}</th>
                                            <th>{{ __('main.user') }}</th>
                                            <th>{{ __('main.contact_info') }}</th>
                                            <th>{{ __('main.link') }}</th>
                                            <th>{{ __('main.views') }}</th>
                                            <th>{{ __('main.last_update') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($cards as $row)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <img src="{{ getIcon($row->profile_image) }}" width="50"
                                                        class="rounded-pill" alt="">
                                                </td>
                                                <td>{{ $row?->first_name }} {{ $row?->last_name }}</td>
                                                <td><a
                                                        href="{{ route('admin.customer.view', ['id' => $row->user_id]) }}">{{ $row?->user?->name }}</a>
                                                </td>
                                                <td>
                                                    @if ($row?->email)
                                                        <p class="mb-0"><strong>Email : </strong> <a
                                                                href="mailto:{{ $row?->email }}">{{ $row?->email }}</a>
                                                        </p>
                                                    @endif

                                                    @if ($row?->phone)
                                                        <p class="mb-0"><strong>Phone : </strong> <a
                                                                href="tel:{{ $row?->phone }}">{{ $row?->phone }}</a>
                                                        </p>
                                                    @endif


                                                </td>
                                                <td><a href="{{ route('card.preview', ['card_url' => $row->url_alias]) }}"
                                                        class="text-info" target="_blank">{{ $row?->url_alias }}</a></td>
                                                <td>{{ $row->total_view }}</td>
                                                <td>{{ date('d-m-Y', strtotime($row?->updated_at)) }}</td>
                                                <td>
                                                    @if ($row->status == '1')
                                                        <span class="badge badge-success">{{ __('main.active') }}</span>
                                                    @else
                                                        <span class="badge badge-danger">{{ __('main.deactive') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a href="{{ route('card.preview', ['card_url' => $row->url_alias]) }}"
                                                                target="_blank"
                                                                class="dropdown-item">{{ __('main.preview') }}</a>
                                                            <a href="{{ route('admin.card.status', ['id' => $row->id]) }}"
                                                                onclick="return confirm('Are you sure to change status?')"
                                                                class="dropdown-item">
                                                                @if ($row->status == '1')
                                                                    {{ __('main.deactive') }}
                                                                @else
                                                                    {{ __('main.active') }}
                                                                @endif

                                                            </a>
                                                            <a href="{{ route('admin.card.edit', ['id' => $row->id]) }}"
                                                                class="dropdown-item">{{ __('main.edit') }}</a>
                                                            <a href="{{ route('admin.card.delete', ['id' => $row->id]) }}"
                                                                id="deleteData"
                                                                class="dropdown-item text-danger">{{ __('main.delete') }}</a>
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
