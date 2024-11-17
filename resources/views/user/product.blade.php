@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('product', 'active')

@push('style')
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.products') }}</li>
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
                    <div class="row">
                        <div class="col-xl-7">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">{{ __('main.products') }}</h4>
                                </div>
                                <div class="card-body">
                                    <div>
                                        <h3 class="card-title">{{ __('main.no_product_connected') }}</h3> <br>
                                        <p class="text-muted test-sm">{{ __('main.tap_your_product_or_scan') }}</p>
                                    </div>
                                    <button class="btn btn-primary">
                                        {{ __('main.shop_now') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ======================= Setting end  ============================ -->
@endsection

@push('script')
    <script></script>
@endpush
