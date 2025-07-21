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
                                        <h4 class="card-title">{{ $title ?? __('main.edit_plan') }}</h4>
                                    </div>
                                    <div class="">
                                        <a href="{{ route('admin.plan.index') }}"
                                            class="btn btn-sm btn-primary">{{ __('main.back') }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.plan.update', $row->id) }}">
                                    @csrf
                                    <div class="row d-flex align-items-center justify-content-between">
                                        <div class="col-xl-12">
                                            <div class="row" >
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{ __('main.plan_name') }}<span class="text-danger">*</span></label>
                                                        <input type="text" name="name" id="" placeholder="{{ __('main.plan_name') }}" class="form-control" value="{{ $row->name }}" required>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group">
                                                        <label for=""
                                                            class="form-label">{{ __('main.no_of_vcards') }} <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number" name="no_of_vcards" id=""
                                                            placeholder="{{ __('main.no_of_vcards') }}"
                                                            class="form-control" value="{{ $row->no_of_vcards }}" required>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group">
                                                        <label for=""
                                                            class="form-label">{{ __('main.plan_price') }} <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number" step="0.01" name="price" id=""
                                                            placeholder="{{ __('main.plan_price') }}" class="form-control"
                                                            value="{{ $row->price }}" required>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{ __('main.plan_type') }}
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <select name="frequency" id="" class="form-control"
                                                            required>
                                                            <option value="" class="d-none">{{ __('main.select') }}
                                                            </option>
                                                            <option value="1"
                                                                {{ $row->frequency == '1' ? 'selected' : '' }}>
                                                                {{ __('main.monthly') }}</option>
                                                            <option value="2"
                                                                {{ $row->frequency == '2' ? 'selected' : '' }}>
                                                                {{ __('main.yearly') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">{{ __('main.days') }}
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number" name="day" id=""
                                                            placeholder="{{ __('main.no_of_days') }}"
                                                            class="form-control" value="{{ $row->day }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group">
                                                        <label for=""
                                                            class="form-label">{{ __('main.digital_wallet') }}</label>
                                                        <select name="digital_wallet" id="" class="form-control"
                                                            required>
                                                            <option value="" class="d-none">{{ __('main.select') }}
                                                            </option>
                                                            <option value="1"
                                                                {{ $row->digital_wallet == '1' ? 'selected' : '' }}>
                                                                {{ __('main.yess') }}</option>
                                                            <option value="0"
                                                                {{ $row->digital_wallet == '0' ? 'selected' : '' }}>
                                                                {{ __('main.noo') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group">
                                                        <label for=""
                                                            class="form-label">{{ __('main.self_branding') }}</label>
                                                        <select name="self_branding" id="" class="form-control"
                                                            required>
                                                            <option value="" class="d-none">{{ __('main.select') }}
                                                            </option>
                                                            <option value="1"
                                                                {{ $row->self_branding == '1' ? 'selected' : '' }}>
                                                                {{ __('main.yess') }}</option>
                                                            <option value="0"
                                                                {{ $row->self_branding == '0' ? 'selected' : '' }}>
                                                                {{ __('main.noo') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group">
                                                        <label for=""
                                                            class="form-label">{{ __('main.analytics') }}</label>
                                                        <select name="analytics" id="" class="form-control"
                                                            required>
                                                            <option value="" class="d-none">{{ __('main.select') }}
                                                            </option>
                                                            <option value="1"
                                                                {{ $row->analytics == '1' ? 'selected' : '' }}>
                                                                {{ __('main.yess') }}</option>
                                                            <option value="0"
                                                                {{ $row->analytics == '0' ? 'selected' : '' }}>
                                                                {{ __('main.noo') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group">
                                                        <label for=""
                                                            class="form-label">{{ __('main.order_number') }}</label>
                                                        <input type="number" name="order_number" id=""
                                                            placeholder="{{ __('main.order_number') }}"
                                                            class="form-control" value="{{ $row->order_number }}">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group">
                                                        <label for=""
                                                            class="form-label">{{ __('main.status') }}</label>
                                                        <select name="status" id="" class="form-control">
                                                            <option value="1"
                                                                {{ $row->status == '1' ? 'selected' : '' }}>
                                                                {{ __('main.active') }}</option>
                                                            <option value="0"
                                                                {{ $row->status == '0' ? 'selected' : '' }}>
                                                                {{ __('main.deactive') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group" id="oldFeature">
                                                        <div class="row" id="plan_field">
                                                            @foreach ($features as $feature)
                                                                <div class="col-12 col-sm-4 externalField mb-3">
                                                                    <label for="" class="form-label">{{ __('main.feature') }} </label>
                                                                    <div class="input-group">
                                                                        <input type="text" name="feature_name[]" id="feature_name"
                                                                            value="{{ $feature->feature_name }}" class="form-control"
                                                                            placeholder="{{ __('main.feature') }}" required>
                                                                        <button type="button"
                                                                            class="removeOldFeature btn btn-danger btn-sm">
                                                                            <i class="fa fa-times"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        <div class="mt-1">
                                                            <button type="button"
                                                                class="addMoreFeature btn btn-xs btn-primary p-2"><i class="fa fa-plus"></i> {{ __('main.add_more_feature') }}</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- <div class="col-12 col-sm-4">
                                                    <div class="form-group" id="oldFeature">
                                                        @foreach ($features as $feature)
                                                            <div class="row d-flex externalField mb-3">
                                                                <div class="col-12">
                                                                    <label for=""
                                                                        class="form-label">{{ __('main.feature') }} </label>
                                                                    <input type="text" name="feature_name[]"
                                                                        id="feature_name"
                                                                        value="{{ $feature->feature_name }}"
                                                                        class="form-control"
                                                                        placeholder="{{ __('main.feature') }}" required>

                                                                        <button type="button"
                                                                        class="removeOldFeature btn rounded-0 border-0 btn-danger btn-sm py-0 px-2">
                                                                        <i class="fa fa-times"></i>
                                                                    </button>
                                                                </div>

                                                            </div>
                                                        @endforeach
                                                        <div class="text-right mt-1">
                                                            <button type="button"
                                                                class="addMoreFeature btn btn-xs btn-primary">{{ __('main.add_more_feature') }}</button>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                            </div>
                                            <div class="col-12">
                                                <div class="mt-4">
                                                    <button type="submit"
                                                        class="btn btn-primary">{{ __('main.update') }}</button>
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
               <div class="col-12 col-sm-4 externalField">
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

            $('#oldFeature').on('click', '.removeOldFeature', function() {
                $(this).closest('.externalField').remove();
            });
        });
    </script>
@endpush
