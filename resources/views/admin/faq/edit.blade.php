@extends('admin.layouts.master')
@section('faqDropdown', 'menu-open')
@section('faq', 'active')
@section('title') {{ $data['title'] ?? 'Faq Edit' }} @endsection
@push('style')
{{-- <style>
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
    .hr-text:after, .hr-text:before {
        flex: 1 1 auto;
        height: 1px;
        background-color: #dce1e7;
    }
    .hr-text:after {
        content: "";
        margin-left: .5rem;
    }
</style> --}}
@endpush
@php
    $row = $data['row'];
    $categories = $data['categories'];
@endphp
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
                                        <h3 class="card-title">{{ $data['title'] ?? 'Faq Edit' }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            <a href="{{ route('admin.faq.index') }}" class="btn btn-primary btn-sm">{{__('main.back')}}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive p-4">
                                <form action="{{ route('admin.faq.update', $row->id) }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-lg-8">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="title" class="form-lable">{{__('main.question')}} <span class="text-danger">*</span></label>
                                                        <input type="text" name="title" id="title"
                                                            value="{{ $row->title }}" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="summernote" class="form-lable">{{__('main.answer')}} <span class="text-danger">*</span></label>
                                                        <textarea name="body" class="form-control" style="height: 150px !important;">{{ $row->body }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="category_id" class="form-lable">{{__('main.category')}}</label>
                                                        <select name="category_id" id="category_id"  class="form-control" required>
                                                            <option value="" class="d-none"> {{__('main.select_category')}}</option>
                                                            @foreach ($data['categories'] as $item)
                                                            <option value="{{$item->id}}" {{$row->category_id == $item->id ? 'selected' : ''}}>{{$item->name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="status" class="form-lable">{{__('main.order_number')}}</label>
                                                        <select name="status" id="status" class="form-control">
                                                            <option value="1" {{ $row->status == '1' ? 'selected' : '' }}>{{__('main.active')}}</option>
                                                            <option value="0" {{ $row->status == '0' ? 'selected' : '' }}>{{__('main.inactive')}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="order_id" class="form-lable">{{__('main.order_number')}}</label>
                                                        <input type="text" name="order_id" id="order_id"
                                                            value="{{ $row->order_id }}" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="">
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-primary">{{__('main.update')}}</button>
                                                </div>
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
