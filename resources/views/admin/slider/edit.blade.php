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
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <h3 class="card-title float-none" style="line-height: 36px;">{{ __('main.slider_edit') }}</h3>
                                    <a href="{{ route('admin.slider.index') }}" class="btn btn-primary btn-sm d-inline-block">{{ __('main.back') }}</a>
                                </div>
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
                                            <div class="col-md-6 mb-2 d-none d-md-block">
                                                <img src="{{getBrandLogo($slider->thumbnail)}}" alt="" width="" class="img-fluid" style="max-height: 300px">
                                            </div>
                                            <!-- Logo -->
                                            <div class="col-md-6">
                                                <label for="video" class="form-label">{{__('main.slider_vedio')}}</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" id="logo" name="video">
                                                    <label class="input-group-text" for="video">{{__('main.upload')}}</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2 d-block d-md-none">
                                                <img src="{{getBrandLogo($slider->thumbnail)}}" alt="" width="" class="img-fluid" style="max-height: 300px">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="thumbnail" class="form-label">{{__('main.thumbnail')}}</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" id="logo" name="thumbnail">
                                                    <label class="input-group-text" for="thumbnail">{{__('main.upload')}}</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                             <!-- Title -->
                                             <div class="col-md-4">
                                                <label for="title" class="form-label">{{__('main.title')}} <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="title" value="{{$slider->title}}" name="title" placeholder="{{__('main.title')}}" required>
                                            </div>
                                            <!-- Order ID -->
                                            <div class="col-md-4">
                                                <label for="order_id" class="form-label">{{__('main.order_number')}}</label>
                                                <input type="number" class="form-control" id="order_id" name="order_id" value="{{$slider->order_id}}" placeholder="{{__('main.order_number')}}">
                                            </div>
                                              <!-- Status -->
                                            <div class="col-md-4">
                                                <label for="status" class="form-label">{{__('main.status')}} <span class="text-danger">*</span></label>
                                                <select class="form-select form-control" id="status" name="status" required>
                                                    <option value="1" {{$slider->status == '1' ? 'selected' : ''}} >{{__('main.active')}}</option>
                                                    <option value="0" {{$slider->status == '0' ? 'selected' : ''}} >{{__('main.inactive')}}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-md">{{__('main.upload')}}</button>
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
