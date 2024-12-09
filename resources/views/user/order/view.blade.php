@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection

@section('orders', 'active')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('assets/css/dropify.min.css') }}">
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
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.orders') }}</li>
@endsection

@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-12">
                    <div class="invoice-wrapper">
                        <!-- Invoice Header -->
                        <div class="invoice-header">
                            <div>
                                <h4>{{ __('main.order_details') }}</h4>
                                <h6 class="text-muted mt-3">Order Number: {{ $orders->order_number }}</h6>
                                <p class="text-muted">Date: {{ date('M d, Y', strtotime($orders->created_at)) }}</p>
                            </div>
                            {{-- <div>
                                <p class="mb-0"><strong>Customer Name:</strong> {{ $orders->customer->name }}</p>
                                <p class="mb-0"><strong>Email:</strong> {{ $orders->customer->email }}</p>
                            </div> --}}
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
                                        <th>{{ __('main.amount') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($orders->orderDetails as $item)
                                        <tr>
                                            <td><img src="{{ asset($item->color->image) }}" class="img-thumbnail"
                                                    width="100px" alt="">
                                            </td>
                                            <td>{{ $item->product_name ?? 'N/A' }}</td>
                                            <td>{{ $item->color->color_code ?? 'N/A' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ getCurrencySymbol() }} {{ number_format($item->line_price, 2) }}</td>
                                            <td>{{ getCurrencySymbol() }} {{ number_format($item->total_price, 2) }}</td>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="row justify-content-between">
                            <div class="mt-3">
                                <p>{{ __('main.currency') }}: {{ getCurrencySymbol() }}</p>
                                <p>{{ __('main.payment_method') }}:
                                    {{ $orders->payment_method == 'cod' ? 'Cash on Delivery' : ucfirst($orders->payment_method) }}
                                </p>
                                <p>{{ __('main.payment_status') }}: {!! $orders->payment_status == '1'
                                    ? '<span class="text-success">' . __('main.paid') . '</span>'
                                    : '<span class="text-danger">' . __('main.due') . '</span>' !!}</p>
                            </div>
                            <div class="">
                                <table class="table table-borderless" style="width: auto; margin-left: auto;">
                                    <tr>
                                        <td><b>Total:</b></td>
                                        <td>{{ getCurrencySymbol() }}
                                            {{ number_format($orders->total_price, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('main.vat') }}:</td>
                                        <td>{{ getCurrencySymbol() }} {{ number_format($orders->vat, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('main.payment_fee') }}:</td>
                                        <td>{{ getCurrencySymbol() }}
                                            {{ number_format($orders->payment_fee, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('main.shipping_cost') }}:</td>
                                        <td>{{ getCurrencySymbol() }}
                                            {{ number_format($shipping_fee, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>{{ __('main.grand_total_price') }}:</b></td>
                                        <td><b>{{ getCurrencySymbol() }}
                                                {{ number_format($orders->grand_total, 2) }}</b>
                                        </td>
                                    </tr>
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
