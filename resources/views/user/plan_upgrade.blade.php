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
        list-style: none;
        font-size: 16px;
        padding: 5px 0px;
        font-family: 'Roboto', sans-serif;
        color: #333;
    }

    .table thead th {
        vertical-align: bottom;
        border-top: 1px solid #dee2e6 !important;
        border-bottom: 1px solid #dee2e6 !important;
        background: #fafafa;
        font-size: 14px;
        padding: 12px 15px;
    }

    .table-bordered td,
    .table-bordered th {
        border-bottom: none !important;
    }

    .t
</style>
@endpush

@section('breadcrumb')
<li class="breadcrumb-item active">{{ $title ?? '' }}</li>
@endsection
@php
$localLanguage = Session::get('languageName');
$currentPlanId = auth()->user()->current_pan_id;
@endphp

@section('content')
<!-- ======================= Plan start  ============================ -->
<div class="content">
    <div class="container-fluid pt-3">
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
        {{-- runnning plan --}}
      <div class="card">
    <div class="card-header">
        <div>
            <h4 class="card-title mb-2"><b>{{ __('main.active') }}</b></h4>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered text-center" style="border: 1px solid #ccc;">
                <thead class="text-center">
                    <tr>
                        <th scope="col">{{ __('main.name') }}</th>
                        <th scope="col">{{ __('main.card') }}</th>
                        <th scope="col">{{ __('main.status') }}</th>
                        <th scope="col">{{ __('main.digital_wallet') }}</th>
                        <th scope="col">{{ __('main.self_branding') }}</th>
                        <th scope="col">{{ __('main.analytics') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">{{ Auth::user()->current_pan_name ?? '' }}</th>
                        <td>{{ Auth::user()->card_limit ?? '' }}</td>
                        <td>
                            @if (Auth::user()->status == 1)
                                Enabled
                            @elseif (Auth::user()->status == 0)
                                Expired
                            @else
                                Unknown
                            @endif
                        </td>
                        <td>{{ Auth::user()->digital_wallet ? 'Yes' : 'No' }}</td>
                        <td>{{ Auth::user()->self_branding ? 'Yes' : 'No' }}</td>
                        <td>{{ Auth::user()->analytics ? 'Yes' : 'No' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>



        {{-- <div class="row gy-4 gy-lg-0">
            @foreach ($plans as $plan)
            <div class="col-lg-3 col-md-3 col-sm-3 my-2">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="pricing-header d-flex align-items-center justify-content-between mb-4">
                            <div class="pricing-name font-weight-bold h5">{{ $plan->name }}</div>
                            <div class="pricing-users text-muted small">
                                <i class="fas fa-users"></i> {{ $plan->no_of_vcards }} Cards
                            </div>
                        </div>

                        <div class="pricing-price-wrapper text-center pb-3">
                            <span class="display-4 font-weight-bold text-primary">${{ $plan->price }}</span>
                            <sub class="text-muted">
                                / {{ $plan->frequency == '2' ? 'Yearly' : 'Monthly' }}
                            </sub>
                        </div>

                        <hr>

                        <ul class="fa-ul pricing-list mt-4">
                            <li><i class="fas fa-wallet mr-2"></i>Digital Wallet: <span class="">{{
                                    $plan->digital_wallet == 1 ? 'Yes' : 'No' }}</span></li>
                            <li><i class="fas fa-id-card mr-2"></i>Self Branding: <span class="">{{ $plan->self_branding
                                    == 1 ? 'Yes' : 'No' }}</span></li>
                            <li><i class="fas fa-chart-line mr-2"></i>Analytics: <span class="">{{ $plan->analytics == 1
                                    ? 'Yes' : 'No' }}</span></li>
                            @foreach ($plan->features as $feature)
                            <li><i class="fas fa-check-circle mr-2"></i>{{ $feature->feature_name ?? '' }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @if($plan->is_default == 0)
                    <div class="card-footer">
                        <a href="{{ route('user.checkout', $plan->id) }}"
                            class="btn {{ $currentPlanId == $plan->id && \Carbon\Carbon::parse(auth()->user()->current_pan_valid_date)->isFuture() ? 'btn-success' : 'btn-outline-primary' }} w-100 {{ $currentPlanId == $plan->id && \Carbon\Carbon::parse(auth()->user()->current_pan_valid_date)->isFuture() ? 'disabled' : '' }}"
                            {{ $currentPlanId==$plan->id &&
                            \Carbon\Carbon::parse(auth()->user()->current_pan_valid_date)->isFuture() ?
                            'aria-disabled="true"' : '' }}>
                            {{ $currentPlanId == $plan->id &&
                            \Carbon\Carbon::parse(auth()->user()->current_pan_valid_date)->isFuture() ?
                            __('main.active_plan') : __('main.subscribe_now') }}
                        </a>
                        {{-- <div class="choose-plan text-center">
                            <a href="{{ route('user.processTransaction', ['planId' => $plan->id]) }}"
                                class="btn btn-primary">{{ __('main.upgrade_plan') }}</a>
                        </div> --}}
                        {{--
                    </div>
                    @endif

                </div>
            </div>
            @endforeach
        </div>
        --}}
        <div class="row gy-4 gy-lg-0">
            @foreach ($plans as $plan)
            @php
            $isCurrentPlanActive = $currentPlanId == $plan->id &&
            \Carbon\Carbon::parse(auth()->user()->current_pan_valid_date)->isFuture();
            $userHasActivePlan = \Carbon\Carbon::parse(auth()->user()->current_pan_valid_date)->isFuture();
            @endphp

            {{-- Skip free plan if user has active plan --}}
            @if ($plan->is_default == 1 && $userHasActivePlan)
            @continue
            @endif

            <div class="col-lg-3 col-md-3 col-sm-3 my-2">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="pricing-header d-flex align-items-center justify-content-between mb-4">
                            <div class="pricing-name font-weight-bold h5">{{ $plan->name }}</div>
                            <div class="pricing-users text-muted small">
                                <i class="fas fa-users"></i> {{ $plan->no_of_vcards }} Cards
                            </div>
                        </div>

                        <div class="pricing-price-wrapper text-center pb-3">
                            <span class="display-4 font-weight-bold text-primary">${{ $plan->price }}</span>
                            <sub class="text-muted">
                                / {{ $plan->frequency == '2' ? 'Yearly' : 'Monthly' }}
                            </sub>
                        </div>

                        <hr>

                        <ul class="fa-ul pricing-list mt-4">
                            <li><i class="fas fa-wallet mr-2"></i>Digital Wallet: <span>{{ $plan->digital_wallet == 1 ?
                                    'Yes' : 'No' }}</span></li>
                            <li><i class="fas fa-id-card mr-2"></i>Self Branding: <span>{{ $plan->self_branding == 1 ?
                                    'Yes' : 'No' }}</span></li>
                            <li><i class="fas fa-chart-line mr-2"></i>Analytics: <span>{{ $plan->analytics == 1 ? 'Yes'
                                    : 'No' }}</span></li>
                            @foreach ($plan->features as $feature)
                            <li><i class="fas fa-check-circle mr-2"></i>{{ $feature->feature_name ?? '' }}</li>
                            @endforeach
                        </ul>
                    </div>

                    @if($plan->is_default == 0)
                    <div class="card-footer">
                        <a href="{{ route('user.checkout', $plan->id) }}"
                            class="btn {{ $isCurrentPlanActive ? 'btn-success disabled' : 'btn-outline-primary' }} w-100"
                            {{ $isCurrentPlanActive ? 'aria-disabled=true' : '' }}>
                            {{ $isCurrentPlanActive ? __('main.active_plan') : __('main.subscribe_now') }}
                        </a>
                    </div>
                    @endif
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
