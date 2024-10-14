@extends('admin.layouts.master')
@section('slider', 'active')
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
                                <h3 class="card-title" style="line-height: 36px;">{{ __('Slider List') }}</h3>
                                <a href="{{ route('admin.slider.create') }}"
                                    class="btn bg-success float-right d-flex align-items-center justify-content-center">
                                    <i class="fas fa-plus"></i>&nbsp; {{ __('Add Slider') }}
                                </a>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th>{{ __('Title') }}</th>
                                            <th>{{ __('Vedio') }}</th>
                                            <th>{{ __('Thumbnail') }}</th>
                                            <th>{{ __('Order Number') }} </th>
                                            <th>{{ __('Status') }} </th>
                                            <th width="10%">{{ __('actions') }} </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($sliders as $slider)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $slider->title }}</td>
                                                <td>
                                                    <video controls width="250">
                                                        <source src="{{asset($slider->video)}}" type="video/mp4">
                                                    </video>
                                                    {{-- <div class="ratio ratio-21x9">
                                                        <iframe src="{{asset($slider->video)}}" title="" allowfullscreen></iframe>
                                                      </div> --}}
                                                </td>
                                                <td>
                                                    <img src="{{ getBrandLogo($slider->thumbnail) }}" alt="logo" width="80" height="80">
                                                </td>
                                                <td>{{ $slider->order_id }}</td>
                                                <td>
                                                    @if ($slider->status == 1)
                                                    <span class="text-success">Active</span>
                                                    @else
                                                    <span class="text-danger">Inactive</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                        <a title="{{ __('Edit Brand') }}"href="{{ route('admin.slider.edit', $slider->id) }}"class="btn bg-info mr-1">
                                                            <i class="fas fa-edit"></i></a>
                                                    <a href="{{ route('admin.slider.delete', $slider->id) }}" id="deleteData" class="btn bg-danger">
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
