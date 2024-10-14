@extends('admin.layouts.master')

@section('admin-user', 'active')
@section('title') Admins @endsection

@push('style')
@endpush

@php
$userr = Auth::user();
@endphp

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ __('Admins') }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                        </li>
                        <li class="breadcrumb-item active">{{ __('Admin') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="m-0">{{ __('Admin List') }}
                                <span class="float-right">
                                    <a href="{{ route('admin.user.create') }}" class="btn btn-sm btn-primary">+ Create
                                        Admin</a>
                                </span>
                            </h5>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table id="dataTables" class="table table-hover jsgrid-table">
                                <thead>
                                    <tr>
                                        <th width="5%">Sl</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th width="15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $key=> $row)
               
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
                                                @if($row->status == 1)
                                                    <span class="badge badge-success">{{__('messages.common.active')}}</span>
                                                @else
                                                    <span class="badge badge-danger">{{__('messages.common.inactive')}}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a  href="{{ route('admin.user.password.edit', $row->id) }}" class="btn btn-info btn-xs">Password</a>
                                                <a  href="{{ route('admin.user.edit', $row->id) }}" class="btn btn-secondary btn-xs">Edit</a>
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
