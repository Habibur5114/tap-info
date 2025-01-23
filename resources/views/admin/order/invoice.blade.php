@extends('admin.layouts.master')
@section('orders', 'active')

@section('title') {{ $title . $orders->order_number ?? '' }} @endsection
@section('content')
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
    <style>
        .body {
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
    <div class="content-wrapper body" id="printableArea">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header btn-print">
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
                                            {{-- Invoice
                                            <small class="page-info">
                                                <i class="fa fa-angle-double-right text-80"></i>
                                                Order No: {{ $orders->order_number }}
                                            </small> --}}
                                        </h1>

                                        <div class="page-tools">
                                            <div class="action-buttons">
                                                <a class="btn bg-white btn-light mx-1px text-95 btn-print"
                                                    href="{{ route('admin.product-order.index') }}" data-title="Back">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-chevron-left">
                                                        <path d="m15 18-6-6 6-6" />
                                                    </svg>
                                                    <span>{{ __('main.back') }}</span>
                                                </a>
                                                <a class="btn bg-white btn-light mx-1px text-95 btn-print" href="#"
                                                    data-title="Print" onclick="window.print()">
                                                    <i class="mr-1 fa fa-print text-primary-m1 text-120 w-2"></i>
                                                    {{ __('main.print') }}
                                                </a>
                                                {{-- <a class="btn bg-white btn-light mx-1px text-95 btn-print" href="#"
                                                    data-title="Print" onclick="printDiv('printableArea')">
                                                    <i class="mr-1 fa fa-print text-primary-m1 text-120 w-2"></i>
                                                    Print
                                                </a> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="container px-0">
                                        <div class="row mt-4">
                                            <div class="col-12 col-lg-12">
                                                <div class="row">

                                                </div>

                                                {{-- <hr class="row brc-default-l1 mx-n1 mb-4" /> --}}

                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div>
                                                            <img src="{{ asset($setting->site_logo) }}" width="150px"
                                                                alt="">
                                                        </div>
                                                        <div class="text-grey-m2">
                                                            <div class="my-1">{{ $address }}</div>
                                                            <div class="my-1"><b>Email:</b> {{ $email }}</div>
                                                            <div class="my-1"><i
                                                                    class="fa fa-phone fa-flip-horizontal text-secondary"></i>
                                                                <b
                                                                    class="text-600"> {{ $phone }}</b>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 text-right">
                                                        <div class="text-grey-m2 ">
                                                            <div class="mt-1 mb-2 text-secondary-m1 text-600 text-125">
                                                                Invoice
                                                                #{{ $orders->order_number }}</div>
                                                            <div>
                                                                <span
                                                                    class="text-600 text-110 text-blue align-middle">{{ $orders->shipping_fname }}
                                                                    {{ $orders->shipping_lname }}</span>
                                                            </div>
                                                            <div class="text-grey-m2">
                                                                <div class="my-1">{{ $orders->shipping_address }}</div>
                                                                <div class="my-1">{{ $orders->shipping_phone }}</div>
                                                            </div>
                                                            <div class="">
                                                                {{ date('M d, Y', strtotime($orders->order_date)) }}
                                                            </div>
                                                            <div class=""><span
                                                                    class="text-600 text-90">Payment Status:</span>
                                                                @if ($orders->payment_status == 0)
                                                                    <b class="text-danger">DUE</b>
                                                                @else
                                                                    <b class="text-success">PAID</b>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="invoice-details table-responsive mt-4">
                                                    <table class="table-invoice table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Product</th>
                                                                <th>Color</th>
                                                                <th>Qty</th>
                                                                <th>Unit Price</th>
                                                                <th>Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse ($orders->orderDetails as $key=>$item)
                                                                <tr>

                                                                    <td>{{ $item->product_name ?? 'N/A' }}</td>
                                                                    <td>{{ $item->color->name ?? 'N/A' }}</td>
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
                                                <div class="row justify-content-between">
                                                    <div class="mt-3">
                                                        <p>Currency: {{ getCurrencySymbol() }}</p>
                                                        <p>Payment Method:
                                                            {{ $orders->payment_method == 'cod' ? 'Cash on Delivery' : ucfirst($orders->payment_method) }}
                                                        </p>
                                                    </div>
                                                    <div class="">
                                                        <table class="table table-borderless"
                                                            style="width: auto; margin-left: auto;">
                                                            <tr class="p-1">
                                                                <td class="p-1"><b>Total:</b></td>
                                                                <td class="p-1">{{ getCurrencySymbol() }}
                                                                    {{ number_format($orders->total_price, 2) }}</td>
                                                            </tr>
                                                            <tr class="p-1">
                                                                <td class="p-1">VAT:</td>
                                                                <td class="p-1">{{ getCurrencySymbol() }}
                                                                    {{ number_format($orders->vat, 2) }}
                                                                </td>
                                                            </tr>
                                                            <tr class="p-1">
                                                                <td class="p-1">Payment Fee:</td>
                                                                <td class="p-1">{{ getCurrencySymbol() }}
                                                                    {{ number_format($orders->payment_fee, 2) }}</td>
                                                            </tr>
                                                            <tr class="p-1">
                                                                <td class="p-1">Shipping Cost:</td>
                                                                <td class="p-1">{{ getCurrencySymbol() }}
                                                                    {{ number_format($shipping_fee, 2) }}
                                                                </td>
                                                            </tr>
                                                            <tr class="p-1">
                                                                <td class="p-1 pt-3"><b>Grand Total:</b></td>
                                                                <td class="p-1 pt-3"><b>{{ getCurrencySymbol() }}
                                                                        {{ number_format($orders->grand_total, 2) }}</b>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>

                                                </div>
                                                <p class="text-secondary text-center mt-5">{{ @$invoice_footer_text }}</p>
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
@push('script')
    <script>
        function printDiv(divId) {
            var printContents = document.getElementById(divId).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }
    </script>
@endpush
