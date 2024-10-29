@extends('admin.layouts.master')
@section('plan', 'active')

@section('title') {{ $title ?? '' }} @endsection
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">{{ $title ?? __('main.plan') }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.dashboard') }}">{{ __('main.dashboard') }}</a></li>
                            <li class="breadcrumb-item active">{{ __('main.plan') }}</li>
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
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="">
                                        <h4 class="card-title">{{ $title ?? __('main.plan') }}</h4>
                                    </div>
                                    <div class="">
                                        <a href="{{ route('admin.plan.create') }}"
                                            class="btn btn-sm btn-primary">{{ __('messages.plan.add_plan') }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>{{ __('messages.plan.plan_name') }}</th>
                                            <th>{{ __('main.price') }}</th>
                                            <th>{{ __('messages.plan.no_of_vcards') }}</th>
                                            <th>{{ __('messages.plan.package_limitations') }}</th>
                                            <th>{{ __('main.digital_wallet') }}</th>
                                            <th>{{ __('main.self_branding') }}</th>
                                            <th>{{ __('main.analytics') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($plan as $key => $row)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    @if (checkFrontLanguageSession() == 'en')
                                                        {{ $row->name }}
                                                    @elseif(checkFrontLanguageSession() == 'de')
                                                        {{ $row->name_de }}
                                                    @endif
                                                </td>
                                                <td>{{ $row->currency }}{{ number_format($row->price, 2) }}</td>
                                                <td>{{ $row->no_of_vcards }}</td>
                                                <td>{{ $row->day }} {{ __('main.days') }}</td>
                                                <td>{{ $row->digital_wallet == 1 ? __('main.yess') : __('main.noo') }}</td>
                                                <td>{{ $row->self_branding == 1 ? __('main.yess') : __('main.noo') }}</td>
                                                <td>{{ $row->analytics == 1 ? __('main.yess') : __('main.noo') }}</td>
                                                <td>
                                                    @if ($row->status == 1)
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
                                                            <a href="{{ route('admin.plan.edit', $row->id) }}"
                                                                class="dropdown-item">{{ __('main.edit') }}</a>
                                                            <a href="#" id="deleteData"
                                                                class="dropdown-item">{{ __('main.delete') }}</a>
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
