@extends('admin.layouts.master')
@section('transaction', 'active')

@section('title') {{ $title ?? '' }} @endsection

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
                                <h4 class="card-title">{{ $title ?? __('messages.transaction.all_transaction') }}</h4>
                            </div>
                            <div class="card-body p-0 table-responsive">
                                <table id="dataTables" class="table table-hover jsgrid-table text-center">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th>{{ __('main.transaction_nubmer') }}</th>
                                            <th>{{ __('main.customer_name') }}</th>
                                            <th>{{ __('main.transaction_type') }}</th>
                                            <th>{{ __('main.plan_order') }}</th>
                                            <th>{{ __('main.payment_method') }}</th>
                                            <th>{{ __('main.price') }}</th>
                                            <th>{{ __('main.transactions_date') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($transactions as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->transaction_number }}</td>
                                                <td><a href="{{ route('admin.customer.view', $item->user_id) }}">{{ $item->user?->name }}
                                                        {{ $item->user?->last_name }}</a>
                                                </td>
                                                <td>
                                                    @if ($item->plan_id == null)
                                                        Product Order
                                                    @else
                                                        Subscription
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($item->plan_id == null)
                                                        @if (@$item->order?->id)
                                                            <a
                                                                href="{{ route('admin.product-order.view', $item->order?->id) }}">
                                                                {{ $item->order?->order_number }}</a>
                                                        @endif
                                                    @else
                                                        {{ $item->plan?->name }}
                                                    @endif
                                                </td>
                                                <td>{{ $item->payment_method }}</td>
                                                <td>{{ strtoupper($item->currency ?? 'USD') }} {{ $item->amount }}</td>
                                                <td>{{ date('d F, Y', strtotime($item->pay_date)) }}</td>
                                                <td>
                                                    @if ($item->status == '1')
                                                        <span class="text-success">{{ __('main.paid') }}</span>
                                                    @else
                                                        <span class="text-warning">{{ __('main.due') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($item->plan_id == null)
                                                        @if (@$item->order?->id)
                                                            <a href="{{ route('admin.order.invoice', $item->order?->id) }}"
                                                                class="btn btn-xs btn-primary">
                                                                <i class="fa fa-eye"></i>
                                                                {{ __('main.view') }}
                                                            </a>
                                                        @endif
                                                    @else
                                                        <a href="{{ route('admin.transaction.invoice.show', $item->id) }}"
                                                            class="btn btn-xs btn-primary">
                                                            <i class="fa fa-eye"></i>
                                                            {{ __('main.view') }}
                                                        </a>
                                                    @endif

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
