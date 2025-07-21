@extends('admin.layouts.master')
@section('manage-admin', 'menu-open')
@section('admin-user', 'active')
@section('title') {{ __($title) }} @endsection

@push('style')
@endpush

@php
    $userr = Auth::user();
@endphp

@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="m-0">{{ __($title) }}
                                    <span class="float-right">
                                        <a href="{{ route('admin.admins.create') }}" class="btn btn-sm btn-primary">+ {{__('main.create_admin')}}</a>
                                    </span>
                                </h5>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">{{ __('main.sl') }}</th>
                                            <th>{{ __('main.name') }}</th>
                                            <th>{{ __('main.email') }}</th>
                                            <th>{{ __('main.role') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th width="15%">{{ __('main.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th width="5%">{{ __('main.sl') }}</th>
                                            <th>{{ __('main.name') }}</th>
                                            <th>{{ __('main.email') }}</th>
                                            <th>{{ __('main.role') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th width="15%">{{ __('main.action') }}</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        @forelse ($rows as $key=> $row)

                                            <tr>
                                                <td>{{ ++$key }}</td>
                                                <td>{{ $row->name }}</td>
                                                <td>{{ $row->email }}</td>
                                                <td>
                                                    @foreach ($roles as $role)
                                                        {{ $row->hasRole($role->name) ? $role->name : '' }}
                                                    @endforeach
                                                </td>
                                                <td>
                                                    @if ($row->status == 1)
                                                        <span class="text-success pl-2">{{ __('main.active') }}</span>
                                                    @else
                                                        <span class="text-danger pl-2">{{ __('main.inactive') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown pl-2">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a href="{{ route('admin.admins.password.edit', $row->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-solid fa-key"></i> {{ __('main.password') }}
                                                            </a>
                                                            <a href="{{ route('admin.admins.edit', $row->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fas fa-edit"></i> {{ __('main.edit') }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                    {{-- <a  href="{{ route('admin.user.destroy', $row->id) }}" id="deleteData" class="btn btn-danger btn-xs">Delete</a> --}}
                                                </td>
                                            </tr>
                                        @empty
                                            <td colspan="4">User not found!</td>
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

@push('script')
@endpush
