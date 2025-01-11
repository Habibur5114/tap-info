@extends('admin.layouts.master')
@section('manage-admin', 'menu-open')
@section('admin-roles', 'active')
@section('title') Admin| roles @endsection

@push('style')
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="m-0">{{__('main.admin_roles_list') }}
                                    <span class="float-right">
                                        <a href="{{ route('admin.admins.index') }}" class="btn btn-sm btn-primary">{{ __('main.all_admins') }}</a>
                                        <a href="{{ route('admin.roles.create') }}" class="btn btn-sm btn-primary">+ {{ __('main.create_role') }}</a>
                                    </span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="1%">{{ __('main.sl') }}</th>
                                        <th>{{ __('main.name') }}</th>
                                        <th>{{ __('main.permission') }}</th>
                                        <th width="10%" colspan="3" class="text-center">{{ __('main.action') }}</th>
                                    </tr>
                                    @foreach ($roles as $key => $role)
                                        <tr>
                                            <td>{{ $role->id }}</td>
                                            <td>{{ $role->name }}</td>
                                            <td>
                                                <div>
                                                    @foreach ($role->permissions as $item)
                                                        <span
                                                            class="badge badge-primary permission">{{ __($item->name) }}</span>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                {{-- <a class="btn btn-info btn-xs"
                                                    href="{{ route('admin.roles.show', $role->id) }}">Show</a> --}}
                                                <a class="btn btn-primary btn-xs"
                                                    href="{{ route('admin.roles.edit', $role->id) }}">{{ __('main.edit') }}</a>

                                                {{-- <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                                    class="d-inline">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button
                                                        onclick="return confirm('Are you sure you want to delete this item?');"
                                                        class="btn btn-danger btn-xs">Delete</button>
                                                </form> --}}

                                            </td>
                                        </tr>
                                    @endforeach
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
