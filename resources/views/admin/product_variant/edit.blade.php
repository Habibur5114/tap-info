@extends('admin.layouts.master')
@section('title') {{ $title ?? '' }} @endsection
@section('shop', 'menu-open')
@section('product', 'active')
@push('style')
    <style>
        .input-group .input-group-text {
            border-top-right-radius: 0px;
            border-bottom-right-radius: 0px;
        }

        .form-control-color {
            border: none;
            padding: 0;
            width: 86px;
            height: 42px;
            border-radius: 4px;
            cursor: pointer;
            background-color: transparent;
        }

        /* .input-group {
                display: flex;
                align-items: center;
            } */

        input[type="color"]::-webkit-color-swatch {
            border: none;
            border-radius: 4px;
        }

        input[type="color"]::-webkit-color-swatch-wrapper {
            padding: 0;
            border-radius: 4px;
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
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h3 class="card-title"> {{ $title ?? '' }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            <a href="{{ route('admin.product-variant.index', $variant->product_id) }}"
                                                class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive p-4">
                                <form action="{{ route('admin.product-variant.update', $variant->id) }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="name" class="form-lable">{{ __('main.name') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="name" id="name"
                                                    value="{{ $variant->name }}" class="form-control"
                                                    placeholder="{{ __('main.name') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="stock_qty" class="form-label">{{ __('main.extra_price') }} <span
                                                        class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">{{ getCurrencySymbol() }}</span>
                                                    <input type="number" name="extra_price" id="extra_price"
                                                        value="{{ $variant->extra_price }}" class="form-control"
                                                        placeholder="{{ __('main.price') }}" step=".01" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="stock_qty" class="form-label">{{ __('main.stock_qty') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" name="stock_qty" id="stock_qty"
                                                    value="{{ $variant->stock_qty }}" class="form-control"
                                                    placeholder="{{ __('main.stock_qty') }}" step=".1" required>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="order_id"
                                                    class="form-label">{{ __('main.order_number') }}</label>
                                                <input type="number" name="order_id" id="order_id"
                                                    value="{{ $variant->order_id }}" class="form-control"
                                                    placeholder="{{ __('main.order_number') }}" step=".01">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="status"
                                                    class="form-lable">{{ __('main.published_status') }}</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="1" {{ $variant->status == '1' ? 'selected' : '' }}>
                                                        {{ __('main.published') }}</option>
                                                    <option value="0" {{ $variant->status == '0' ? 'selected' : '' }}>
                                                        {{ __('main.unpublished') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="color_code" class="form-label">{{ __('main.color_code') }}<span
                                                        class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="color" name="color_code" id="color_code"
                                                        value="{{ $variant->color_code }}"
                                                        class="input-group-text form-control-color" required>
                                                    <input type="text" name="color_code_text" id="color_code_text"
                                                        value="{{ $variant->color_code }}" class="form-control"
                                                        placeholder="{{ __('main.color_code') }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="image" class="form-lable">{{ __('main.image') }}<span
                                                        class="text-danger" style="font-size: 12px"> * (Recommended size : 600x500)</span></label>
                                                <input type="file" name="image" class="form-control">

                                                <img src="{{ asset($variant->image) }}" alt="" height="200"
                                                    width="200" class="img-fluid mt-3">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group mb-0">
                                                <button type="submit"
                                                    class="btn btn-primary">{{ __('main.update') }}</button>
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
            $('#color_code').on('input', function() {
                $('#color_code_text').val($(this).val());
            });
        });
    </script>
@endpush
