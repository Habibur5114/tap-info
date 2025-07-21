@extends('admin.layouts.master')
@section('title') {{ $title ?? '' }} @endsection
@section('shop', 'menu-open')
@section('category', 'active')
@push('style')
    <style>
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
                                            <a href="{{ route('admin.product-category.index') }}"
                                                class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-4">
                                <form action="{{ route('admin.product-category.update', $category->id) }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="name" class="form-lable">{{ __('main.name') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="name" id="name"
                                                    value="{{ $category->name }}" class="form-control"
                                                    placeholder="{{ __('main.name') }}" required>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="icon" class="form-label">{{ __('main.icon') }}</label>
                                                <input type="text" name="icon" id="icon"
                                                    value="{{ $category->icon }}" class="form-control"
                                                    placeholder="fas fa-box">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="order_number"
                                                    class="form-label">{{ __('main.order_number') }}</label>
                                                <input type="number" name="order_number" id="order_number"
                                                    value="{{ $category->order_number }}" class="form-control"
                                                    placeholder="{{ __('main.order_number') }}" step=".01">
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="status"
                                                    class="form-lable">{{ __('main.published_status') }}<span
                                                        class="text-danger">*</span></label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="1"
                                                        {{ $category->status == '1' ? 'selected' : '' }}>
                                                        {{ __('main.published') }}</option>
                                                    <option value="0"
                                                        {{ $category->status == '0' ? 'selected' : '' }}>
                                                        {{ __('main.unpublished') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
                                            <div class="form-group">
                                                <label for="is_show_brand"
                                                    class="form-lable">{{ __('main.is_show_brand') }}<span
                                                        class="text-danger">*</span></label>
                                                <select name="is_show_brand" id="is_show_brand" class="form-control">
                                                    <option value="1"
                                                        {{ $category->is_show_brand == '1' ? 'selected' : '' }}>
                                                        {{ __('main.yes') }}</option>
                                                    <option value="0"
                                                        {{ $category->is_show_brand == '0' ? 'selected' : '' }}>
                                                        {{ __('main.no') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="image" class="form-lable">{{ __('main.image') }}<span
                                                        class="text-danger">*</span></label>
                                                <input type="file" name="image" class="form-control">
                                                <img src="{{ asset($category->image) }}" class="img-fluid mt-3"
                                                    width="100" height="100" alt="">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4">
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
@endpush
