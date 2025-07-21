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
                                                <td><a href="{{ route('admin.customer.view', ['id' => $row->user_id]) }}">{{ $row->user->name ?? null }}
                                                        {{ $row->user->last_name ?? null }}</a>
                                                </td>
                                                <td><a
                                                        href="mailto:{{ $row->user->email ?? null }}">{{ $row->user->email ?? null }}</a>
                                                </td>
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
                                                        <span class="text-warning">{{ __('main.confirmed') }}</span>
                                                    @elseif ($row->status == '10')
                                                        <span class="text-info">{{ __('main.shipped') }}</span>
                                                    @elseif ($row->status == '20')
                                                        <span class="text-purple">{{ __('main.delivered') }}</span>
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
                                                                <i class="fa-regular fa-file-lines pr-1"></i>
                                                                {{ __('main.invoice') }}
                                                            </a>
                                                            @if ($row->status != '20')
                                                                <button data-toggle="modal"
                                                                    data-target="#editModal-{{ $row->id }}"
                                                                    class="dropdown-item edit"
                                                                    data-id="{{ $row->id }}">
                                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                                    {{ __('main.change_status') }}
                                                                </button>
                                                            @endif

                                                        </div>
                                                    </div>

                                                </td>
                                            </tr>

                                            <!--Edit Modal -->
                                            <div class="modal fade" id="editModal-{{ $row->id }}" tabindex="-1"
                                                role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">
                                                                {{ __('main.update_order_status') }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <img src="{{ asset('assets/images/icons/close.svg') }}"
                                                                    alt="Close">
                                                            </button>
                                                        </div>
                                                        <form action="{{ route('admin.product-order.update', $row->id) }}"
                                                            method="post">
                                                            @csrf
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        @if ($row->payment_status == '0')
                                                                            <div class="form-group">
                                                                                <label for="status"
                                                                                    class="form-label">{{ __('main.payment_status') }}</label>

                                                                                <select name="payment_status"
                                                                                    class="form-control">
                                                                                    <option value="1"
                                                                                        {{ $row->payment_status == '1' ? 'selected' : '' }}>
                                                                                        {{ __('main.paid') }}</option>
                                                                                    <option value="0"
                                                                                        {{ $row->payment_status == '0' ? 'selected' : '' }}>
                                                                                        {{ __('main.due') }}</option>
                                                                                </select>

                                                                            </div>
                                                                        @endif

                                                                        <div class="form-group">
                                                                            <label for="status"
                                                                                class="form-label">{{ __('main.order_status') }}</label>
                                                                            <select name="status" class="form-control">
                                                                                <option value="5"
                                                                                    {{ $row->status == '5' ? 'selected' : '' }}>
                                                                                    {{ __('main.confirmed') }}</option>
                                                                                <option value="10"
                                                                                    {{ $row->status == '10' ? 'selected' : '' }}>
                                                                                    {{ __('main.shipped') }}</option>
                                                                                <option value="20"
                                                                                    {{ $row->status == '20' ? 'selected' : '' }}>
                                                                                    {{ __('main.delivered') }}</option>
                                                                                {{-- <option value="30"
                                                                                    {{ $row->status == '30' ? 'selected' : '' }}>
                                                                                    {{ __('main.completed') }}</option> --}}
                                                                            </select>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">{{ __('main.close') }}</button>
                                                                <button type="submit"
                                                                    class="btn btn-primary">{{ __('main.save') }}
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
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
@push('script')
@endpush
