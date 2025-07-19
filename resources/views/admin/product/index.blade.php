@extends('admin.layouts.master')
@section('shop', 'menu-open')
@section('product', 'active')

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
                                        @if (Auth::user()->can('admin.product.create'))
                                            <a href="{{ route('admin.product.create') }}"
                                                class="btn btn-sm btn-primary">{{ __('main.add_new') }}</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table text-center">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th style="text-align: left;">{{ __('main.name') }}</th>
                                            <th>{{ __('main.category_name') }}</th>
                                            <th>{{ __('main.price') }}</th>
                                            <th>{{ __('main.order_no') }}</th>
                                            <th>{{ __('main.varients_created') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $key => $row)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td style="text-align: left;">
                                                    {{ $row->name }}
                                                </td>
                                                <td>{{ $row->category->name }}</td>
                                                {{-- <td>{{ $row->code }}</td> --}}
                                                <td>{{getCurrencySymbol()}} {{ number_format($row->price, 2) }}</td>
                                                <td>{{ $row->order_id }}</td>
                                                <td>{{ $row->colors->count() > 0 ? $row->colors->count():'No Varients' }}</td>
                                                <td>
                                                    @if ($row->status == 1)
                                                        <span class="text-success">{{ __('main.published') }}</span>
                                                    @else
                                                        <span class="text-danger">{{ __('main.unpublished') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a href="{{ route('admin.product-variant.index', $row->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                                {{ __('main.product_variant') }}
                                                            </a>
                                                            @if (Auth::user()->can('admin.product.edit'))
                                                                <a href="{{ route('admin.product.edit', $row->id) }}"
                                                                    class="dropdown-item">
                                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                                    {{ __('main.edit') }}
                                                                </a>
                                                            @endif
                                                            @if (Auth::user()->can('admin.product.delete'))
                                                                <a href="{{ route('admin.product.delete', $row->id) }}"
                                                                    id="deleteData" class="dropdown-item">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                    {{ __('main.delete') }}
                                                                </a>
                                                            @endif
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
