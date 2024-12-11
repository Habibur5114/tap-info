@extends('admin.layouts.master')
@push('style')
@endpush
@section('blogDropdown', 'menu-open')
@section('blog-category', 'active')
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
                                            @if (Auth::user()->can('admin.blog-category.create'))
                                                <a href="javascript:void(0)" data-toggle="modal"
                                                    data-target="#addCategoryModal" class="btn btn-primary btn-sm">Add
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
                                            <th width="15%">Category Name</th>
                                            <th width="15%">Order Number</th>
                                            <th width="15%">Published Status</th>
                                            <th width="5%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data['rows']) && count($data['rows']) > 0)
                                            @foreach ($data['rows'] as $key => $row)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $row->name }}</td>
                                                    <td> <span class="pl-2">{{ $row->order_number }}</span></td>
                                                    <td>
                                                        @if ($row->status == 1)
                                                            <span class="text-success pl-2">Published</span>
                                                        @else
                                                            <span class="text-danger pl-2">Unpublished</span>
                                                        @endif

                                                    </td>
                                                    <td>
                                                        <div class="dropdown pl-2">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                                type="button" data-toggle="dropdown" aria-expanded="false">
                                                                {{ __('main.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                @if (Auth::user()->can('admin.blog-category.edit'))
                                                                    <a href="javascript:void(0)" class="dropdown-item edit"
                                                                        data-id="{{ $row->id }}">
                                                                        <i class="fa-regular fa-pen-to-square"></i> Edit
                                                                    </a>
                                                                @endif

                                                                @if (Auth::user()->can('admin.blog-category.delete'))
                                                                    <a href="{{ route('admin.blog-category.delete', $row->id) }}"
                                                                        id="deleteData" class="dropdown-item">
                                                                        <i class="fa-solid fa-trash-can"></i> Delete
                                                                    </a>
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

    {{-- create modal --}}
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCategoryModalLabel">Add Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.blog-category.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="name" class="form-label">Category Name</label>
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="Category name" required>
                        </div>
                        <div class="form-group">
                            <label for="order_number" class="form-label">Order Number</label>
                            <input type="number" name="order_number" id="order_number" class="form-control"
                                placeholder="Order Number">
                        </div>
                        <div class="form-group">
                            <label for="status" class="form-label">Published Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1">Published</option>
                                <option value="0">Unpublished</option>
                            </select>
                        </div>
                        <div class="form-group float-right">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- edit modal --}}
    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div id="modal_body"></div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('script')
    <script type="text/javascript">
        $(document).on('click', '.edit', function() {
            let cat_id = $(this).data('id');
            $.get('blog-category/' + cat_id + '/edit', function(data) {
                console.log(data);
                $('#editCategoryModal').modal('show');
                $('#modal_body').html(data);
            });
        });
    </script>
@endpush
