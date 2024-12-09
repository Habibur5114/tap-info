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
                                {{-- <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>{{ __('main.name') }}</th>
                                            <th>{{ __('main.category_name') }}</th>
                                            <th>{{ __('main.code') }}</th>
                                            <th>{{ __('main.price') }}</th>
                                            <th>{{ __('main.order_number') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $key => $row)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    {{ $row->name }}
                                                </td>
                                                <td>{{ $row->category->name }}</td>
                                                <td>{{ $row->code }}</td>
                                                <td>${{ number_format($row->price, 2) }}</td>
                                                <td>{{ $row->order_id }}</td>
                                                <td>
                                                    @if ($row->status == 1)
                                                        <span class="text-success">{{ __('main.published') }}</span>
                                                    @else
                                                        <span class="text-danger">{{ __('main.unpublished') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a href="{{ route('admin.product-variant.index', $row->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                                {{ __('main.product_variant') }}
                                                            </a>
                                                            @if (Auth::user()->can('admin.product.edit'))
                                                                <a href="{{ route('admin.product.edit', $row->id) }}"
                                                                    class="dropdown-item">
                                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                                    {{ __('main.edit') }}
                                                                </a>
                                                            @endif
                                                            @if (Auth::user()->can('admin.product.delete'))
                                                                <a href="{{ route('admin.product.delete', $row->id) }}"
                                                                    id="deleteData" class="dropdown-item">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                    {{ __('main.delete') }}
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table> --}}

                                <table id="dataTables" class="table table-bordered border-0">
                                    <thead>
                                        <tr>
                                            {{-- <th>SN</th> --}}
                                            <th style="width:15%;">{{ __('main.order_number') }}</th>
                                            <th style="width:15%;">{{ __('main.customer_name') }}</th>
                                            <th style="width:15%;">{{ __('main.customer_email') }}</th>
                                            <th style="width:8%;">{{ __('main.qty') }}</th>
                                            <th style="width:10%;">{{ __('main.total_price') }}</th>
                                            <th style="width:10%;">{{ __('main.payment_status') }}</th>
                                            <th style="width:20%;">{{ __('main.order_time') }}</th>
                                            <th style="width:8%;">{{ __('main.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orders as $key => $row)
                                            <tr class="position-relative overflow-hidden">

                                                <td>{{ $row->order_number ?? null }}</td>
                                                <td>{{ $row->user->name ?? null }} {{ $row->user->last_name ?? null }}
                                                </td>
                                                <td>{{ $row->user->email ?? null }}</td>
                                                <td>{{ $row->quantity ?? null }}</td>
                                                <td>{{ $row->grand_total ?? null }}</td>

                                                <td>
                                                    <span
                                                        class="badge badge-{{ $row->payment_status == '1' ? 'success' : 'danger' }}">
                                                        {{ $row->payment_status == '1' ? __('main.paid') : __('main.due') }}
                                                    </span>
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
