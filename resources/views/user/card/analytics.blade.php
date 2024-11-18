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
        <div class="container-fluid">

        </div>
    </div>
@endsection

@push('script')
@endpush
