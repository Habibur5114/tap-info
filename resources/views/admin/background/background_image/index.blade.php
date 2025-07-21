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
                                            <a href="javascript:void(0)" data-toggle="modal" data-target="#createModal"
                                                class="btn btn-primary btn-sm">{{ __('main.add_new') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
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
                                                        <img src="{{ asset($row->image) }}" class="rounded"
                                                            alt="{{ $row->category->name }}" width="100">
                                                    </td>
                                                    <td><span class="pl-2">{{ $row->category->name }}</span></td>
                                                    <td>
                                                        @if ($row->status == 1)
                                                            <span class="text-success pl-2">{{ __('main.published') }}</span>
                                                        @else
                                                            <span class="text-danger pl-2">{{ __('main.unpublished') }}</span>
                                                        @endif

                                                    </td>
                                                    <td>
                                                        <div class="dropdown pl-2">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                                type="button" data-toggle="dropdown" aria-expanded="false">
                                                                {{ __('main.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a href="javascript:void(0)" data-toggle="modal"
                                                                    data-target="#editModal-{{ $row->id }}"
                                                                    class="dropdown-item edit">
                                                                    <i class="fa-regular fa-pen-to-square"></i> {{ __('main.edit') }}
                                                                </a>
                                                                <a href="{{ route('admin.background-image.delete', $row->id) }}"
                                                                    id="deleteData" class="dropdown-item">
                                                                    <i class="fa-solid fa-trash-can"></i> {{ __('main.delete') }}
                                                                </a>
                                                            </div>
                                                        </div>

                                                    </td>
                                                </tr>

                                                {{-- edit modal --}}
                                                <div class="modal fade" id="editModal-{{ $row->id }}" tabindex="-1"
                                                    aria-labelledby="editModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="editModalLabel">
                                                                    {{ __('main.edit_category_image') }}</h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form
                                                                    action="{{ route('admin.background-image.update', $row->id) }}"
                                                                    method="POST" enctype="multipart/form-data"
                                                                    class="p-4">
                                                                    @csrf
                                                                    <div class="row">
                                                                        <!-- Logo -->
                                                                        <div class="col-8">
                                                                            <img src="{{ asset($row->image) }}"
                                                                                class="rounded mb-3" alt=""
                                                                                width="100%">
                                                                        </div>
                                                                        <div class="col-12 mb-3">
                                                                            <label for="image"
                                                                                class="form-label">{{ __('main.background_image') }}<span
                                                                                    class="text-danger">* (recommended size:
                                                                                    1920x1080)</span></label>
                                                                            <div class="input-group">
                                                                                <input type="file" class="form-control"
                                                                                    id="logo" name="image">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <label for="category_id"
                                                                                class="form-label">{{ __('main.category') }}
                                                                                <span class="text-danger">*</span></label>
                                                                            <select class="form-select form-control"
                                                                                id="category_id" name="category_id"
                                                                                required>
                                                                                <option value="">
                                                                                    {{ __('main.select_category') }}
                                                                                </option>
                                                                                @foreach ($data['categories'] as $category)
                                                                                    <option value="{{ $category->id }}"
                                                                                        {{ $row->category_id == $category->id ? 'selected' : '' }}>
                                                                                        {{ $category->name }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>

                                                                        <div class="col-md-6 mb-3">
                                                                            <label for="status"
                                                                                class="form-label">{{ __('main.status') }}
                                                                                <span
                                                                                    class="text-danger">*</span></label>
                                                                            <select class="form-select form-control"
                                                                                id="status" name="status" required>
                                                                                <option value="1"
                                                                                    {{ $row->status == '1' ? 'selected' : '' }}>
                                                                                    {{ __('main.published') }}</option>
                                                                                <option value="0"
                                                                                    {{ $row->status == '0' ? 'selected' : '' }}>
                                                                                    {{ __('main.unpublished') }}</option>
                                                                            </select>
                                                                        </div>

                                                                    </div>
                                                                    <!-- Submit Button -->
                                                                    <div class="d-grid">
                                                                        <button type="submit"
                                                                            class="btn btn-primary">{{ __('main.Submit') }}</button>
                                                                    </div>
                                                                </form>


                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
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
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">{{ __('main.add_category_image') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.background-image.store') }}" method="POST"
                        enctype="multipart/form-data" class="p-4">
                        @csrf
                        <div class="row mb-3">
                            <!-- Logo -->
                            <div class="col-12 mb-3">
                                <label for="image" class="form-label">{{ __('main.background_image') }}<span
                                        class="text-danger">* (recommended size: 1920x1080)</span></label>
                                <div class="input-group">
                                    <input type="file" name="image" required class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">{{ __('main.category') }}
                                    <span class="text-danger">*</span></label>
                                <select class="form-select form-control" id="category_id" name="category_id" required>
                                    <option value="">{{ __('main.select_category') }}</option>
                                    @foreach ($data['categories'] as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">{{ __('main.status') }} <span
                                        class="text-danger">*</span></label>
                                <select class="form-select form-control" id="status" name="status" required>
                                    <option value="1">{{ __('main.published') }}</option>
                                    <option value="0">{{ __('main.unpublished') }}</option>
                                </select>
                            </div>
                        </div>
                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">{{ __('main.save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



@endsection
@push('script')
@endpush
