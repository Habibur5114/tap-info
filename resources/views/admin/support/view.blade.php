@extends('admin.layouts.master')
@section('support', 'active')

@section('title') {{ $title ?? '' }} @endsection

@push('style')
    <style>
        button.removeOldFeature.btn.btn-danger.btn-sm {
            border-radius: 0px 5px 5px 0px;
            padding: 0px 12px;
        }

        button.removeFeature.btn.btn-danger.btn-sm {
            border-radius: 0px 6px 5px 0px;
            padding: 0px 12px;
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
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="">
                                        <h4 class="card-title">{{ $title ?? __('main.view_plan') }}</h4>
                                    </div>
                                    <div class="">
                                        <a href="{{ route('admin.support.index') }}"
                                            class="btn btn-sm btn-primary">{{ __('main.back') }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-8 col-md-12">
                                        {{-- <h5 class="mb-3">{{ __('main.support_details') }}</h5> --}}
                                        <table class="table table-bordered">
                                            <tr>
                                                <th>{{ __('main.ticket_no') }}</th>
                                                <td>{{ $row->ticket_number }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.subject') }}</th>
                                                <td>{{ $row->subject }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.message') }}</th>
                                                <td>{{ $row->supportDetails->message }}</td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.status') }}</th>
                                                <td>
                                                    @if ($row->status == '0')
                                                        <span class="text-primary">{{ __('main.pending') }}</span>
                                                    @elseif ($row->status == '1')
                                                        <span class="text-warning">{{ __('main.open') }}</span>
                                                    @elseif ($row->status == '2')
                                                        <span class="text-info">{{ __('main.reject') }}</span>
                                                    @elseif ($row->status == '3')
                                                        <span class="text-danger">{{ __('main.close') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.priority') }}</th>
                                                <td>
                                                    @if ($row->priority == 'Low')
                                                        <span class="text-primary">{{ $row->priority }}</span>
                                                    @elseif ($row->priority == 'Medium')
                                                        <span class="text-warning">{{ $row->priority }}</span>
                                                    @elseif ($row->priority == 'High')
                                                        <span class="text-danger">{{ $row->priority }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('main.date') }}</th>
                                                <td>{{ $row->date }}</td>
                                            </tr>


                                        </table>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <h5 class="mb-3">{{ __('main.files') }}</h5>
                                        <ul class="list-group">
                                            @forelse ($row->supportDetails->supportFiles as $key=>$file)
                                                <a href="{{ asset($file->file_path) }}" target="_blank">
                                                    <li
                                                        class="list-group-item d-flex justify-content-between align-items-center">
                                                        {{ $file->file_name ?? 'File' . ' ' . $key + 1 }}



                                                    </li>
                                                </a>

                                            @empty
                                                <li class="list-group-item text-center">
                                                    {{ __('main.no_file_available') }}
                                                </li>
                                            @endforelse

                                        </ul>
                                    </div>
                                </div>

                                <div class="mt-4 text-center">

                                </div>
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
