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
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <h3 class="card-title float-none" style="line-height: 36px;">{{ __('main.partner_edit') }}</h3>
                                    <a href="{{ route('admin.partner.index') }}" class="btn btn-primary btn-sm d-inline-block">{{ __('main.back') }}</a>
                                </div>
                            </div>
                            <div class="row pt-3 pb-4">
                                <div class="col-12">
                                    <form action="{{ route('admin.partner.update', $brand->id) }}" method="POST" enctype="multipart/form-data" class="p-4">
                                        @csrf
                                        <div class="row mb-3">
                                            <!-- Logo -->
                                            <div class="col-md-12 mb-2">
                                                <img src="{{getBrandLogo($brand->logo)}}" class="border rounded" alt="{{$brand->title}}" width="100" height="100">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="logo" class="form-label">{{__('main.logo')}} <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" id="logo" name="logo">
                                                    <label class="input-group-text" for="logo">Upload</label>
                                                </div>
                                            </div>
                                              <!-- Title -->
                                              <div class="col-md-6">
                                                <label for="title" class="form-label">{{__('main.title')}} <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="title" value="{{$brand->title}}" name="title" placeholder="{{__('main.title')}}" required>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <!-- Order ID -->
                                            <div class="col-md-6">
                                                <label for="order_id" class="form-label">{{__('main.order_number')}}</label>
                                                <input type="number" class="form-control" id="order_id" value="{{$brand->order_id}}" name="order_id" placeholder="{{__('main.order_number')}}">
                                            </div>
                                              <!-- Status -->
                                            <div class="col-md-6">
                                                <label for="status" class="form-label">{{__('main.status')}} <span class="text-danger">*</span></label>
                                                <select class="form-select form-control" id="status" name="status" required>
                                                    <option value="1" {{$brand->status == '1' ? 'selected' : ''}}>{{__('main.active')}}</option>
                                                    <option value="0" {{$brand->status == '0' ? 'selected' : ''}}>{{__('main.inactive')}}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Comment -->
                                        <div class="mb-3">
                                            <label for="comment" class="form-label">{{__('main.comment')}}</label>
                                            <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="{{__('main.comment')}}">{{$brand->comment}}</textarea>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-md">{{__('main.update')}}</button>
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
