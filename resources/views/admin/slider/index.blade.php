@extends('admin.layouts.master')
@section('slider', 'active')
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
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h3 class="card-title" style="line-height: 36px;">{{ __('main.slider_list') }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            {{-- @if (Auth::user()->can('admin.slider.create')) --}}
                                            <a href="{{ route('admin.slider.create') }}" class="btn btn-primary btn-sm">{{__('main.add_new')}}</a>
                                            {{-- @endif --}}
                                        </div>
                                    </div>
                                </div>

                                {{-- <a href="{{ route('admin.slider.create') }}"
                                    class="btn bg-success float-right d-flex align-items-center justify-content-center">
                                    <i class="fas fa-plus"></i>&nbsp; {{ __('Add Slider') }}
                                </a> --}}
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th>{{ __('main.title') }}</th>
                                            <th>{{ __('main.vedio') }}</th>
                                            <th>{{ __('main.thumbnail') }}</th>
                                            <th>{{ __('main.order_number') }} </th>
                                            <th>{{ __('main.status') }} </th>
                                            <th width="10%">{{ __('main.action') }} </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($sliders as $slider)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $slider->title }}</td>
                                                <td>
                                                    <video controls width="100%" height="100">
                                                        <source src="{{ asset($slider->video) }}" type="video/mp4">
                                                    </video>

{{--                                                    <div class="embed-responsive embed-responsive-16by9">--}}
{{--                                                        <video class="embed-responsive-item" controls>--}}
{{--                                                            <source src="{{ asset($slider->video) }}" type="video/mp4">--}}
{{--                                                            Your browser does not support the video tag.--}}
{{--                                                        </video>--}}
{{--                                                    </div>--}}
                                                    {{-- <div class="ratio ratio-21x9">
                                                        <iframe src="{{asset($slider->video)}}" title="" allowfullscreen></iframe>
                                                      </div> --}}
                                                </td>
                                                <td>
                                                   <a href="{{ getBrandLogo($slider->thumbnail) }}" target="_blank"> <img src="{{ getBrandLogo($slider->thumbnail) }}" alt="logo"
                                                        width="80" height="100" style="object-fit: contain"></a>
                                                </td>
                                                <td>{{ $slider->order_id }}</td>
                                                <td>
                                                    @if ($slider->status == 1)
                                                        <span class="text-success pl-2">{{__('main.active')}}</span>
                                                    @else
                                                        <span class="text-danger pl-2">{{__('main.inactive')}}</span>
                                                    @endif
                                                </td>
                                                <td>

                                                    <div class="dropdown pl-2">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a title="{{ __('Edit Brand') }}"href="{{ route('admin.slider.edit', $slider->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fas fa-edit"></i>
                                                                {{__('main.edit')}}
                                                            </a>
                                                            <a href="{{ route('admin.slider.delete', $slider->id) }}"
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
