@extends('admin.layouts.master')
@section('cpage', 'active')
@section('title') {{ $data['title'] ?? '' }} @endsection

@php
    $row = $data['row'];
@endphp

@push('style')
    <style>
        td {
            width: 0;
        }
    </style>
@endpush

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
                                        <h3 class="card-title"> {{ $data['title'] ?? '' }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            <a href="{{ route('admin.cpage.index') }}"
                                                class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <table class="table">
                                <tr>
                                    <td style="width:10%;">{{ __('main.page_name') }} :</td>
                                    <td>{{ $row->title }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('main.page_slug') }} :</td>
                                    <td>{{ $row->url_slug }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('main.published_status') }} :</td>
                                    <td>
                                        @if ($row->is_active == 1)
                                            <span class="badge badge-success">{{ __('main.active') }}</span>
                                        @else
                                            <span class="badge badge-danger">{{ __('main.inactive') }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">{{ __('main.description') }} :
                                        <br>
                                        {!! $row->body !!}
                                    </td>
                                </tr>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
