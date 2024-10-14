@extends('admin.layouts.master')
@section('brand', 'active')

@section('title')
    {{ $title ?? '' }}
@endsection

@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">{{ $title ?? 'Page Header' }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title" style="line-height: 36px;">{{ __('Partners List') }}</h3>
                                <a href="{{ route('admin.brand.create') }}"
                                    class="btn bg-success float-right d-flex align-items-center justify-content-center">
                                    <i class="fas fa-plus"></i>&nbsp; {{ __('Add Partners') }}
                                </a>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            {{-- <th>{{ __('Category Name') }}</th> --}}
                                            <th>{{ __('Title') }}</th>
                                            <th>{{ __('Logo') }}</th>
                                            <th>{{ __('Order Number') }} </th>
                                            <th>{{ __('Status') }} </th>
                                            <th width="10%">{{ __('actions') }} </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($brands as $brand)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    {{ $brand->title }}
                                                </td>
                                                <td>
                                                    <img src="{{ getBrandLogo($brand->logo) }}" alt="logo" width="80" height="80">

                                                </td>
                                                <td>{{ $brand->order_id }}</td>
                                                <td>
                                                    @if ($brand->status == 1)
                                                    <span class="text-success">Active</span>
                                                    @else
                                                    <span class="text-danger">Inactive</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">

                                                        <a title="{{ __('Edit Brand') }}"href="{{ route('admin.brand.edit', $brand->id) }}"class="btn bg-info mr-1">
                                                            <i class="fas fa-edit"></i></a>

                                                    <a href="{{ route('admin.brand.destroy', $brand->id) }}" id="deleteData" class="btn bg-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>


                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center">
                                                    {{-- <x-not-found word="Brand" route="admin.brand.create" /> --}}
                                                </td>
                                            </tr>
                                        @endforelse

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
