@extends('user.layouts.app')
{{-- @section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection --}}
@section('title')
    {{ $row->transaction_number ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('transactions', 'active')
@push('style')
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

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #ddd !important;
        }


        @media print {
            .btn-print {
                display: none;
            }
        }
    </style>
    {{-- <style>
        .row {
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            margin-right: 15px;
            margin-left: 15px;
        }

        .col-sm-6 {
            -ms-flex: 0 0 50%;
            flex: 0 0 50%;
            max-width: 50%;
            display: inline-block;
            /* margin-left: 10px;
                margin-right: 10px; */
        }

        .text-sm-right {
            text-align: right !important;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #212529;
        }

        .table-transparent {
            background-color: transparent;
        }

        .table-responsive {
            /* display: block; */
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #dee2e6;
        }

        .table td,
        .table th {
            padding: .75rem;
            vertical-align: top;
            /* border-top: 1px solid #dee2e6; */
        }

        .text-center {
            text-align: center !important;
        }

        .text-end {
            text-align: right !important;
        }

        .text-secondary {
            color: #6c757d !important;
        }

        .text-uppercase {
            text-transform: uppercase !important;
        }

        .font-weight-bold {
            font-weight: bold !important;
        }

        .strong {
            font-weight: 700 !important;
        }

        .mt-5 {
            margin-top: 3rem !important;
        }
    </style> --}}
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.subscription') }}</li>
@endsection


@section('content')
    <!-- ======================= Setting start  ============================ -->
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-xl-3">
                    @include('user.setting_sidebar')
                </div>
                <div class="col-xl-9">
                    <div class="card card-lg" id="printableArea">
                        <div class="card-header">
                            <div class="d-flex align-content-center justify-content-between">
                                <h3 class="btn-print">{{ __('main.invoice') }}</h3>
                                {{-- <a href="{{ route('user.transaction.invoice.download', $row->id) }}"
                                    class="btn btn-outline-primary">{{ __('main.download') }}</a> --}}
                                <a class="btn bg-white btn-light mx-1px text-95 btn-print" href="#" data-title="Print"
                                    onclick="printDiv('printableArea')">
                                    <i class="mr-1 fa fa-print text-primary-m1 text-120 w-2"></i>
                                    Print
                                </a>
                            </div>
                        </div>
                        <div class="card-body">

                            <div class="row">
                                <div class="col-sm-6">
                                    <div>
                                        <img src="{{ asset($setting->site_logo) }}" width="150px" alt="">
                                    </div>
                                    <div class="text-grey-m2">
                                        <div class="my-1">{{ $setting->address }}</div>
                                        <div class="my-1"><b>Email:</b> {{ $setting->email }}</div>
                                        <div class="my-1"><i
                                                class="fa fa-phone fa-flip-horizontal text-secondary"></i> <b
                                                class="text-600"> {{ $setting->phone_no }}</b></div>
                                    </div>
                                </div>

                                <div class="col-sm-6 text-right">
                                    <div class="text-grey-m2 ">
                                        <div class="mt-1 mb-2 text-secondary-m1 text-600 text-125">Invoice
                                            #{{ $row->transaction_number }}</div>
                                        <div>
                                            <span
                                                class="text-600 text-110 text-blue align-middle">{{ $row->user?->name }}
                                                {{ $row->user?->last_name }}</span>
                                        </div>
                                        <div class="text-grey-m2">
                                            <div class="my-1">{{ $row->user?->address }}</div>
                                            <div class="my-1">{{ $row->user?->phone }}</div>
                                        </div>
                                        <div class="">
                                            {{ date('M d, Y', strtotime($row->pay_date)) }}
                                        </div>
                                        <div class="">
                                            Payment Method: {{ Str::ucfirst($row->payment_method) }}
                                        </div>
                                        <div class="">Payment Status:
                                            @if ($row->status == 0)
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
                                            <th class="text-center" style="width: 1%">{{ __('main.plan_name') }}</th>
                                            <th class="text-center" style="width: 1%">{{ __('main.plan_validity') }}</th>
                                            <th class="text-center" style="width: 1%">{{ __('main.card_limit') }}</th>
                                            <th class="text-center" style="width: 1%">{{ __('main.digital_wallet') }}</th>
                                            <th class="text-center" style="width: 1%">{{ __('main.self_branding') }}</th>
                                            <th class="text-center" style="width: 1%">{{ __('main.analytics') }}</th>
                                            <th class="text-end" style="width: 1%">{{ __('main.price') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">
                                                {{ $row->plan->name }}
                                            </td>
                                            <td class="text-center">
                                                {{ $row->plan->day }}
                                            </td>
                                            <td>{{ $row->plan->no_of_vcards }}</td>
                                            <td>{{ $row->plan->digital_wallet == 1 ? __('main.yes') : __('main.no') }}</td>
                                            <td>{{ $row->plan->self_branding == 1 ? __('main.yes') : __('main.no') }}</td>
                                            <td>{{ $row->plan->analytics == 1 ? __('main.yes') : __('main.no') }}</td>
                                            <td class="text-end">{{ getCurrencySymbol() }}{{ $row->amount }}</td>
                                        </tr>

                                        <tr>
                                            <td colspan="6" class="font-weight-bold text-uppercase text-end">
                                                {{ __('main.total_amount') }}</td>
                                            <td class="font-weight-bold text-end">
                                                {{ getCurrencySymbol() }}{{ $row->amount }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <p class="text-secondary text-center mt-5">{{ $setting->invoice_footer_text }}</p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ======================= Setting end  ============================ -->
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
