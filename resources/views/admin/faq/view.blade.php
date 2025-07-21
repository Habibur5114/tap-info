@extends('admin.layouts.master')
@section('faqDropdown', 'menu-open')
@section('faq', 'active')
@section('title') {{ $data['title'] ?? '' }} @endsection

@push('style')
    <style>
        td {
            width: 0;
        }
    </style>
@endpush

@php
    $row = $data['row'];
@endphp

@section('content')

    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row justify-content-center">
                    <div class="col-8">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h3 class="card-title">{{ $data['title'] ?? '' }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            <a href="{{ route('admin.faq.index') }}"
                                                class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-4">
                                <table class="table">
                                    <tr>
                                        <td style="width:15%;">{{ __('main.question') }}:</td>
                                        <td>{{ $row->title }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('main.answer') }}:</td>
                                        <td>{!! $row->body !!}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('main.category') }}:</td>
                                        <td>{{ $row->category->name }}</td>
                                    </tr>
                                    <tr>
                                        <td style="width:15%;">{{ __('main.order_number') }}</td>
                                        <td>{{ $row->order_id }}</td>
                                    </tr>

                                    <tr>
                                        <td>{{ __('main.status') }} :</td>
                                        <td>
                                            @if ($row->status == 1)
                                                <span class="text-success">{{ __('main.published') }}</span>
                                            @else
                                                <span class="text-danger">{{ __('main.unpublished') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
