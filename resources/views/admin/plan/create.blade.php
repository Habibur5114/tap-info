@extends('admin.layouts.master')
@section('plan', 'active')

@section('title') {{ $title ?? __('main.create_plan') }} @endsection
@push('style')
<style>
    button.addMoreFeature.btn.btn-primary {
        border-radius: 0px 5px 5px 0px;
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
                                        <h4 class="card-title">{{ $title ?? __('main.create_plan') }}</h4>
                                    </div>
                                    <div class="">
                                        <a href="{{ route('admin.plan.index') }}" class="btn btn-sm btn-primary">{{__('main.back')}}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.plan.store') }}">
                                    @csrf
                                    <div class="row d-flex align-items-center justify-content-between">
                                        <div class="col-xl-12">
                                            <div class="row" id="plan_field">
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{__('main.name')}}<span class="text-danger">*</span></label>
                                                        <input type="text" name="name" id="" placeholder="{{__('main.name')}}" class="form-control" required>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{__('main.no_of_vcards')}} <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number" name="no_of_vcards" id="" placeholder="{{__('main.no_of_vcards')}}"
                                                            class="form-control" required>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{__('main.plan_price')}} <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number" step="0.01" name="price" id="" placeholder="{{__('main.plan_price')}}"
                                                            class="form-control" required>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{__('main.plan_type')}} <span
                                                                class="text-danger">*</span></label>
                                                        <select name="frequency" id="" class="form-control"
                                                            required>
                                                            <option value="" class="d-none">{{__('main.select')}}</option>
                                                            <option value="1">{{__('main.monthly')}}</option>
                                                            <option value="2">{{__('main.yearly')}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{__('main.days')}} <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number" name="day" id="" placeholder="{{__('main.no_of_days')}}"
                                                            class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{__('main.digital_wallet')}}</label>
                                                        <select name="digital_wallet" id="" class="form-control"
                                                            required>
                                                            <option value="" class="d-none">{{__('main.select')}}</option>
                                                            <option value="1">{{__('main.yes')}}</option>
                                                            <option value="0">{{__('main.no')}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{__('main.self_branding')}}</label>
                                                        <select name="self_branding" id="" class="form-control"
                                                            required>
                                                            <option value="" class="d-none">{{__('main.select')}}</option>
                                                            <option value="1">{{__('main.yes')}}</option>
                                                            <option value="0">{{__('main.no')}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{__('main.analytics')}}</label>
                                                        <select name="analytics" id="" class="form-control"
                                                            required>
                                                            <option value="" class="d-none">{{__('main.select')}}</option>
                                                            <option value="1">{{__('main.yes')}}</option>
                                                            <option value="0">{{__('main.no')}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{__('main.order_number')}}</label>
                                                        <input type="number" name="order_number" id="" placeholder="{{__('main.order_number')}}"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{__('main.status')}}</label>
                                                        <select name="status" id="" class="form-control">
                                                            <option value="1">{{__('main.active')}}</option>
                                                            <option value="0">{{__('main.deactive')}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{ __('main.feature') }}</label>
                                                        <div class="input-group">
                                                            <input type="text" name="feature_name[]" id="feature_name" class="form-control" placeholder="{{ __('main.feature') }}">

                                                            <button type="button" class="addMoreFeature btn btn-primary">
                                                                <i class="fa fa-plus"></i> {{ __('main.add_more') }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                    {{-- <div class="form-group">
                                                        <div class="row d-flex">
                                                            <div class="col-12">
                                                                <label for="" class="form-label">{{__('main.feature')}}</label>
                                                                <input type="text" name="feature_name[]" id="feature_name"
                                                                    class="form-control" placeholder="{{__('main.feature')}}">
                                                            </div>

                                                        </div>
                                                        <div class="text-right mt-1">
                                                            <button type="button"
                                                                class="addMoreFeature btn btn-xs btn-primary">{{__('main.add_more_feature')}}</button>
                                                        </div>
                                                    </div> --}}
                                                </div>
                                            </div>
                                            <div class="">
                                                <div  class="row"></div>
                                            </div>
                                            <div class="col-12">
                                                <div class="mt-4">
                                                    <button type="submit" class="btn btn-primary">{{__('main.save')}}</button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script>
        $(document).ready(function() {
            $('body').on('click', '.addMoreFeature', function() {
                var input = `
                    <div class="col-4 externalField">
                        <div class="form-group">
                            <label for="" class="form-label">{{__('main.feature')}}</label>
                            <div class="input-group">
                                <input type="text" name="feature_name[]" id="feature_name" required
                                    class="form-control" placeholder="{{__('main.feature')}}">
                                <button type="button" class="removeFeature btn btn-danger btn-sm">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    `;
                $('#plan_field').append(input);
            });
            $('#plan_field').on('click', '.removeFeature', function() {
                $(this).closest('.externalField').remove();
            });
        });
    </script>
@endpush
