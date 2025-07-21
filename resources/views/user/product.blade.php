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
                {{-- <div class="col-xl-9">
                    <div class="row">
                        <div class="col-xl-7">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">{{ __('main.products') }}</h4>
                                </div>
                                <div class="card-body">
                                    <div class="bg-light p-4  border rounded">
                                        <div>
                                            <h3 class="card-title">{{ __('main.no_product_connected') }}</h3> <br>
                                            <p class="text-muted test-sm">{{ __('main.tap_your_product_or_scan') }}</p>
                                        </div>
                                        <button class="btn btn-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-bag"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                            {{ __('main.shop_now') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="col-xl-9">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row justify-content-between m-2">
                                        <h4 class="card-title">{{ __('main.purchased_products') }}</h4>
                                        <a href="{{ route('frontend.shop') }}" class="btn btn-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-shopping-bag">
                                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                                <path d="M3 6h18" />
                                                <path d="M16 10a4 4 0 0 1-8 0" />
                                            </svg>
                                            {{ __('main.shop_now') }}
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="card-body table-responsive">
                                        <table id="dataTables" class="table table-bordered border-0">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('main.sl') }}</th>
                                                    <th>{{ __('main.image') }}</th>
                                                    <th>{{ __('main.product_name') }}</th>
                                                    <th>{{ __('main.color') }}</th>
                                                    <th>{{ __('main.price') }}</th>
                                                    <th>{{ __('main.order_date') }}</th>
                                                    {{-- <th>{{ __('main.actions') }}</th> --}}
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (isset($products) && count($products) > 0)
                                                    @foreach ($products as $item)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td><img src="{{ asset($item->color->image) }}"
                                                                    class="img-thumbnail" width="100px" alt="">
                                                            </td>
                                                            <td><a href="{{ route('frontend.shop', ['category' => $item->products->product_cat_slug, 'slug' => $item->products->slug]) }}"> {{ $item->product_name }}</a></td>
                                                            <td>{{ $item->product_color_name }}</td>
                                                            <td>{{ getCurrencySymbol() }} {{ $item->line_price }}</td>
                                                            <td>{{ date('d F, Y', strtotime($item->order?->order_date)) }}
                                                            </td>

                                                            {{-- <td>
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
                                                            </td> --}}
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
            </div>
        </div>
    </div>
    <!-- ======================= Setting end  ============================ -->
@endsection

@push('script')
    <script></script>
@endpush
