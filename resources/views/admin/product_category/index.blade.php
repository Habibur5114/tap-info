@extends('admin.layouts.master')
@section('shop', 'menu-open')
@section('category', 'active')

@section('title') {{ $title ?? '' }} @endsection
@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="">
                                        <h4 class="card-title">{{ $title }}</h4>
                                    </div>
                                    <div class="">
                                        <a href="{{ route('admin.product-category.create') }}"
                                            class="btn btn-sm btn-primary">{{ __('main.add_new') }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th>{{ __('main.image') }}</th>
                                            <th>{{ __('main.icon') }}</th>
                                            <th>{{ __('main.name') }}</th>
                                            <th>{{ __('main.is_show_brand') }}</th>
                                            <th>{{ __('main.order_number') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($categories as $key => $row)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    <img src="{{ asset($row->image) }}" class="img-fluid" alt=""
                                                        width="50" height="50">
                                                </td>
                                                <td>
                                                    <i class="{{ $row->icon ?? null }}"></i>
                                                </td>
                                                <td>
                                                    {{ $row->name }}
                                                </td>
                                                <td>
                                                    @if ($row->is_show_brand == '1')
                                                        <span class="text-success pl-2">{{ __('main.yes') }}</span>
                                                    @else
                                                        <span class="text-danger pl-2">{{ __('main.no') }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $row->order_number }}</td>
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
                                                            <a href="{{ route('admin.product-category.edit', $row->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                                {{ __('main.edit') }}
                                                            </a>
                                                            <a href="{{ route('admin.product-category.delete', $row->id) }}"
                                                                id="deleteData" class="dropdown-item">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                                {{ __('main.delete') }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
