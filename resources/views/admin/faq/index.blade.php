@extends('admin.layouts.master')
@section('faqDropdown', 'menu-open')
@section('faq', 'active')
@section('title'){{ $data['title'] ?? '' }} @endsection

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
                                        <h3 class="card-title">{{ $data['title'] ?? '' }} </h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            @if (Auth::user()->can('admin.faq.create'))
                                                <a href="{{ route('admin.faq.create') }}" class="btn btn-primary btn-sm">{{__('main.add_new')}}</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th>{{__('main.question')}}</th>
                                            <th>{{__('main.answer')}}</th>
                                            <th>{{__('main.category')}}</th>
                                            <th>{{__('main.published_status')}}</th>
                                            <th>{{__('main.order_number')}}</th>
                                            <th>{{__('main.action')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rows as $key => $row)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $row->title }}</td>
                                                <td>{!! Str::limit($row->body, 50, '...') !!}</td>
                                                <td><span class="pl-2">{{($row->category->name)}}</span></td>
                                                <td>
                                                    @if ($row->status == '1')
                                                        <span class="text-success pl-2">{{ __('main.published') }}</span>
                                                    @else
                                                        <span class="text-danger pl-2">{{ __('main.unpublished') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="pl-2">{{ $row->order_id }}</span>
                                                </td>
                                                <td>
                                                    <div class="dropdown pl-2">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            @if (Auth::user()->can('admin.faq.view'))
                                                                <a href="{{ route('admin.faq.view', $row->id) }}"
                                                                    class="dropdown-item">
                                                                    <i class="fa-solid fa-eye"></i> {{ __('main.view') }}
                                                                </a>
                                                            @endif

                                                            @if (Auth::user()->can('admin.faq.edit'))
                                                                <a href="{{ route('admin.faq.edit', $row->id) }}"
                                                                    class="dropdown-item">
                                                                    <i class="fa-regular fa-pen-to-square"></i> {{ __('main.edit') }}
                                                                </a>
                                                            @endif

                                                            @if (Auth::user()->can('admin.faq.delete'))
                                                                <a href="{{ route('admin.faq.delete', $row->id) }}"
                                                                    id="deleteData" class="dropdown-item">
                                                                    <i class="fa-solid fa-trash-can"></i> {{ __('main.delete') }}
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


@push('script')
@endpush
