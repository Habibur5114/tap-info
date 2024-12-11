@extends('admin.layouts.master')
@section('brand', 'active')

@section('title')
    {{ $title ?? '' }}
@endsection

@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title" style="line-height: 36px;">{{ __('Partners List') }}</h3>
                                <a href="{{ route('admin.brand.create') }}"
                                    class="btn btn-primary btn-sm float-right d-flex align-items-center justify-content-center">
                                    {{ __('main.add_partners') }}
                                </a>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            {{-- <th>{{ __('Category Name') }}</th> --}}
                                            <th>{{ __('main.title') }}</th>
                                            <th>{{ __('main.logo') }}</th>
                                            <th>{{ __('main.order_number') }} </th>
                                            <th>{{ __('main.status') }} </th>
                                            <th width="10%">{{ __('main.actions') }} </th>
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
                                                    <img src="{{ getBrandLogo($brand->logo) }}" alt="logo"
                                                        width="80" height="30" style="object-fit: contain" >

                                                </td>
                                                <td class="pl-3">{{ $brand->order_id }}</td>
                                                <td>
                                                    @if ($brand->status == 1)
                                                        <span class="text-success pl-2">Active</span>
                                                    @else
                                                        <span class="text-danger pl-2">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown pl-2">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a title="{{ __('Edit Brand') }}"href="{{ route('admin.brand.edit', $brand->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fas fa-edit"></i>
                                                            {{__('main.edit')}}
                                                            </a>

                                                            <a href="{{ route('admin.brand.destroy', $brand->id) }}"
                                                                id="deleteData" class="dropdown-item">
                                                                <i class="fas fa-trash"></i>
                                                                {{__('main.delete')}}
                                                            </a>

                                                        </div>
                                                    </div>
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
