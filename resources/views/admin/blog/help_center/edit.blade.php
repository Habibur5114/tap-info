@extends('admin.layouts.master')
@section('blogDropdown', 'menu-open')
@section('help-center', 'active')
@push('style')
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
    <style>
        .custom-img {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
            width: 100px;
            height: 90px;
        }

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

        .hr-text:after,
        .hr-text:before {
            flex: 1 1 auto;
            height: 1px;
            background-color: #dce1e7;
        }

        .hr-text:after {
            content: "";
            margin-left: .5rem;
        }
    </style>
@endpush
{{-- @section('blogDropdown', 'menu-open')
@section('blockDropdownMenu', 'd-block')
@section('post_create', 'active') --}}
@section('title') {{ $data['title'] ?? '' }} @endsection

@php
    $row = $data['row'];
@endphp

@section('content')
    <div class="content-wrapper">


        <div class="content">
            <div class="container-fluid  mt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h3 class="card-title"> {{ $data['title'] ?? '' }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            <a href="{{ route('admin.help-center.index') }}"
                                                class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-4">
                                <form action="{{ route('admin.help-center.update', $row->id) }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="logo" class="form-lable">{{ __('main.logo') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="file" name="logo" id="logo" class="form-control">
                                                @if ($row->logo)
                                                    <img class="custom-img mt-2" src="{{ asset($row->logo) }}"
                                                        alt="Paris"style="height: 100px">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="banner_image" class="form-lable">{{ __('main.banner_image') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="file" name="banner_image" id="banner_image" class="form-control">
                                                @if ($row->banner_image)
                                                    <img class="custom-img mt-2" src="{{ asset($row->banner_image) }}"
                                                        alt="" style="height: 100px">
                                                @endif
                                            </div>
                                        </div>


                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="title" class="form-lable">{{ __('main.title') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="title" id="title"
                                                    value="{{ $row->title }}" class="form-control"
                                                    placeholder="{{ __('main.title') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="title" class="form-lable">{{ __('main.order_number') }}
                                                    <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" name="order_id" id="order_id"
                                                    value="{{ $row->order_id }}" class="form-control"
                                                    placeholder="{{ __('main.order_number') }}" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="status" class="form-lable">{{ __('main.status') }}</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="1" {{ $row->status == 1 ? 'selected' : '' }}>
                                                        {{ __('main.active') }}</option>
                                                    <option value="0" {{ $row->status == 0 ? 'selected' : '' }}>
                                                        {{ __('main.inactive') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="status"
                                                    class="form-lable">{{ __('main.short_description') }}<span
                                                        class="text-danger">*</span></label>
                                                <textarea name="short_description" class="form-control" required>{{ $row->short_description }}</textarea>
                                            </div>
                                        </div>


                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group mb-0">
                                            <button type="submit" class="btn btn-primary">{{ __('main.update') }}</button>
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
    <script src="{{ asset('assets/js/tagify.js') }}"></script>
    <script src="{{ asset('assets/js/tagify.polyfills.min.js') }}"></script>
    <script>
        var input = document.querySelector('.tags');
        // initialize Tagify on the above input node reference
        var tagify = new Tagify(input, {
            originalInputValueFormat: valuesArr => valuesArr.map(item => item.value).join(',')
        })
    </script>
@endpush
