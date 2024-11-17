@extends('user.layouts.app')
@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('analytics', 'active')
@push('style')
@endpush
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.analytics') }}</li>
@endsection
@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div
                        class="dash_card rounded-4 position-relative overflow-hidden bg-white rounded shadow-sm p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h3><a href="#" class="stretched-link">10</a></h3>
                            <p>{{ __('main.your_connection') }}</p>
                        </div>
                        <div class="icon rounded-pill">

                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div
                        class="dash_card rounded-4 position-relative overflow-hidden bg-white rounded shadow-sm p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h3><a href="#" class="stretched-link">10</a></h3>
                            <p>{{ __('main.card_view_click') }}</p>
                        </div>
                        <div class="icon rounded-pill">

                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div
                        class="dash_card rounded-4 position-relative overflow-hidden bg-white rounded shadow-sm p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h3><a href="#" class="stretched-link">10</a></h3>
                            <p>{{ __('main.contact_save') }}</p>
                        </div>
                        <div class="icon rounded-pill">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="rgb(143, 96, 222)" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-dollar-sign">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div
                        class="dash_card rounded-4 position-relative overflow-hidden bg-white rounded shadow-sm p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h3><a href="#" class="stretched-link">{{ $totalCards }}</a></h3>
                            <p>{{ __('main.total_cards') }}</p>
                        </div>
                        <div class="icon rounded-pill">

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('script')
@endpush
