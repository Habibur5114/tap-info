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
                                    <h3 class="card-title float-none" style="line-height: 36px;">{{ __('main.create_partners') }}</h3>
                                    <a href="{{ route('admin.partner.index') }}" class="btn bg-primary d-inline-block">{{ __('main.back') }}</a>
                                </div>
                            </div>
                            <div class="row pb-4">
                                <div class="col-12">
                                    <form action="{{ route('admin.partner.store') }}" method="POST" enctype="multipart/form-data" class="p-4">
                                        @csrf
                                        <div class="row mb-3">
                                            <!-- Logo -->
                                            <div class="col-md-6">
                                                <label for="logo" class="form-label">{{__('main.logo')}} <span class="text-danger">*</span>(850X400 px is perfect)</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" id="logo" name="logo" required>
                                                    <label class="input-group-text" for="logo">{{__('main.upload')}}</label>
                                                </div>
                                            </div>
                                              <!-- Title -->
                                              <div class="col-md-6">
                                                <label for="title" class="form-label">{{__('main.title')}} <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="title" value="{{old('title')}}" name="title" placeholder="{{__('main.title')}}" required>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <!-- Order ID -->
                                            <div class="col-md-6">
                                                <label for="order_id" class="form-label">{{__('main.order_number')}}</label>
                                                <input type="number" class="form-control" id="order_id" value="{{old('order_id')}}" name="order_id" placeholder="{{__('main.order_number')}}">
                                            </div>
                                              <!-- Status -->
                                            <div class="col-md-6">
                                                <label for="status" class="form-label">{{__('main.status')}} <span class="text-danger">*</span></label>
                                                <select class="form-select form-control" id="status" name="status" required>
                                                    <option value="1">{{__('main.active')}}</option>
                                                    <option value="0">{{__('main.inactive')}}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Comment -->
                                        <div class="mb-3">
                                            <label for="comment" class="form-label">{{__('main.comment')}}</label>
                                            <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="{{__('main.comment')}}">{{old('comment')}}</textarea>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-md">{{__('main.save')}}</button>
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
