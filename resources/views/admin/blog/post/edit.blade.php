@extends('admin.layouts.master')
@section('blogDropdown', 'menu-open')
@section('blog-post', 'active')
@php
    $row = $data['row'];
@endphp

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
    @if ($row->is_help_center_post == 0)
        <style>
            #help_centers_div {
                display: none;
            }
        </style>
    @endif
@endpush
{{-- @section('blogDropdown', 'menu-open')
@section('blockDropdownMenu', 'd-block')
@section('post_create', 'active') --}}
@section('title') {{ $data['title'] ?? '' }} @endsection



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
                                            <a href="{{ route('admin.blog-post.index') }}"
                                                class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-4">
                                <form action="{{ route('admin.blog-post.update', $row->id) }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="featured" class="form-lable">Featured Post</label>
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" name="is_feature_post" id="featured"
                                                        class="custom-control-input" value="1"
                                                        {{ $row->is_feature_post ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="featured">Yes</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="row">
                                                <div class="col-6">`
                                                    <div class="form-group">
                                                        <label for="featured"
                                                            class="form-lable">{{ __('main.is_help_center_post') }}</label>
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" name="is_help_center_post"
                                                                id="is_help_center_post" class="custom-control-input"
                                                                value="1"
                                                                {{ $row->is_help_center_post == 1 ? 'checked' : '' }}>
                                                            <label class="custom-control-label"
                                                                for="is_help_center_post">Yes</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group" id="help_centers_div">
                                                        <label for="category"
                                                            class="form-lable">{{ __('main.help_center') }} </label>
                                                        <select name="help_center_id" id="help_center_id"
                                                            class="form-control">
                                                            <option value="" class="d-none">--
                                                                {{ __('main.help_center') }} --</option>
                                                            @foreach ($data['help_center'] as $hc)
                                                                <option value="{{ $hc->id }}"
                                                                    {{ $row->help_center_id == $hc->id ? 'selected' : '' }}>
                                                                    {{ $hc->title }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="image" class="form-lable">Featured Image</label>
                                                <input type="file" name="image" id="image" class="form-control">
                                                @if ($row->image)
                                                    <img class="custom-img mt-2" src="{{ asset($row->image) }}"
                                                        alt="Paris" width="80" style="max-height: 80px">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="title" class="form-lable">Post Title</label>
                                                <input type="text" name="title" id="title"
                                                    value="{{ $row->title }}" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="title" class="form-lable">Tags <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="tags[]" id="tags"
                                                    value=" @if ($row->tags) @foreach (json_decode($row->tags, true) as $key => $value){{ $value }} @endforeach @endif "
                                                    class="form-control tags"data-role="tagsinput" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="category" class="form-lable">Category<span
                                                        class="text-danger">*</span></label>
                                                <select name="category_id" id="category_id" class="form-control" required>
                                                    <option value="" class="d-none">-- Select Category --</option>
                                                    @foreach ($data['bog_category'] as $category)
                                                        <option value="{{ $category->id }}"
                                                            {{ $row->category_id == $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="status" class="form-lable">Published Status</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="1" {{ $row->status == 1 ? 'selected' : '' }}>
                                                        Published</option>
                                                    <option value="0" {{ $row->status == 0 ? 'selected' : '' }}>
                                                        Unpublished</option>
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
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="status" class="form-lable">Description</label>
                                                <textarea name="details" id="summernote" class="summernote" cols="30" rows="5" class="form-control">{{ $row->description }}</textarea>
                                            </div>
                                        </div>
                                        <div class="hr-text col-lg-12">{{ __('main.meta_information') }}</div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="meta_title" class="form-lable">{{ __('main.meta_title') }}
                                                    <span class="text-danger">*</span> <span class="ml-2 text-info">(
                                                        {{ __('main.meta_title_hint') }} )</span>
                                                </label>
                                                <input type="text" name="meta_title" id="meta_title"
                                                    placeholder="{{ __('main.meta_title') }}" class="form-control"
                                                    value="{{ $row->meta_title }}" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="meta_keywords"
                                                    class="form-lable">{{ __('main.meta_keywords') }} <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="meta_keyword" id="meta_keyword"
                                                    placeholder="{{ __('main.meta_keywords') }}" class="form-control"
                                                    value="{{ $row->meta_keyword }}" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="meta_description"
                                                    class="form-lable">{{ __('main.meta_description') }}
                                                    <span class="text-danger">*</span><span class="ml-2 text-info">(
                                                        {{ __('main.meta_description_hint') }} )</span>
                                                </label>
                                                <textarea name="meta_description" cols="30" rows="5" id="{{ __('main.meta_description') }}"
                                                    class="form-control" placeholder="Meta Description">{{ $row->meta_description }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <button type="submit"
                                                    class="btn btn-primary">{{ __('main.update') }}</button>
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
    <script>
        $(document).on('change', '#is_help_center_post', function() {
            if ($(this).is(':checked')) {
                $('#help_centers_div').show(); // Show the div
            } else {
                $('#help_centers_div').hide(); // Hide the div
            }
        });
    </script>
@endpush
