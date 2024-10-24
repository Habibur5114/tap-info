@extends('user.layouts.app')

@section('title')
{{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('transaction', 'active')

@push('style')
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{__('main.transactions')}}</li>
@endsection

@php
    $localLanguage = Session::get('languageName');
@endphp

@section('content')
<div class="content">
    <div class="container-fluid pt-3">
        <div class="row">

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('main.transactions')}}</h4>
                    </div>
                    <div class="card-body table-responsive">
                        <table id="dataTables" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>SN</th>
                                    <th>{{__('messages.transaction.plan_name')}}</th>
                                    {{-- <th>{{__('messages.transaction.payment_id')}}</th> --}}
                                    <th>{{__('messages.transaction.trans_id')}}</th>
                                    {{-- <th>{{__('main.description')}}</th> --}}
                                    <th>{{__('main.amount')}}</th>
                                    <th>{{__('main.validity')}}</th>
                                    <th>{{__('messages.transaction.transactions_date')}}</th>
                                    <th>{{__('main.status')}}</th>
                                    <th>{{__('main.actions')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($transactions) && count($transactions) > 0)
                                @foreach ($transactions as $item)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{ $localLanguage == 'en' ? $item->plan->name : $item->plan->name_de}}</td>
                                    <td>{{$item->transaction_number}}</td>
                                    <td>{{getDefaultCurrencySymbol()}} {{$item->amount}}</td>
                                    <td>{{date('d F, Y',strtotime($item->user->current_pan_valid_date))}}</td>
                                    <td>{{date('d F, Y',strtotime($item->pay_date))}}</td>
                                    {{-- <td>1007</td> --}}
                                    {{-- <td>Enterprise</td> --}}
                                    <td>
                                        @if ($item->status == '1')
                                        <span class="badge badge-success">{{__('main.paid')}}</span>
                                        @else
                                        <span class="badge badge-warning">{{__('main.due')}}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{route('user.transaction.invoice.download', $item->id)}}" class="btn btn-sm btn-primary">{{__('main.invoice')}} <i class="fa fa-download"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                                {{-- <tr>
                                    <td>02</td>
                                    <td>05-01-2024 00:00 AM</td>
                                    <td>1007</td>
                                    <td>in_1OduMEGy1ZD0df4rVMFRC4AN</td>
                                    <td>Standard</td>
                                    <td>EUR 149.95</td>
                                    <td>
                                        <span class="badge badge-success">{{__('main.active')}}</span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-primary">{{__('main.invoice')}} <i class="fa fa-download"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>03</td>
                                    <td>12-01-2024 00:00 AM</td>
                                    <td>1007</td>
                                    <td>in_1OduMEGy1ZD0df4rVMFRC4AN</td>
                                    <td>Free</td>
                                    <td>EUR 149.95</td>
                                    <td>
                                        <span class="badge badge-success">{{__('main.active')}}</span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-primary">{{__('main.invoice')}} <i class="fa fa-download"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>04</td>
                                    <td>05-01-2024 00:00 AM</td>
                                    <td>1007</td>
                                    <td>in_1OduMEGy1ZD0df4rVMFRC4AN</td>
                                    <td>Enterprise</td>
                                    <td>EUR 149.95</td>
                                    <td>
                                        <span class="badge badge-success">{{__('main.active')}}</span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-primary">{{__('main.invoice')}} <i class="fa fa-download"></i></a>
                                    </td>
                                </tr> --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
@endpush
