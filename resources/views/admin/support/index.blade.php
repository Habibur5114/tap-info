@extends('admin.layouts.master')
@section('support', 'active')

@section('title') {{ $title ?? '' }} @endsection
@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="">
                                        <h4 class="card-title">{{ $title ?? __('main.support') }}</h4>
                                    </div>
                                    <div class="">

                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th>
                                                {{ __('main.ticket_no') }}</th>
                                            <th>{{ __('main.customer_name') }}</th>
                                            <th>{{ __('main.subject') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.priority') }}</th>
                                            <th>{{ __('main.date') }}</th>
                                            <th>{{ __('main.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($supports as $key => $row)
                                            <tr class="position-relative overflow-hidden">
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $row->ticket_number ?? null }}</td>
                                                <td>{{ $row->user->name . ' ' . $row->user->last_name ?? null }}</td>
                                                <td>{{ $row->subject ?? null }}</td>
                                                <td>
                                                    @if ($row->status == '0')
                                                        <span class="text-primary">{{ __('main.pending') }}</span>
                                                    @elseif ($row->status == '1')
                                                        <span class="text-warning">{{ __('main.open') }}</span>
                                                    @elseif ($row->status == '2')
                                                        <span class="text-danger">{{ __('main.reject') }}</span>
                                                    @elseif ($row->status == '3')
                                                        <span class="text-dark">{{ __('main.close') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($row->priority == 'Low')
                                                        <span class="text-primary">{{ $row->priority }}</span>
                                                    @elseif ($row->priority == 'Medium')
                                                        <span class="text-warning">{{ $row->priority }}</span>
                                                    @elseif ($row->priority == 'High')
                                                        <span class="text-danger">{{ $row->priority }}</span>
                                                    @endif
                                                </td>

                                                <td><span>{{ date('M d, Y', strtotime($row->date)) }}</span></td>
                                                <td>
                                                    <div class="dropdown pl-2">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            @if (Auth::user()->can('admin.support.view'))
                                                                <a href="{{ route('admin.support.view', $row->id) }}"
                                                                    class="dropdown-item">
                                                                    <i class="fa-solid fa-eye"></i> {{ __('main.view') }}
                                                                </a>
                                                            @endif
                                                            @if (Auth::user()->can('admin.support.delete'))
                                                                <a href="{{ route('admin.support.delete', $row->id) }}"
                                                                    id="deleteData" class="dropdown-item">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                    {{ __('main.delete') }}
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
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
