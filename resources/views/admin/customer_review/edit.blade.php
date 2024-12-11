@extends('admin.layouts.master')

@section('testimonial', 'active')
@section('title') {{ $title ?? '' }} @endsection

@push('style')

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
                                    <h3 class="card-title">{{__('main.review_edit')}}</h3>
                                </div>
                                <div class="col-6">
                                    <div class="float-right">

                                        <a href="{{ route('admin.customer-review.index') }}"  class="btn btn-primary btn-gradient btn-sm">{{__('main.back')}}</a>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body table-responsive p-4">
                            <form action="{{ route('admin.customer-review.update', $testimonial->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="platform" class="form-lable">{{__('main.platform')}}<span class="text-danger">*</span></label>
                                            <input type="text" name="platform" id="name" placeholder="{{__('main.platform')}}" class="form-control"
                                                required value="{{ $testimonial->platform }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="order_id" class="form-label">{{__('main.order_number')}}</label>
                                            <input type="number" name="order_id" id="order_id" value="{{ $testimonial->order_id }}" class="form-control"
                                                placeholder="{{__('main.order_number')}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="status" class="form-label">{{__('main.status')}}</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="1" {{ $testimonial->status == '1' ? 'selected' : '' }}>{{__('main.published')}}</option>
                                                <option value="0" {{ $testimonial->status == '0' ? 'selected' : '' }}>{{__('main.unpublished')}}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="body" class="form-lable">{{__('main.message')}}</label>
                                            <textarea name="body" id="body" class="form-control" placeholder="{{__('main.message')}}">{{ $testimonial->body }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">{{__('main.update')}}</button>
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



