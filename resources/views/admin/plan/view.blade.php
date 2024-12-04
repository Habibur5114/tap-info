@extends('admin.layouts.master')
@section('plan', 'active')

@section('title') {{ $title ?? '' }} @endsection

@push('style')
    <style>
        button.removeOldFeature.btn.btn-danger.btn-sm {
            border-radius: 0px 5px 5px 0px;
            padding: 0px 12px;
        }

        button.removeFeature.btn.btn-danger.btn-sm {
            border-radius: 0px 6px 5px 0px;
            padding: 0px 12px;
        }
    </style>
@endpush
@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="">
                                        <h4 class="card-title">{{ $title ?? __('main.view_plan') }}</h4>
                                    </div>
                                    <div class="">
                                        <a href="{{ route('admin.plan.index') }}"
                                            class="btn btn-sm btn-primary">{{ __('main.back') }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 col-md-12">
                                        <h5 class="mb-3">{{ __('main.plan_details') }}</h5>
                                        <table class="table table-bordered">
                                            <tr>
                                                <th>{{ __('main.plan_name') }}</th>
                                                <td>{{ $row->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.no_of_vcards') }}</th>
                                                <td>{{ $row->no_of_vcards }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.plan_price') }}</th>
                                                <td>{{ number_format($row->price, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.plan_type') }}</th>
                                                <td>{{ $row->frequency == 1 ? __('main.monthly') : __('main.yearly') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.no_of_days') }}</th>
                                                <td>{{ $row->day }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.digital_wallet') }}</th>
                                                <td>{{ $row->digital_wallet ? __('main.yess') : __('main.noo') }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.self_branding') }}</th>
                                                <td>{{ $row->self_branding ? __('main.yess') : __('main.noo') }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.analytics') }}</th>
                                                <td>{{ $row->analytics ? __('main.yess') : __('main.noo') }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.order_number') }}</th>
                                                <td>{{ $row->order_number }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.status') }}</th>
                                                <td>
                                                    @if ($row->status == 1)
                                                        <span class="text-success">{{__('main.published')}}</span>
                                                    @else
                                                        <span class="text-danger">{{__('main.unpublished')}}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <h5 class="mb-3">{{ __('main.plan_features') }}</h5>
                                        <ul class="list-group">
                                            @forelse ($row->features as $feature)
                                                <li
                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                    {{ $feature->feature_name }}
                                                </li>
                                            @empty
                                                <li class="list-group-item text-center">
                                                    {{ __('main.no_features_available') }}
                                                </li>
                                            @endforelse
                                        </ul>
                                    </div>
                                </div>

                                <div class="mt-4 text-center">
                                    <a href="{{ route('admin.plan.edit', $row->id) }}" class="btn btn-warning">
                                        <i class="fa fa-edit"></i> {{ __('main.edit_plan') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
@endpush
