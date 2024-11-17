@extends('user.layouts.app')
@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@push('style')
    <style>
        .pricing-section .top_shape {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }

        .pricing-section svg {
            height: 3rem;
            width: 100%;
        }

        .pricing h4 {
            font-size: 24px;
            font-family: 'Pridi', sans-serif;
            font-weight: 500;
            color: #212121;
        }

        .pricing-price {
            font-size: 20px;
            background: #f0f0f0;
            display: inline-block;
            padding: 7px 20px;
            border-radius: 50px;
            font-family: 'Pridi', sans-serif;
            font-weight: 400;
            margin-bottom: 20px;
        }

        .pricing-price-period {
            font-size: 15px;
            font-family: 'Roboto', sans-serif;
        }

        .pricing-list li {
            list-style: disc;
            font-size: 16px;
            padding: 5px 0px;
            font-family: 'Roboto', sans-serif;
            color: #333;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ $title ?? '' }}</li>
@endsection
@php
    $localLanguage = Session::get('languageName');
@endphp

@section('content')
    <!-- ======================= Plan start  ============================ -->
    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title">{{ __('main.cards') }}</h4>
                        </div>
                        <div>
                            <a href="{{ route('user.profile') }}" class="btn btn-sm btn-primary">{{ __('main.back') }} </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row gy-4 gy-lg-0">
                @foreach ($plans as $plan)
                    <div class="col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="text-center">
                                    <h4 class="mb-4">
                                        @if ($localLanguage == 'en')
                                            {{ $plan->name }}
                                        @else
                                            {{ $plan->name_de }}
                                        @endif
                                    </h4>
                                    <div class="pricing-price">
                                        <sup>{{ $plan->currency }}</sup>
                                        {{ $plan->price }}
                                        <span class="pricing-price-period">/ {{ $plan->day }} Days</span>
                                    </div>
                                </div>
                                <ul class="fa-ul pricing-list mt-4">
                                    <li>{{ __('messages.user_dashboard.no_of_vcards') }} {{ $plan->no_of_vcards }}</li>
                                    <li>{{ __('messages.user_dashboard.analytics') }}
                                        {{ $plan->analytics == '1' ? '(Yes)' : '(No)' }}</li>
                                    <li>{{ __('messages.user_dashboard.self_branding') }}
                                        {{ $plan->self_branding == '1' ? '(Yes)' : '(No)' }}</li>
                                    @foreach ($plan->features as $item)
                                        <li> {{ $localLanguage == 'en' ? $item->feature_name : $item->feature_name_de }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="card-footer">
                                <div class="choose-plan text-center">
                                    <a href="{{ route('user.processTransaction', ['planId' => $plan->id]) }}"
                                        class="btn btn-primary">{{ __('messages.user_dashboard.upgrade_plan') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- ======================= plan end  ============================ -->
@endsection

@push('script')
@endpush
