@extends('admin.layouts.master')
@section('brand', 'active')

@section('title')
    {{ $title ?? 'Page Header' }}
@endsection
@section('style')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single {
        height: 38px !important;
    }
</style>
@endsection
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        {{-- <h1 class="m-0">{{ $title ?? 'Page Header' }}</h1> --}}
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title" style="line-height: 36px;">{{ __('Partners Edit') }}</h3>
                                <a href="{{ route('admin.brand.index') }}"
                                    class="btn bg-primary float-right d-flex align-items-center justify-content-center"><i
                                        class="fas fa-arrow-left"></i>&nbsp;{{ __('back') }}</a>
                            </div>
                            <div class="row pt-3 pb-4">
                                <div class="col-12">
                                    <form action="{{ route('admin.brand.update', $brand->id) }}" method="POST" enctype="multipart/form-data" class="p-4">
                                        @csrf
                                        <div class="row mb-3">
                                            <!-- Logo -->
                                            <div class="col-md-12 mb-2">
                                                <img src="{{getBrandLogo($brand->logo)}}" class="border rounded" alt="{{$brand->title}}" width="100" height="100">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="logo" class="form-label">Logo <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" id="logo" name="logo">
                                                    <label class="input-group-text" for="logo">Upload</label>
                                                </div>
                                            </div>
                                              <!-- Title -->
                                              <div class="col-md-6">
                                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="title" value="{{$brand->title}}" name="title" placeholder="Enter brand title" required>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <!-- Order ID -->
                                            <div class="col-md-6">
                                                <label for="order_id" class="form-label">Order ID</label>
                                                <input type="number" class="form-control" id="order_id" value="{{$brand->order_id}}" name="order_id" placeholder="Enter order ID">
                                            </div>
                                              <!-- Status -->
                                            <div class="col-md-6">
                                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                                <select class="form-select form-control" id="status" name="status" required>
                                                    <option value="1" {{$brand->status == '1' ? 'selected' : ''}}>Active</option>
                                                    <option value="0" {{$brand->status == '0' ? 'selected' : ''}}>Inactive</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Comment -->
                                        <div class="mb-3">
                                            <label for="comment" class="form-label">Comment</label>
                                            <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Add a comment">{{$brand->comment}}</textarea>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-md">Submit</button>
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



    @section('script')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.js-example-basic-single').select2();
            });
        </script>
    @endsection
