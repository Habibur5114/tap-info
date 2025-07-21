@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection

@push('style')
    <style>
        .profile-user-img {
            height: 100px;
            object-fit: cover;
        }
    </style>
@endpush
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.profile') }}</li>
@endsection
@php
    $localLanguage = Session::get('languageName');
@endphp
@section('content')
    <!-- ======================= Profile start  ============================ -->
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row flex-column align-items-center">
               
                <div class="col-lg-12 col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('main.subscription') }}</h4>
                        </div>
                        @php
                            $today = \Carbon\Carbon::today();
                            $validDate = \Carbon\Carbon::parse($user->current_pan_valid_date);
                            $day = $today->diffInDays($validDate, false);
                            $day = $day < 0 ? 0 : $day;
                        @endphp
                        <div class="card-body">
                            <p>
                                {{ $user->userPlan->name ?? '' }}
                                ({{ $day }} {{ __('main.days_remaining') }})
                            </p>
                            <a href="{{ route('user.upgrade.plan') }}" class="btn btn-primary btn-sm">
                                {{ __('main.upgrade_plan') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ======================= Dashboard end  ============================ -->
@endsection
@push('script')
@endpush
