@extends('admin.layouts.master')
@section('title') {{ $data['title'] ?? '' }} @endsection
@section('cpage', 'active')
@php
    $rows = $data['rows'];
@endphp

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
                                        <h3 class="card-title">{{ $data['title'] ?? '' }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            {{-- @if (Auth::user()->can('admin.cpage.index'))
                                                <a href="{{ route('admin.cpage.create') }}" class="btn btn-primary btn-sm">Add
                                                    New</a>
                                            @endif --}}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover text-nowrap">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th>{{ __('main.page_name') }}</th>
                                            <th>{{ __('main.url') }}</th>
                                            <th>{{ __('main.published_status') }}</th>
                                            <th style="width:15%;" class="text-center">{{__('main.actions')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rows as $key => $row)
                                            <tr>
                                                <td><span class="pl-2">{{ $loop->iteration }}</span></td>
                                                <td><span class="pl-2">{{ $row->title }}</span></td>
                                                <td><span class="pl-2">{{ $row->url_slug }}</span></td>
                                                <td>
                                                    @if ($row->is_active == 1)
                                                        <span class="text-success pl-2">{{__('main.published')}}</span>
                                                    @else
                                                        <span class="text-danger pl-2">{{__('main.unpublished')}}</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="dropdown pl-2">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            @if (Auth::user()->can('admin.cpage.edit'))
                                                                <a href="{{ route('admin.cpage.edit', $row->id) }}"
                                                                    class="dropdown-item">
                                                                    <i class="fa-regular fa-pen-to-square"></i> {{__('main.edit')}}
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    {{-- @if (Auth::user()->can('admin.cpage.view'))
                                                        <a href="{{ route('admin.cpage.view', $row->id) }}"
                                                            class="btn btn-xs btn-primary btn-xs">View</a>
                                                    @endif --}}

                                                    {{-- @if (Auth::user()->can('admin.cpage.edit'))
                                                        <a href="{{ route('admin.cpage.edit', $row->id) }}"
                                                            class="dropdown-item">Edit</a>
                                                    @endif --}}

                                                    {{-- @if (Auth::user()->can('admin.cpage.delete'))
                                                        <a href="{{ route('admin.cpage.delete', $row->id) }}"
                                                            id="deleteData" class="btn btn-xs btn-danger btn-xs">Delete</a>
                                                    @endif --}}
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
