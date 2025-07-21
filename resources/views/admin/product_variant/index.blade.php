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
                                       <h4 class="card-title mt-1">Product Name : <b>{{ $product->name }}</b></h4>
                                    </div>

                                    
                                    <div class="">
                                        <a href="{{ route('admin.product-variant.create', $product_id) }}"
                                            class="btn btn-sm btn-primary">{{ __('main.add_new') }}</a>
                                        <a href="{{ route('admin.product.index') }}"
                                            class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th>{{ __('main.image') }}</th>
                                            <th>{{ __('main.name') }}</th>
                                            <th>{{ __('main.color_code') }}</th>
                                            <th>{{ __('main.stock_qty') }}</th>
                                            <th>{{ __('main.extra_price') }}</th>
                                            <th>{{ __('main.order_number') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($productColors as $key => $row)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    <img src="{{ asset($row->image) }}" alt="" class="img-fluid"
                                                        height="100" width="100">
                                                </td>
                                                <td>
                                                    {{ $row->name }}
                                                </td>
                                            
                                                <td><span class="pl-2">{{ $row->color_code }}</span></td>
                                                <td><span class="pl-2">{{ $row->stock_qty }}</span></td>
                                                <td><span class="pl-2">{{getCurrencySymbol()}} {{ number_format($row->extra_price, 2) }}</span></td>
                                                <td><span class="pl-2">{{ $row->order_id }}</span></td>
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
                                                            <a href="{{ route('admin.product-variant.edit', $row->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                                {{ __('main.edit') }}
                                                            </a>
                                                            <a href="{{ route('admin.product-variant.delete', $row->id) }}"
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
