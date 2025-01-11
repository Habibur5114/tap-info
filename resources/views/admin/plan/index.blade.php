@extends('admin.layouts.master')
@section('plan', 'active')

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
                                        <h4 class="card-title">{{ $title ?? __('main.plan') }}</h4>
                                    </div>
                                    <div class="">
                                        @if (Auth::user()->can('admin.plan.create'))
                                            <a href="{{ route('admin.plan.create') }}"
                                                class="btn btn-sm btn-primary">{{ __('main.add_new') }}</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th>{{ __('main.plan_name') }}</th>
                                            <th>{{ __('main.price') }}</th>
                                            <th>{{ __('main.no_of_vcards') }}</th>
                                            <th>{{ __('main.package_limitations') }}</th>
                                            <th>{{ __('main.digital_wallet') }}</th>
                                            <th>{{ __('main.self_branding') }}</th>
                                            <th>{{ __('main.analytics') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th>{{ __('main.name') }}</th>
                                            <th>{{ __('main.price') }}</th>
                                            <th>{{ __('main.no_of_vcards') }}</th>
                                            <th>{{ __('main.package_limitations') }}</th>
                                            <th>{{ __('main.digital_wallet') }}</th>
                                            <th>{{ __('main.self_branding') }}</th>
                                            <th>{{ __('main.analytics') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.actions') }}</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        @foreach ($plan as $key => $row)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    {{ $row->name }}
                                                    ({{ $row->frequency == 1 ? 'Monthly' : 'Yearly' }})
                                                </td>
                                                <td><span class="pl-2">{{getCurrencySymbol()}} {{ $row->currency }}{{ number_format($row->price, 2) }}</span></td>
                                                <td><span class="pl-2">{{ $row->no_of_vcards }}</span></td>
                                                <td><span class="pl-2">{{ $row->day }} {{ __('main.days') }}</span></td>
                                                <td><span class="pl-2">{{ $row->digital_wallet == 1 ? __('main.yes') : __('main.no') }}</span></td>
                                                <td><span class="pl-2">{{ $row->self_branding == 1 ? __('main.yes') : __('main.no') }}</span></td>
                                                <td><span class="pl-2">{{ $row->analytics == 1 ? __('main.yes') : __('main.no') }}</span></td>
                                                <td>
                                                    @if ($row->status == 1)
                                                        <span class="text-success pl-2">{{ __('main.active') }}</span>
                                                    @else
                                                        <span class="text-danger pl-2">{{ __('main.deactive') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown pl-2">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            @if (Auth::user()->can('admin.plan.view'))
                                                                <a href="{{ route('admin.plan.view', $row->id) }}"
                                                                    class="dropdown-item">
                                                                    <i class="fa-solid fa-eye"></i> {{__('main.view')}}
                                                                </a>
                                                            @endif
                                                            @if (Auth::user()->can('admin.plan.edit'))
                                                                <a href="{{ route('admin.plan.edit', $row->id) }}"
                                                                    class="dropdown-item">
                                                                    <i class="fa-regular fa-pen-to-square"></i> {{ __('main.edit') }}
                                                                </a>
                                                            @endif
                                                            @if (Auth::user()->can('admin.plan.delete'))
                                                                <a href="{{ route('admin.plan.delete', $row->id) }}"
                                                                    id="deleteData"
                                                                    class="dropdown-item">
                                                                    <i class="fa-solid fa-trash-can"></i> {{__('main.delete')}}
                                                                </a>
                                                            @endif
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
