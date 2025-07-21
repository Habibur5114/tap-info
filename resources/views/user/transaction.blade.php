@extends('user.layouts.app')
@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('transactions', 'active')
@push('style')
    <style>

    </style>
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
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('main.transactions') }}</h4>
                        </div>
                        <div class="card-body table-responsive">
                            <table id="dataTables" class="table table-bordered border-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('main.sl') }}</th>
                                        <th>{{ __('main.plan_order') }}</th>
                                        <th>{{ __('main.transaction_nubmer') }}</th>
                                        <th>{{ __('main.price') }}</th>
                                        <th>{{ __('main.transactions_date') }}</th>
                                        <th>{{ __('main.status') }}</th>
                                        <th>{{ __('main.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($transactions) && count($transactions) > 0)
                                        @foreach ($transactions as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    @if (@$item->order?->id)
                                                        <a href="{{ route('user.order.view', $item->order?->id) }}">
                                                            {{ $item->order?->order_number }}
                                                        </a>
                                                    @else
                                                        {{ $item->plan?->name }}
                                                    @endif
                                                </td>
                                                <td>{{ $item->transaction_number }}</td>
                                                <td>{{ getCurrencySymbol() }} {{ number_format($item->amount, 2) }}</td>
                                                <td>{{ date('d F, Y', strtotime($item->pay_date)) }}</td>

                                                <td>
                                                    @if ($item->status == '1')
                                                        <span class="text-success">{{ __('main.paid') }}</span>
                                                    @else
                                                        <span class="text-warning">{{ __('main.due') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (@$item->order?->id)
                                                        <a href="{{ route('user.order.invoice', $item->order?->id) }}"
                                                            class="btn btn-sm btn-outline-info">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="18"
                                                                height="18" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="lucide lucide-eye">
                                                                <path
                                                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                                <circle cx="12" cy="12" r="3" />
                                                            </svg>
                                                            {{ __('main.view') }}
                                                        </a>
                                                    @elseif(@$item->plan_id!=null)
                                                        <a href="{{ route('user.transaction.invoice.show', $item->id) }}"
                                                            class="btn btn-sm btn-outline-info">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="18"
                                                                height="18" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="lucide lucide-eye">
                                                                <path
                                                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                                <circle cx="12" cy="12" r="3" />
                                                            </svg>
                                                            {{ __('main.view') }}
                                                        </a>
                                                    @endif

                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================= Setting end  ============================ -->
@endsection

@push('script')
@endpush
