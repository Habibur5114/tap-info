@extends('admin.layouts.master')
@section('title') {{ $title ?? '' }} @endsection
@section('shop', 'menu-open')
@section('product', 'active')
@push('style')
    <style>
        .hr-text {
            display: flex;
            align-items: center;
            margin: 2rem 0;
            font-size: .825rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            line-height: 1rem;
            color: #6c7a91;
            height: 1px;
        }

        .hr-text:before {
            content: "";
            margin-right: .5rem;
        }

        .hr-text:after,
        .hr-text:before {
            flex: 1 1 auto;
            height: 1px;
            background-color: #dce1e7;
        }

        .hr-text:after {
            content: "";
            margin-left: .5rem;
        }

        .input-group .input-group-text {
            border-top-right-radius: 0px;
            border-bottom-right-radius: 0px;
        }

        /* .input-group .form-control {
                    border-top-left-radius: 0;
                    border-bottom-left-radius: 0;
                } */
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
                                            <a href="{{ route('admin.product.index') }}"
                                                class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-4">
                                <form action="{{ route('admin.product.store') }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="name" class="form-lable">{{ __('main.name') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="name" id="name"
                                                    value="{{ old('name') }}" class="form-control"
                                                    placeholder="{{ __('main.name') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="product_cat_id"
                                                    class="form-lable">{{ __('main.products_category') }}<span
                                                        class="text-danger">*</span></label>
                                                <select name="product_cat_id" id="product_cat_id" class="form-control"
                                                    required>
                                                    <option value="" class="d-none">{{ __('main.select_category') }}
                                                    </option>
                                                    @foreach ($categories as $item)
                                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        {{-- <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="code" class="form-lable">{{__('main.code')}} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="code" id="code"
                                                    value="{{ old('code') }}" class="form-control"
                                                    placeholder="{{__('main.code')}}" required>
                                            </div>
                                        </div> --}}
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="price" class="form-label">{{ __('main.price') }} <span
                                                        class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">{{ getCurrencySymbol() }}</span>
                                                    <input type="number" name="price" id="price"
                                                        value="{{ old('price') }}" class="form-control"
                                                        placeholder="{{ __('main.price_placeholder') }}" step=".01"
                                                        required>
                                                </div>
                                                {{-- <input type="number" name="price" id="price"
                                                       value="{{ old('price') }}" class="form-control"
                                                       placeholder="{{__('main.price_placeholder')}}" step=".01" required> --}}
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="order_id"
                                                    class="form-label">{{ __('main.order_number') }}</label>
                                                <input type="number" name="order_id" id="order_id"
                                                    value="{{ old('order_id') }}" class="form-control"
                                                    placeholder="{{ __('main.order_number') }}" step=".01">
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="status"
                                                    class="form-lable">{{ __('main.published_status') }}</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="1">{{ __('main.published') }}</option>
                                                    <option value="0">{{ __('main.unpublished') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="description"
                                                    class="form-lable">{{ __('main.description') }}</label>
                                                <textarea name="description" id="summernote" cols="30" rows="5" class="form-control summernote">{{ old('description') }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group mb-0">
                                                <button type="submit"
                                                    class="btn btn-primary">{{ __('main.save') }}</button>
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
@endpush
