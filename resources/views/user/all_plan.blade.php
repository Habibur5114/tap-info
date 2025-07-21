@extends('user.layouts.app')
@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('subscription', 'active')
@push('style')
    <style>
        .pricing-card {
            border-radius: 16px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .pricing-price-wrapper {
            font-size: 2rem;
            font-weight: bold;
        }

        .pricing-list-wrapper {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .pricing-footer .btn {
            padding: 12px 0;
            border-radius: 8px;
        }

        .pricing-footer .btn-outline-primary {
            background: #fff;
            border-color: #007bff;
            color: #007bff;
        }

        .pricing-footer .btn-outline-primary:hover {
            background: #007bff;
            color: #fff;
        }

        .pricing-footer .btn-primary {
            background: #007bff;
            color: #fff;
        }

        .pricing-footer .btn-primary:hover {
            background: #0056b3;
        }

        .pricing-footer .btn-outline-brand {
            background: #fff;
            border-color: #8a2be2;
            color: #8a2be2;
        }

        .pricing-footer .btn-outline-brand:hover {
            background: #8a2be2;
            color: white;
        }
    </style>
@endpush
@php
    $data['plans'] = $plans;
    $data['user'] = $user;
    $currentPlanId = $user->current_pan_id;
@endphp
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
                    <div class="row gy-4">
                        @foreach ($plans as $item)
                            <div
                                class="col-xl-4 col-lg-4 col-sm-6 {{ $item->frequency == '2' ? 'yearlyPkg' : 'monthlyPkg' }} mb-3">
                                <div class="card h-100 pricing-card p-4 shadow-sm border-0">
                                    <div class="pricing-header d-flex align-items-center justify-content-between mb-4">
                                        <div class="pricing-name font-weight-bold h5">{{ $item->name }}</div>
                                        <div class="pricing-users text-muted small">
                                            <i class="fas fa-users"></i> {{ $item->no_of_vcards }} Cards
                                        </div>
                                    </div>

                                    <div class="pricing-price-wrapper text-center pb-3">
                                        <span class="display-4 font-weight-bold"
                                            style="color: #8a2be2">{{ getCurrencySymbol() }} {{ $item->price }}</span>
                                        <sub class="text-muted">
                                            / {{ $item->frequency == '2' ? 'Yearly' : 'Monthly' }}
                                        </sub>
                                    </div>

                                    <hr>

                                    <div class="pricing-list-wrapper py-3">
                                        <ul class="list-unstyled mb-0">
                                            <li><i class="fas fa-wallet mr-2"></i>Digital Wallet: <span
                                                    class="">{{ $item->digital_wallet == 1 ? 'Yes' : 'No' }}</span>
                                            </li>
                                            <li><i class="fas fa-id-card mr-2"></i>Self Branding: <span
                                                    class="">{{ $item->self_branding == 1 ? 'Yes' : 'No' }}</span>
                                            </li>
                                            <li><i class="fas fa-chart-line mr-2"></i>Analytics: <span
                                                    class="">{{ $item->analytics == 1 ? 'Yes' : 'No' }}</span></li>
                                            @foreach ($item->features as $feature)
                                                <li><i
                                                        class="fas fa-check-circle mr-2"></i>{{ $feature->feature_name ?? '' }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <div class="pricing-footer mt-auto text-center">
                                        <a href="{{ route('user.checkout', $item->id) }}"
                                            class="btn {{ $currentPlanId == $item->id && \Carbon\Carbon::parse($user->current_pan_valid_date)->isFuture() ? 'btn-success' : 'btn-outline-brand' }} w-100 {{ $currentPlanId == $item->id && \Carbon\Carbon::parse($user->current_pan_valid_date)->isFuture() ? 'disabled' : '' }}"
                                            {!! $currentPlanId == $item->id && \Carbon\Carbon::parse($user->current_pan_valid_date)->isFuture()
                                                ? 'aria-disabled="true"'
                                                : '' !!}>
                                            {{ $currentPlanId == $item->id && \Carbon\Carbon::parse($user->current_pan_valid_date)->isFuture() ? __('main.active_plan') : __('main.subscribe_now') }}
                                        </a>
                                        {{-- <a href="{{route('user.checkout', $item->id)}}" class="btn btn-outline-primary w-100">
                                            {{__('main.subscribe_now')}}
                                        </a> --}}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================= Setting end  ============================ -->
@endsection

@push('script')
@endpush
