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
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title" style="line-height: 36px;">{{ __('main.background_image') }}</h3>
                                <a href="{{ route('admin.background-image.index') }}"
                                    class="btn bg-primary btn-sm float-right d-flex align-items-center justify-content-center">{{ __('main.back') }}</a>
                            </div>
                            <div class="row pt-3 pb-4">
                                <div class="col-12">
                                    <form action="{{route('admin.background-image.store')}}" method="POST" enctype="multipart/form-data" class="p-4">
                                        @csrf
                                        <div class="row mb-3">
                                            <!-- Logo -->
                                            <div class="col-md-6">
                                                <label for="image"
                                                    class="form-label">{{ __('main.background_image') }}<span
                                                        class="text-danger">* (recommended size: 1920x1080)</span></label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" id="logo"
                                                        name="image" required>
                                                    <label class="input-group-text"
                                                        for="image">{{ __('main.upload') }}</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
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

                                            <div class="col-md-6 mt-3">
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
