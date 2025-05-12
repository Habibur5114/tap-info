@extends('admin.layouts.master')
@section('transaction', 'active')

@section('title') {{ $title ?? '' }} @endsection
@push('style')
    <style>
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
    </style>
@endpush
@php
    $localLanguage = Session::get('languageName');
@endphp
@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-content-center justify-content-between">
                                    <h3 class="">{{ __('main.invoice') }}</h3>
                                    <a href="{{ route('admin.transaction.invoice', $row->id) }}"
                                        class="btn btn-primary">{{ __('main.download') }}</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p class="h3">{{ $setting->site_name }}</p>
                                        <address>
                                            {{ $setting->address }} <br>
                                            {{ $setting->email }} <br>
                                            {{ $setting->phone_no }} <br>
                                            Invoice #{{ $row->transaction_number }}
                                        </address>
                                    </div>
                                    <div class="col-sm-6 text-sm-right" style="float: right">
                                        <p class="h3">{{ __('main.user_information') }}</p>
                                        <address>
                                            {{ $row->user->name ?? '' }} <br>
                                            {{ @$row->user->phone ? '+49' . $row->user->phone . '<br>' : '' }}
                                            {{ @$row->user->email }}
                                        </address>
                                        {{ __('main.purchase_date') }}: {{ $row->pay_date }} <br>
                                        {{ __('main.paid_by') }}: {{ Str::ucfirst($row->payment_method) }}
                                    </div>

                                </div>
                                <table class="table table-transparent table-responsive" style="margin-top: 50px;">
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
                                                {{ $row->plan?->name }}
                                            </td>
                                            <td class="text-center">
                                                {{ $row->plan?->day }}
                                            </td>
                                            <td>{{ $row->plan?->no_of_vcards }}</td>
                                            <td>{{ $row->plan?->digital_wallet == 1 ? __('main.yes') : __('main.no') }}
                                            </td>
                                            <td>{{ $row->plan?->self_branding == 1 ? __('main.yes') : __('main.no') }}</td>
                                            <td>{{ $row->plan?->analytics == 1 ? __('main.yes') : __('main.no') }}</td>
                                            <td class="text-end">{{ getCurrencySymbol() }}{{ $row->amount }}</td>
                                        </tr>

                                        <tr>
                                            <td colspan="6" class="font-weight-bold text-uppercase text-end">
                                                {{ __('main.total_amount') }}</td>
                                            <td class="font-weight-bold text-end">
                                                {{ getCurrencySymbol() }}{{ $row->amount }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <p class="text-secondary text-center mt-5">{{ __('main.thank_you_message') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
