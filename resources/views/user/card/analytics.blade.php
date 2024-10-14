@extends('user.layouts.app')

@section('title')
{{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('analytics', 'active')

@push('style')

@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{__('messages.common.analytics')}}</li>
@endsection

@section('content')
<div class="content">
    <div class="container-fluid pt-3">
        <div class="row">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-info elevation-1">
                        <img src="{{asset('assets/images/icons/card.svg')}}" alt="Cards">
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{__('messages.analytics.your_connection')}}</span>
                        <span class="info-box-number">
                            10
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-danger elevation-1">
                        <img src="{{asset('assets/images/icons/card.svg')}}" alt="Cards">
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{__('messages.analytics.card_view_click')}} </span>
                        <span class="info-box-number">10</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-success elevation-1">
                        <img src="{{asset('assets/images/icons/transaction.svg')}}" alt="Cards">
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Contact Saved</span>
                        <span class="info-box-number">87</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-success elevation-1">
                        <img src="{{asset('assets/images/icons/transaction.svg')}}" alt="Cards">
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{__('messages.analytics.total_card')}}</span>
                        <span class="info-box-number">{{$totalCards}}</span>
                    </div>
                </div>
            </div>

            <div class="col-12">

            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
@endpush
