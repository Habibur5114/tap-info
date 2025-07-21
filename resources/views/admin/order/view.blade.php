@extends('admin.layouts.master')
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

        .back-button-wrapper {
            margin-bottom: 10px;
            /* Adjust spacing below if needed */
            position: relative;
            top: -10px;
            /* Adjust this value to move the button upward */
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

                                <div class="invoice-wrapper rounded-0">
                                    <!-- Invoice Header -->
                                    <div class="invoice-header">
                                        <div>
                                            <h4>{{ __('main.order_details') }}</h4>
                                            <h6 class="text-muted mt-3">Invoice
                                                #{{ $orders->order_number }}</h6>
                                            <p class="text-muted">Date: {{ date('M d, Y', strtotime($orders->created_at)) }}
                                            </p>
                                            <p class="text-muted">Status: @if ($orders->status == '0')
                                                    <span class="text-danger">{{ __('main.pending') }}</span>
                                                @elseif ($orders->status == '5')
                                                    <span class="text-warning">{{ __('main.confirmed') }}</span>
                                                @elseif ($orders->status == '10')
                                                    <span class="text-info">{{ __('main.shipped') }}</span>
                                                @elseif ($orders->status == '20')
                                                    <span class="text-purple">{{ __('main.delivered') }}</span>
                                                @elseif ($orders->status == '30')
                                                    <span class="text-success">{{ __('main.completed') }}</span>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="text-grey-m2">
                                            <div class="back-button-wrapper col-10">
                                                <a href="{{ route('admin.product-order.index') }}"
                                                    class="btn border d-flex align-items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-chevron-left">
                                                        <path d="m15 18-6-6 6-6" />
                                                    </svg>
                                                    <span>{{ __('main.back') }}</span>
                                                </a>
                                            </div>
                                            <div>
                                                <span
                                                    class="text-600 text-110 text-blue align-middle">{{ $orders->shipping_fname }}
                                                    {{ $orders->shipping_lname }}</span>
                                            </div>
                                            <div class="text-grey-m2">
                                                <div class="my-1">{{ $orders->shipping_address }}</div>
                                                <div class="my-1">{{ $orders->shipping_phone }}</div>
                                            </div>
                                            {{-- <div class=""><span
                                                    class="text-600 text-90">Status:</span>
                                                @if ($orders->payment_status == 0)
                                                    <b class="text-danger">DUE</b>
                                                @else
                                                    <b class="text-success">PAID</b>
                                                @endif
                                            </div> --}}
                                        </div>
                                    </div>

                                    <!-- Invoice Details -->
                                    <div class="invoice-details table-responsive">
                                        <table class="table-invoice">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('main.image') }}</th>
                                                    <th>{{ __('main.product') }}</th>
                                                    <th>{{ __('main.color') }}</th>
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
                                                <tr class="p-1">
                                                    <td class="p-1"><b>Total:</b></td>
                                                    <td class="p-1">{{ getCurrencySymbol() }}
                                                        {{ number_format($orders->total_price, 2) }}</td>
                                                </tr>
                                                <tr class="p-1">
                                                    <td class="p-1">{{ __('main.vat') }}:</td>
                                                    <td class="p-1">{{ getCurrencySymbol() }}
                                                        {{ number_format($orders->vat, 2) }}
                                                    </td>
                                                </tr>
                                                <tr class="p-1">
                                                    <td class="p-1">{{ __('main.payment_fee') }}:</td>
                                                    <td class="p-1">{{ getCurrencySymbol() }}
                                                        {{ number_format($orders->payment_fee, 2) }}</td>
                                                </tr>
                                                <tr class="p-1">
                                                    <td class="p-1">{{ __('main.shipping_cost') }}:</td>
                                                    <td class="p-1">{{ getCurrencySymbol() }}
                                                        {{ number_format($shipping_fee, 2) }}
                                                    </td>
                                                </tr>
                                                <tr class="p-1">
                                                    <td class="p-1 pt-3"><b>{{ __('main.grand_total') }}:</b></td>
                                                    <td class="p-1 pt-3"><b>{{ getCurrencySymbol() }}
                                                            {{ number_format($orders->grand_total, 2) }}</b></td>
                                                </tr>
                                            </table>
                                        </div>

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
