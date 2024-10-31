@extends('admin.layouts.master')
@section('faqDropdown', 'menu-open')
@section('faq', 'active')
@section('title') {{ $data['title'] ?? 'Faq Create' }} @endsection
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
                                    <h3 class="card-title"> {{ $data['title'] ?? 'Faq Create' }}</h3>
                                </div>
                                <div class="col-6">
                                    <div class="float-right">
                                        <a href="{{ route('admin.faq.index') }}" class="btn btn-primary btn-sm">{{__('main.back')}}</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body table-responsive p-4">
                            <form action="{{ route('admin.faq.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row d-flex justify-content-center">
                                    <div class="col-lg-8">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="title" class="form-lable">{{__('main.question')}} <span class="text-danger">*</span></label>
                                                    <input type="text" name="title" id="title" class="form-control"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="summernote" class="form-lable">{{__('main.answer')}} <span class="text-danger">*</span></label>
                                                    <textarea name="body" id="summernote" cols="30" rows="5"
                                                        class="form-control" required style="height: 150px !important;"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="category_id" class="form-lable">{{__('main.category')}} <span class="text-danger">*</span></label>
                                                    <select name="category_id" id="category_id"  class="form-control" required>
                                                        <option value="" class="d-none"> {{__('main.select_category')}}</option>
                                                        @foreach ($data['categories'] as $item)
                                                        <option value="{{$item->id}}">{{$item->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="status" class="form-lable">{{__('main.status')}}</label>
                                                    <select name="status" id="status"  class="form-control">
                                                        <option value="1">{{__('main.active')}}</option>
                                                        <option value="0">{{__('main.inactive')}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="">
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-primary">{{__('main.save')}}</button>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="hr-text col-lg-12">Information in English</div> --}}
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
