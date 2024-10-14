@extends('admin.layouts.master')
@section('slider', 'active')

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
                                <h3 class="card-title" style="line-height: 36px;">{{ __('Slider Edit') }}</h3>
                                <a href="{{ route('admin.slider.index') }}"
                                    class="btn bg-primary float-right d-flex align-items-center justify-content-center"><i
                                        class="fas fa-arrow-left"></i>&nbsp;{{ __('back') }}</a>
                            </div>
                            <div class="row pt-3 pb-4">
                                <div class="col-12">
                                    <form action="{{ route('admin.slider.update', $slider->id) }}" method="POST" enctype="multipart/form-data" class="p-4">
                                        @csrf
                                        <div class="row mb-3">
                                            <div class="col-md-6 mb-2">
                                                <video controls width="300">
                                                    <source src="{{asset($slider->video)}}" type="video/mp4">
                                                </video>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <img src="{{getBrandLogo($slider->thumbnail)}}" alt="" width="100">
                                            </div>
                                            <!-- Logo -->
                                            <div class="col-md-6">
                                                <label for="video" class="form-label">Slider Vedio</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" id="logo" name="video">
                                                    <label class="input-group-text" for="video">Upload</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="thumbnail" class="form-label">Slider Thumbnail</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" id="logo" name="thumbnail">
                                                    <label class="input-group-text" for="thumbnail">Upload</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                             <!-- Title -->
                                             <div class="col-md-4">
                                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="title" value="{{$slider->title}}" name="title" placeholder="Enter brand title" required>
                                            </div>
                                            <!-- Order ID -->
                                            <div class="col-md-4">
                                                <label for="order_id" class="form-label">Order ID</label>
                                                <input type="number" class="form-control" id="order_id" name="order_id" value="{{$slider->order_id}}" placeholder="Enter order ID">
                                            </div>
                                              <!-- Status -->
                                            <div class="col-md-4">
                                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                                <select class="form-select form-control" id="status" name="status" required>
                                                    <option value="1" {{$slider->status == '1' ? 'selected' : ''}} >Active</option>
                                                    <option value="0" {{$slider->status == '0' ? 'selected' : ''}} >Inactive</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-md">Update</button>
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
