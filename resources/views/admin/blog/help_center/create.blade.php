@extends('admin.layouts.master')
@section('title') {{ $data['title'] ?? '' }} @endsection
@section('blogDropdown', 'menu-open')
@section('help-center', 'active')
@push('style')
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
    <style>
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
                                        <h3 class="card-title"> {{ $data['title'] ?? '' }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            <a href="{{ route('admin.help-center.index') }}"
                                                class="btn btn-primary btn-sm">Back</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-4">
                                <form action="{{ route('admin.help-center.store') }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="featured"
                                                    class="form-lable">{{ __('main.featured_post') }}</label>
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" name="is_feature_post" id="featured"
                                                        class="custom-control-input" value="1">
                                                    <label class="custom-control-label" for="featured">Yes</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="logo" class="form-lable">{{ __('main.logo') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="file" name="logo" id="logo" class="form-control"
                                                    required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="title" class="form-lable">{{ __('main.title') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="title" id="title"
                                                    value="{{ old('title') }}" class="form-control"
                                                    placeholder="{{ __('main.title') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="title" class="form-lable">{{ __('main.order_number') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" name="order_id" id="order_id"
                                                    value="{{ old('order_id') }}" class="form-control"
                                                    placeholder="{{ __('main.order_number') }}" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="status" class="form-lable">{{ __('main.status') }}</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="1">{{ __('main.active') }}</option>
                                                    <option value="0">{{ __('main.inactive') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="status"
                                                    class="form-lable">{{ __('main.short_description') }}<span
                                                        class="text-danger">*</span></label>
                                                <textarea name="short_description" class="form-control" required>{{ old('short_description') }}</textarea>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <button type="submit"
                                                    class="btn btn-primary">{{ __('main.save') }}</button>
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
