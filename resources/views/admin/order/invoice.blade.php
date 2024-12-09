@extends('admin.layouts.master')
@section('orders', 'active')

@section('title') {{ $title . $orders->order_number ?? '' }} @endsection
@section('content')
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
    <style>
        body {
            margin-top: 20px;
            color: #484b51;
        }

        .text-secondary-d1 {
            color: #728299 !important;
        }

        .page-header {
            margin: 0 0 1rem;
            padding-bottom: 1rem;
            padding-top: .5rem;
            border-bottom: 1px dotted #e2e2e2;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            padding: 0;
            margin: 0;
            font-size: 1.75rem;
            font-weight: 300;
        }

        .brc-default-l1 {
            border-color: #dce9f0 !important;
        }

        hr {
            margin-top: 1rem;
            margin-bottom: 1rem;
            border: 0;
            border-top: 1px solid rgba(0, 0, 0, .1);
        }

        .text-grey-m2 {
            color: #888a8d !important;
        }

        .text-success-m2 {
            color: #86bd68 !important;
        }

        .font-bolder,
        .text-600 {
            font-weight: 600 !important;
        }

        .text-110 {
            font-size: 110% !important;
        }

        .text-blue {
            color: #478fcc !important;
        }

        .pb-25,
        .py-25 {
            padding-bottom: .75rem !important;
        }

        .pt-25,
        .py-25 {
            padding-top: .75rem !important;
        }

        .bgc-default-tp1 {
            background-color: rgba(121, 169, 197, .92) !important;
        }

        .bgc-default-l4,
        .bgc-h-default-l4:hover {
            background-color: #f3f8fa !important;
        }

        .page-header .page-tools {
            align-self: flex-end;
        }

        .btn-light {
            color: #757984;
            background-color: #f5f6f9;
            border-color: #dddfe4;
        }

        .w-2 {
            width: 1rem;
        }

        .text-120 {
            font-size: 120% !important;
        }

        .text-primary-m1 {
            color: #4087d4 !important;
        }

        .text-danger-m1 {
            color: #dd4949 !important;
        }

        .text-blue-m2 {
            color: #68a3d5 !important;
        }

        .text-150 {
            font-size: 150% !important;
        }

        .text-60 {
            font-size: 60% !important;
        }

        .text-grey-m1 {
            color: #7b7d81 !important;
        }

        .align-bottom {
            vertical-align: bottom !important;
        }

        .invoice-details table {
            width: 100%;
            border-collapse: collapse;
        }

        .invoice-details th,
        .invoice-details td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .invoice-details th {
            background-color: #f5f6f9;
            color: #333;
        }

        .invoice-details td img {
            width: 100px;
            height: auto;
        }

        .invoice-summary {
            margin-top: 20px;
        }

        .invoice-summary .row {
            margin-bottom: 10px;
        }

        .invoice-summary .text-right {
            text-align: right;
        }

        .invoice-summary .total-amount {
            font-size: 1.5rem;
            color: #28a745;
        }

        .btn-print,
        .btn-export {
            margin-right: 10px;
        }

        @media print {
            .btn-print {
                display: none;
            }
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
                            <div class="card-body  p-0">

                                <div class="page-content container">
                                    <div class="page-header text-blue-d2">
                                        <h1 class="page-title text-secondary-d1">
                                            Invoice
                                            <small class="page-info">
                                                <i class="fa fa-angle-double-right text-80"></i>
                                                Order No: {{ $orders->order_number }}
                                            </small>
                                        </h1>

                                        <div class="page-tools">
                                            <div class="action-buttons">
                                                <a class="btn bg-white btn-light mx-1px text-95 btn-print" href="#"
                                                    data-title="Print" onclick="window.print()">
                                                    <i class="mr-1 fa fa-print text-primary-m1 text-120 w-2"></i>
                                                    Print
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="container px-0">
                                        <div class="row mt-4">
                                            <div class="col-12 col-lg-12">
                                                <div class="row">
                                                    <div class="col-12 text-center">
                                                        <img src="{{ asset($setting->site_logo) }}" width="150px"
                                                            alt=""><br>
                                                        <h5 class="mt-2">{{ $site_name }}</h5>
                                                        <h6>{{ $address }}</h6>
                                                        <h6>Emai:{{ $email }}</h6>
                                                        <h6>Phone:{{ $phone }}</h6>
                                                    </div>
                                                </div>

                                                <hr class="row brc-default-l1 mx-n1 mb-4" />

                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div>
                                                            <span class="text-sm text-grey-m2 align-middle">To:</span>
                                                            <span
                                                                class="text-600 text-110 text-blue align-middle">{{ $orders->shipping_fname }}
                                                                {{ $orders->shipping_lname }}</span>
                                                        </div>
                                                        <div class="text-grey-m2">
                                                            <div class="my-1">{{ $orders->shipping_address }}</div>
                                                            <div class="my-1">{{ $orders->shipping_city }},
                                                                {{ $orders->shipping_country }}</div>
                                                            <div class="my-1"><i
                                                                    class="fa fa-phone fa-flip-horizontal text-secondary"></i>
                                                                <b
                                                                    class="text-600">{{ $orders->shipping_phone }}</b>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 text-right">
                                                        <div class="text-grey-m2">
                                                            <div class="mt-1 mb-2 text-secondary-m1 text-600 text-125">
                                                                Invoice</div>
                                                            <div class="my-2"><i
                                                                    class="fa fa-circle text-blue-m2 text-xs mr-1"></i><span
                                                                    class="text-600 text-90">Order
                                                                    No::</span>{{ $orders->order_number }}</div>
                                                            <div class="my-2"><i
                                                                    class="fa fa-circle text-blue-m2 text-xs mr-1"></i><span
                                                                    class="text-600 text-90">Order
                                                                    Date:</span>{{ date('M d, Y', strtotime($orders->order_date)) }}
                                                            </div>
                                                            <div class="my-2"><i
                                                                    class="fa fa-circle text-blue-m2 text-xs mr-1"></i><span
                                                                    class="text-600 text-90">Payment Status:</span>
                                                                @if ($orders->payment_status == 0)
                                                                    <b class="text-danger">Due</b>
                                                                @else
                                                                    <b class="text-success">Paid</b>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="invoice-details table-responsive mt-4">
                                                    <table class="table-invoice table">
                                                        <thead>
                                                            <tr>
                                                                <th>{{ __('sl') }}</th>
                                                                <th>{{ __('main.product') }}</th>
                                                                <th>{{ __('main.color_code') }}</th>
                                                                <th>{{ __('main.qty') }}</th>
                                                                <th>{{ __('main.unit_price') }}</th>
                                                                <th>{{ __('main.amount') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse ($orders->orderDetails as $key=>$item)
                                                                <tr>

                                                                    <td>{{ $key + 1 }}</td>
                                                                    <td>{{ $item->product_name ?? 'N/A' }}</td>
                                                                    <td>{{ $item->color->color_code ?? 'N/A' }}</td>
                                                                    <td>{{ $item->quantity }}</td>
                                                                    <td>{{ getCurrencySymbol() }}
                                                                        {{ number_format($item->line_price, 2) }}</td>
                                                                    <td>{{ getCurrencySymbol() }}
                                                                        {{ number_format($item->total_price, 2) }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="6" class="text-center">No items found
                                                                    </td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="row justify-content-between mt-2">
                                                    <div class="mt-3">
                                                        <p>{{ __('main.currency') }}: {{ getCurrencySymbol() }}</p>
                                                        <p>{{ __('main.payment_method') }}:
                                                            {{ $orders->payment_method == 'cod' ? 'Cash on Delivery' : ucfirst($orders->payment_method) }}
                                                        </p>
                                                        {{-- <p>{{ __('main.payment_status') }}: {!! $orders->payment_status == '1'
                                                            ? '<span class="text-success">' . __('main.paid') . '</span>'
                                                            : '<span class="text-danger">' . __('main.due') . '</span>' !!}</p> --}}
                                                    </div>
                                                    <div class="">
                                                        <table class="table table-borderless"
                                                            style="width: auto; margin-left: auto;">
                                                            <tr>
                                                                <td><b>Total:</b></td>
                                                                <td>{{ getCurrencySymbol() }}
                                                                    {{ number_format($orders->total_price, 2) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>{{ __('main.vat') }}:</td>
                                                                <td>{{ getCurrencySymbol() }}
                                                                    {{ number_format($orders->vat, 2) }}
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

                                                {{-- <div class="invoice-summary">
                                                    <div class="row">
                                                        <div class="col-sm-6 text-left">
                                                            <span class="text-secondary-d1">Thank you for your business</span>
                                                        </div>
                                                        <div class="col-sm-6 text-right">
                                                            <div class="row">
                                                                <div class="col-7">Subtotal:</div>
                                                                <div class="col-5">{{ getCurrencySymbol() }}
                                                                    {{ number_format($orders->subtotal, 2) }}</div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-7">Tax (10%):</div>
                                                                <div class="col-5">{{ getCurrencySymbol() }}
                                                                    {{ number_format($orders->tax, 2) }}</div>
                                                            </div>
                                                            <div class="row font-weight-bold">
                                                                <div class="col-7">Total Amount:</div>
                                                                <div class="col-5 total-amount">{{ getCurrencySymbol() }}
                                                                    {{ number_format($orders->total, 2) }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> --}}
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
    </div>

@endsection
