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
<div class="content-wrapper">


    <div class="content">
        <div class="container-fluid  mt-3">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h3 class="card-title"> View Post</h3>
                                </div>
                                <div class="col-6">
                                    <div class="float-right">
                                        <a href="{{ route('admin.blog-post.index') }}" class="btn btn-primary btn-sm">Back</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body table-responsive p-4">
                            <table class="table">
                                <tr>
                                    <td>Featured Image</td>
                                    <td><img src="{{ asset($row->image) }}" width="100" alt=""></td>
                                </tr>
                                <tr>
                                    <td>Post Title</td>
                                    <td>{{ $row->title }}</td>
                                </tr>
                                <tr>
                                    <td>Category</td>
                                    <td>{{ $row->category->name }}</td>
                                </tr>
                                @if (isset($tags))
                                <tr>
                                    <td>Tags</td>
                                    <td>
                                        @php
                                            $tags = json_decode($row->tags, true);
                                        @endphp
                                         @foreach ($tags as $tag)
                                         {{$tag}}
                                         @endforeach
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td>Feature Post</td>
                                    <td>
                                        @if($row->is_featured == 1)
                                            <span class="badge badge-success">Yes</span>
                                        @else
                                        <span class="badge badge-danger">No</span>
                                        @endif

                                    </td>
                                </tr>
                                <tr>
                                    <td>Publihed Status</td>
                                    <td>
                                        @if($row->status == 1)
                                            <span class="badge badge-success">Published</span>
                                        @else
                                        <span class="badge badge-danger">Unpublished</span>
                                        @endif

                                    </td>
                                </tr>
                                <tr>
                                    <td>Date</td>
                                    <td>{{ date('d M Y',strtotime($row->created_at)) }}</td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td>{!! $row->description !!}</td>
                                </tr>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
