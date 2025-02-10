@extends('admin.layouts.master')
@section('blogDropdown', 'menu-open')
@section('help-center', 'active')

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
                                        <h3 class="card-title">{{ $data['title'] ?? '' }} </h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            @if (Auth::user()->can('admin.help-center.create'))
                                                <a href="{{ route('admin.help-center.create') }}"
                                                    class="btn btn-primary btn-sm">{{ __('main.add_new') }} </a>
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
                                            <th width="15%">{{ __('main.logo') }}</th>
                                            <th width="25%">{{ __('main.title') }}</th>
                                            <th width="10%">{{ __('main.short_description') }}</th>
                                            <th width="10%">{{ __('main.order_number') }}</th>
                                            <th width="10%">{{ __('main.status') }}</th>
                                            <th width="10%">{{ __('main.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data['rows']) && count($data['rows']) > 0)
                                            @foreach ($data['rows'] as $key => $row)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td><img class="img-thumbnail zoomable-image"
                                                            src="{{ asset($row->logo) }}" width="80"
                                                            style="max-height: 80px" alt="No Image"></td>
                                                    <td>{{ $row->title }}</td>
                                                    <td>{{ $row->short_description }}</td>
                                                    <td> <span class="pl-2">{{ $row->order_id }}</span></td>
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

                                                                @if (Auth::user()->can('admin.help-center.edit'))
                                                                    <a href="{{ route('admin.help-center.edit', $row->id) }}"
                                                                        class="dropdown-item">
                                                                        <i class="fa-regular fa-pen-to-square"></i> {{ __('main.edit') }}
                                                                    </a>
                                                                @endif

                                                                @if (Auth::user()->can('admin.help-center.delete'))
                                                                    <a href="{{ route('admin.help-center.delete', $row->id) }}"
                                                                        id="deleteData" class="dropdown-item">
                                                                        <i class="fa-solid fa-trash-can"></i> {{ __('main.delete') }}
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

    <style>
        /* Transition effect for smooth scaling */
        .zoomable-image {
            transition: transform 0.3s ease-in-out;
        }

        /* Enlarged state */
        .zoomable-image.enlarged {
            transform: scale(2);
            /* Adjust the scale factor as needed */
            z-index: 1000;
            /* Bring the image to the front */
            position: relative;
            /* Ensures proper positioning */
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.zoomable-image').forEach(function(image) {
                image.addEventListener('click', function() {
                    this.classList.toggle('enlarged');
                });
            });
        });
    </script>
@endsection
