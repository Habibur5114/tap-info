@extends('admin.layouts.master')
@push('style')
@endpush
@section('faqDropdown', 'menu-open')
@section('faq-category', 'active')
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
                                            @if (Auth::user()->can('admin.faq-category.create'))
                                                <a href="javascript:void(0)" data-toggle="modal"
                                                    data-target="#addCategoryModal"
                                                    class="btn btn-primary btn-sm">{{ __('main.add_new') }}</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">{{ __('main.sl') }}</th>
                                            <th width="25%">{{ __('main.category_name') }}</th>
                                            <th width="15%">{{ __('main.order_number') }}</th>
                                            <th width="15%">{{ __('main.published_status') }}</th>
                                            <th width="15%">{{ __('main.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data['categoris']) && count($data['categoris']) > 0)
                                            @foreach ($data['categoris'] as $key => $row)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $row->name }}</td>
                                                    <td><span class="pl-2">{{ $row->order_number }}</span></td>
                                                    <td>
                                                        @if ($row->status == 1)
                                                            <span class="text-success pl-2">{{__('main.published')}}</span>
                                                        @else
                                                            <span class="text-danger pl-2">{{__('main.unpublished')}}</span>
                                                        @endif

                                                    </td>
                                                    <td>
                                                        <div class="dropdown pl-2">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                                type="button" data-toggle="dropdown" aria-expanded="false">
                                                                {{ __('main.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                @if (Auth::user()->can('admin.faq-category.edit'))
                                                                    <a href="javascript:void(0)" class="dropdown-item edit"
                                                                        data-id="{{ $row->id }}">
                                                                        <i class="fa-regular fa-pen-to-square"></i> {{__('main.edit')}}
                                                                    </a>
                                                                @endif

                                                                @if (Auth::user()->can('admin.faq-category.delete'))
                                                                    <a href="{{ route('admin.faq-category.delete', $row->id) }}"
                                                                        id="deleteData" class="dropdown-item">
                                                                        <i class="fa-solid fa-trash-can"></i> {{__('main.delete')}}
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
                    <h5 class="modal-title" id="addCategoryModalLabel">{{ __('main.add_category') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                       <img src="{{ asset('assets/images/icons/close.svg') }}" alt="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.faq-category.store') }}" method="post" enctype="multipart/form-data">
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
                        <div class="form-group float-right mb-0">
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
            $.get('faq-category/' + cat_id + '/edit', function(data) {
                console.log(data);
                $('#editCategoryModal').modal('show');
                $('#modal_body').html(data);
            });
        });
    </script>
@endpush
