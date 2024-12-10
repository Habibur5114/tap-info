@extends('admin.layouts.master')
@section('orders', 'active')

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
                                        <h4 class="card-title">{{ $title }}</h4>
                                    </div>
                                    <div class="">

                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive p-0">

                                <table id="dataTables" class="table table-hover jsgrid-table text-center">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th style="width:15%;">{{ __('main.order_no') }}</th>
                                            <th style="width:15%;">{{ __('main.customer_name') }}</th>
                                            <th style="width:15%;">{{ __('main.customer_email') }}</th>
                                            <th style="width:8%;">{{ __('main.qty') }}</th>
                                            {{-- <th style="width:10%;">{{ __('main.discount') }}</th> --}}
                                            <th style="width:10%;">{{ __('main.total_price') }}</th>
                                            <th style="width:10%;">{{ __('main.payment_method') }}</th>
                                            <th style="width:10%;">{{ __('main.status') }}</th>
                                            <th style="width:10%;">{{ __('main.payment_status') }}</th>
                                            <th style="width:20%;">{{ __('main.order_time') }}</th>
                                            <th style="width:8%;">{{ __('main.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orders as $key => $row)
                                            <tr class="position-relative overflow-hidden">

                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $row->order_number ?? null }}</td>
                                                <td>{{ $row->user->name ?? null }} {{ $row->user->last_name ?? null }}
                                                </td>
                                                <td>{{ $row->user->email ?? null }}</td>
                                                <td>{{ $row->quantity ?? null }}</td>
                                                {{-- <td>{{ getCurrencySymbol() }}
                                                    {{ number_format($row->discount ?? null, 2) }}</td> --}}
                                                <td>{{ getCurrencySymbol() }}
                                                    {{ number_format($row->grand_total ?? null, 2) }}</td>

                                                <td>{{ $row->payment_method == 'cod' ? 'Cash on Delivery' : ucfirst($row->payment_method) }}
                                                </td>
                                                <td>
                                                    @if ($row->status == '0')
                                                        <span class="text-danger">{{ __('main.pending') }}</span>
                                                    @elseif ($row->status == '5')
                                                        <span class="text-primary">{{ __('main.confirmed') }}</span>
                                                    @elseif ($row->status == '10')
                                                        <span class="text-info">{{ __('main.shipped') }}</span>
                                                    @elseif ($row->status == '20')
                                                        <span class="text-success">{{ __('main.delivered') }}</span>
                                                    @elseif ($row->status == '30')
                                                        <span class="text-success">{{ __('main.completed') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {!! $row->payment_status == '1'
                                                        ? '<span class="text-success">' . __('main.paid') . '</span>'
                                                        : '<span class="text-danger">' . __('main.due') . '</span>' !!}

                                                </td>
                                                <td><span>{{ date('M d, Y', strtotime($row->order_date)) }}</span></td>

                                                <td class="">
                                                    <div class="dropdown">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a href="{{ route('admin.product-order.view', $row->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-solid fa-eye"></i>
                                                                {{ __('main.view_details') }}
                                                            </a>
                                                            <a href="{{ route('admin.order.invoice', $row->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-regular fa-file-lines px-1"></i>
                                                                {{ __('main.invoice') }}
                                                            </a>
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
