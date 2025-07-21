@extends('admin.layouts.master')

@section('testimonial', 'active')
@section('title') {{ $title ?? '' }} @endsection

@push('style')
@endpush
@php
    $localLanguage = Session::get('languageName');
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
                                        <h3 class="card-title">{{ __('main.manage') }}
                                            {{ $title ?? ''}} </h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            <a href="{{ route('admin.customer-review.create') }}"
                                                class="btn btn-primary btn-gradient btn-sm">{{ __('main.add_new') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                 <table id="dataTables" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th>{{ __('main.platform') }}</th>
                                            <th>{{ __('main.message') }}</th>
                                            <th>{{ __('main.order_number') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.actions') }}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @if (isset($testimonials) && count($testimonials) > 0)
                                            @foreach ($testimonials as $key => $row)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $row->platform }}</td>
                                                    <td>{{ Str::limit($row->body,50,"...")}}</td>
                                                    <td> {{$row->order_id}} </td>
                                                    <td>
                                                        @if ($row->status == 1)
                                                            <span
                                                                class="text-success">{{ __('main.published') }}</span>
                                                        @else
                                                            <span
                                                                class="text-danger">{{ __('main.unpublished') }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="dropdown pl-2">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm btn-gradient"
                                                                type="button" data-toggle="dropdown" aria-expanded="false">
                                                                {{ __('main.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">

                                                            <a href="{{ route('admin.customer-review.view', $row->id) }}"
                                                                class="view dropdown-item"><i class="fa fa-eye" ></i> {{ __('main.view') }}</a>

                                                            <a href="{{ route('admin.customer-review.edit', $row->id) }}"
                                                                class="edit dropdown-item"><i class="fa fa-pencil" ></i> {{ __('main.edit') }}</a>

                                                            <a href="{{ route('admin.customer-review.delete', $row->id) }}"
                                                                id="deleteData"
                                                                class="dropdown-item"><i class="fa fa-trash" ></i> {{ __('main.delete') }}</a>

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

@endsection
@push('script')

@endpush
