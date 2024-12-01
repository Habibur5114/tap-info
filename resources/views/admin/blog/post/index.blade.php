@extends('admin.layouts.master')
@section('blogDropdown', 'menu-open')
@section('blog-post', 'active')

@section('title') {{ $data['title'] ?? '' }} @endsection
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
                                        <h3 class="card-title">Manage {{ $data['title'] ?? '' }} </h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            @if (Auth::user()->can('admin.blog-post.index'))
                                                <a href="{{ route('admin.blog-post.create') }}"
                                                    class="btn btn-primary btn-sm">Add
                                                    New</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">SL</th>
                                            <th width="15%">Featured Image</th>
                                            <th width="25%">Post Title</th>
                                            <th width="15%">Category</th>
                                            <th width="10%">Date</th>
                                            <th width="10%">Feature Post</th>
                                            <th width="10%">Published Status</th>
                                            <th width="10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data['rows']) && count($data['rows']) > 0)
                                            @foreach ($data['rows'] as $key => $row)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td><img class="img-thumbnail zoomable-image"
                                                            src="{{ asset($row->image) }}" width="80"
                                                            style="max-height: 80px" alt="No Image"></td>
                                                    <td>{{ $row->title }}</td>
                                                    <td>{{ $row->category?->name }}
                                                        @if($row->is_help_center_post ==1)
                                                        <br>
                                                        - {{ $row->rHelpCenter->title ?? '' }}

                                                        @endif
                                                    </td>
                                                    <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>
                                                    <td>
                                                        @if ($row->is_feature_post == 1)
                                                            <span class="text-success">Yes</span>
                                                        @else
                                                            <span class="text-danger">No</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($row->status == 1)
                                                            <span class="text-success">Published</span>
                                                        @else
                                                            <span class="text-danger">Unpublished</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                                type="button" data-toggle="dropdown" aria-expanded="false">
                                                                {{ __('main.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                @if (Auth::user()->can('admin.blog-post.index'))
                                                                    <a href="{{ route('admin.blog-post.view', $row->id) }}"
                                                                        class="dropdown-item">
                                                                        <i class="fa-solid fa-eye"></i> View
                                                                    </a>
                                                                @endif

                                                                @if (Auth::user()->can('admin.blog-post.index'))
                                                                    <a href="{{ route('admin.blog-post.edit', $row->id) }}"
                                                                        class="dropdown-item">
                                                                        <i class="fa-regular fa-pen-to-square"></i> Edit
                                                                    </a>
                                                                @endif

                                                                @if($row->delete_permission == 1)
                                                                    @if (Auth::user()->can('admin.blog-post.index'))
                                                                        <a href="{{ route('admin.blog-post.delete', $row->id) }}"
                                                                            id="deleteData" class="dropdown-item">
                                                                            <i class="fa-solid fa-trash-can"></i> Delete
                                                                        </a>
                                                                    @endif
                                                                @endif

                                                            </div>
                                                        </div>








                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Transition effect for smooth scaling */
        .zoomable-image {
            transition: transform 0.3s ease-in-out;
        }

        /* Enlarged state */
        .zoomable-image.enlarged {
            transform: scale(2);
            /* Adjust the scale factor as needed */
            z-index: 1000;
            /* Bring the image to the front */
            position: relative;
            /* Ensures proper positioning */
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.zoomable-image').forEach(function(image) {
                image.addEventListener('click', function() {
                    this.classList.toggle('enlarged');
                });
            });
        });
    </script>
@endsection
