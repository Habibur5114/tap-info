@extends('admin.layouts.master')
@section('blogDropdown', 'menu-open')
@section('blog-post', 'active')
@section('title') {{ $data['title'] ?? '' }} @endsection

@push('style')
    <style>
        td {
            width: 0;
        }
    </style>
@endpush

@php
    $row = $data['row'];
@endphp

@section('content')
    <div class="content-wrapper >
        <div class="content">
            <div class="container-fluid  mt-3">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card p-0 border-0">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h3 class="card-title"> {{ __('main.blog_view') }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            <a href="{{ route('admin.blog-post.index') }}"
                                                class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="">
                                <div class="card-body pb-0">

                                    <!-- Featured Image -->
                                    @if (isset($row->image))
                                        <div class="post-image text-center mb-4">
                                            <div class="col-md-12">
                                                <img src="{{ asset($row->image) }}" alt="Featured Image"
                                                    class="img-fluid rounded" style="width:400px; ">
                                            </div>
                                        </div>
                                    @endif


                                    <!-- Post Title -->
                                    <div class="post-title mb-3">
                                        <h2 class="font-weight-bold">{{ $row->title }}</h2>
                                    </div>

                                    <!-- Category -->
                                    <div class="post-category mb-3">
                                        <span class="badge badge-primary">{{ $row->category->name }}</span>
                                    </div>

                                    <!-- Description -->
                                   <div class="post-description mt-4" style="text-align: justify;">
                                      <div>{!! $row->description !!}</div>
                                   </div>

                                    <!-- Tags -->
                                    @if (isset($tags))
                                        <div class="post-tags mb-3">
                                            <strong>Tags: </strong>
                                            @php
                                                $tags = json_decode($row->tags, true);
                                            @endphp
                                            @foreach ($tags as $tag)
                                                <span class="badge badge-info">{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- <div class="post-featured mb-3">
                                        <strong>Featured Post: </strong>
                                        @if ($row->is_featured == 1)
                                            <span class="badge badge-success">Yes</span>
                                        @else
                                            <span class="badge badge-danger">No</span>
                                        @endif
                                    </div>

                                    <div class="post-status mb-3">
                                        <strong>Published Status: </strong>
                                        @if ($row->status == 1)
                                            <span class="badge badge-success">Published</span>
                                        @else
                                            <span class="badge badge-danger">Unpublished</span>
                                        @endif
                                    </div> --}}

                                    <!-- Date -->
                                    <div class="post-date mb-3">
                                        <strong>{{ __('main.date') }}: </strong>
                                        {{ date('d M Y', strtotime($row->created_at)) }}
                                    </div>


                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
