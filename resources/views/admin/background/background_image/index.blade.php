@extends('admin.layouts.master')
@push('style')
@endpush
@section('backgroundDropdown', 'menu-open')
@section('background-image', 'active')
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
                                        <h3 class="card-title">{{ __('main.manage') }} {{ $data['title'] ?? '' }} </h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            <a href="{{ route('admin.background-image.create') }}"
                                                class="btn btn-primary btn-sm">{{ __('main.add_new') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th>SL</th>
                                            <th>{{ __('main.image') }}</th>
                                            <th>{{ __('main.category_name') }}</th>
                                            <th>{{ __('main.published_status') }}</th>
                                            <th>{{ __('main.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data['backgroundimages']) && count($data['backgroundimages']) > 0)
                                            @foreach ($data['backgroundimages'] as $key => $row)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>
                                                        <img src="{{ asset($row->image) }}" class="rounded" alt="{{ $row->category->name }}" width="100">
                                                    </td>
                                                    <td><span class="pl-2">{{ $row->category->name }}</span></td>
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
                                                                <a href="{{ route('admin.background-image.edit', $row->id) }}"
                                                                    class="dropdown-item edit">
                                                                    <i class="fa-regular fa-pen-to-square"></i> Edit
                                                                </a>
                                                                <a href="{{ route('admin.background-image.delete', $row->id) }}"
                                                                    id="deleteData" class="dropdown-item">
                                                                    <i class="fa-solid fa-trash-can"></i> Delete
                                                                </a>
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
                    <h5 class="modal-title" id="addCategoryModalLabel">{{ __('main.add_category') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.background-category.store') }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="name" class="form-label">{{ __('main.category_name') }}</label>
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="Category name" required>
                        </div>
                        <div class="form-group">
                            <label for="order_number" class="form-label">{{ __('main.order_number') }}</label>
                            <input type="number" name="order_number" id="order_number" class="form-control"
                                placeholder="Order Number">
                        </div>
                        <div class="form-group">
                            <label for="status" class="form-label">{{ __('main.published_status') }}</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1">{{ __('main.published') }}</option>
                                <option value="0">{{ __('main.unpublished') }}</option>
                            </select>
                        </div>
                        <div class="form-group float-right">
                            <button type="button" class="btn btn-danger"
                                data-dismiss="modal">{{ __('main.cancel') }}</button>
                            <button type="submit" class="btn btn-success">{{ __('main.add_category') }}</button>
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
                    <h5 class="modal-title" id="editCategoryModalLabel">{{ __('main.edit_category') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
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
            $.get('background-category/' + cat_id + '/edit', function(data) {
                console.log(data);
                $('#editCategoryModal').modal('show');
                $('#modal_body').html(data);
            });
        });
    </script>
@endpush
