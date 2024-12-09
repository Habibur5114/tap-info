@extends('admin.layouts.master')
@section('orders', 'menu-open')
@section('orders', 'active')

@section('title') {{ $title ?? '' }} @endsection
@section('content')
    <style>
        .invoice-wrapper {
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
            padding-bottom: 15px;
        }

        .invoice-header h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .invoice-details {
            margin-top: 20px;
        }

        .invoice-details p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }

        .table-invoice {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .table-invoice th,
        .table-invoice td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .table-invoice th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .table-invoice td {
            font-size: 14px;
            color: #555;
        }

        .invoice-total {
            text-align: right;
            margin-top: 20px;
            font-size: 16px;
            font-weight: 600;
        }

        .text-muted {
            color: #6c757d !important;
        }
    </style>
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

                                <div class="invoice-wrapper">
                                    <!-- Invoice Header -->
                                    <div class="invoice-header">
                                        <div>
                                            {{-- <h4>{{ __('main.order_details') }}</h4> --}}
                                            <h6 class="text-muted">Order Number: {{ $orders->order_number }}</h6>
                                            <p class="text-muted">Date: {{ date('M d, Y', strtotime($orders->created_at)) }}
                                            </p>
                                        </div>
                                        <div>
                                            <p class="mb-0"><strong>Customer Name:</strong> {{ $orders->user?->name }}
                                                {{ $orders->user->last_name ?? null }}

                                            </p>
                                            <p class="mb-0"><strong>Email:</strong> {{ $orders->user?->email }}</p>
                                        </div>
                                    </div>

                                    <!-- Invoice Details -->
                                    <div class="invoice-details">
                                        <table class="table-invoice">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('main.image') }}</th>
                                                    <th>{{ __('main.product') }}</th>
                                                    <th>{{ __('main.color_code') }}</th>
                                                    <th>{{ __('main.qty') }}</th>
                                                    <th>{{ __('main.unit_price') }}</th>
                                                    <th>{{ __('main.total_price') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($orders->orderDetails as $item)
                                                    <tr>
                                                        <td><img src="{{ asset($item->color->image) }}"
                                                                class="img-thumbnail" width="100px" alt="">
                                                        </td>
                                                        <td>{{ $item->product_name ?? 'N/A' }}</td>
                                                        <td>{{ $item->color->color_code ?? 'N/A' }}</td>
                                                        <td>{{ $item->quantity }}</td>
                                                        <td>{{ getCurrencySymbol() }}
                                                            {{ number_format($item->line_price, 2) }}</td>
                                                        <td>{{ getCurrencySymbol() }}
                                                            {{ number_format($item->total_price, 2) }}</td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Invoice Total -->
                                    <div class="invoice-total">
                                        {{ __('main.grand_total_price') }}: {{ getCurrencySymbol() }}
                                        {{ number_format($orders->grand_total, 2) }}
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
