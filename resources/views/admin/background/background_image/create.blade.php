@extends('admin.layouts.master')
@push('style')
@endpush
@section('backgroundDropdown', 'menu-open')
@section('background-image', 'active')
@section('title') {{ $data['title'] ?? '' }} @endsection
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
                                        <h3 class="card-title">{{ __('main.background_image') }}</h3>
                                    </div>
                                    <div class="">
                                        <a href="{{ route('admin.background-image.index') }}" class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="row  py-lg-5 d-flex justify-content-center">
                                <div class="col-xl-7">
                                    <form action="{{route('admin.background-image.store')}}" method="POST" enctype="multipart/form-data" class="p-4">
                                        @csrf
                                        <div class="row mb-3">
                                            <!-- Logo -->
                                            <div class="col-12 mb-3">
                                                <label for="image"
                                                    class="form-label">{{ __('main.background_image') }}<span
                                                        class="text-danger">* (recommended size: 1920x1080)</span></label>
                                                <div class="input-group">
                                                    <input type="file" name="logo" required class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="category_id" class="form-label">{{ __('main.category_name') }}
                                                    <span class="text-danger">*</span></label>
                                                <select class="form-select form-control" id="category_id" name="category_id"
                                                    required>
                                                    <option value="">{{ __('main.select_category') }}</option>
                                                    @foreach ($data['categories'] as $category)
                                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="status" class="form-label">{{ __('main.status') }} <span
                                                        class="text-danger">*</span></label>
                                                <select class="form-select form-control" id="status" name="status"
                                                    required>
                                                    <option value="1">{{ __('main.published') }}</option>
                                                    <option value="0">{{ __('main.unpublished') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Submit Button -->
                                        <div class="d-grid">
                                            <button type="submit"
                                                class="btn btn-primary">{{ __('main.save') }}</button>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
