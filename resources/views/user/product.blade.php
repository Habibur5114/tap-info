@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('product', 'active')

@push('style')
    <style>
        .card_title {
            font-size: 30px;
            font-weight: 600;
        }

        .card_integration {
            font-size: 20px;
            font-weight: 600;
        }
        .bag_icon{
            background: #e7edf6;
            border-radius: 50%;
            padding: 20px;
            display: inline-block;
            margin-bottom: 20px;
        }
        .product_heading{
            font-size: 20px;
            font-weight: 700;
        }

        /* .icon_title {
            font-size: 16px;
            margin-bottom: 0px;
        }

        .icon_sub_title {
            font-size: 13px;
            margin-bottom: 0px;
        } */
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.products') }}</li>
@endsection

@section('content')
    <!-- ======================= Setting start  ============================ -->
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-lg-3">
                    @include('user.setting_sidebar')
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="card p-3">
                                <div class="card-header border-0 pb-0">
                                    <div class="d-flex aling-item-center justify-content-between">
                                        <div>
                                            <p class="card_title">{{ __('main.products') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="card bg-light d-flex justify-content-center align-items-center pt-4 pb-4">
                                        <div class="">
                                            <div class="bag_icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"
                                                    viewBox="0 0 24 24" fill="none" stroke="#2563eb"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="tabler-icon tabler-icon-credit-card">
                                                    <path
                                                        d="M3 5m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z">
                                                    </path>
                                                    <path d="M3 10l18 0"></path>
                                                    <path d="M7 15l.01 0"></path>
                                                    <path d="M11 15l2 0"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="product_heading pb-0">{{ __('main.no_product_connected') }}</h3>
                                                <p class="text-muted">{{ __('main.tap_your_product_or_scan') }}</p>
                                            </div>
                                            <button class="btn btn-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-basket">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M10 14a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                    <path
                                                        d="M5.001 8h13.999a2 2 0 0 1 1.977 2.304l-1.255 7.152a3 3 0 0 1 -2.966 2.544h-9.512a3 3 0 0 1 -2.965 -2.544l-1.255 -7.152a2 2 0 0 1 1.977 -2.304z" />
                                                    <path d="M17 10l-2 -6" />
                                                    <path d="M7 10l2 -6" />
                                                </svg>
                                                {{__('main.shop_now')}}
                                            </button>
                                        </div>
                                    </div>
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
