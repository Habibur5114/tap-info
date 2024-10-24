@extends('admin.layouts.master')

@section('admin-user', 'active')
@section('title') Admin Edit @endsection

@push('style')
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">{{ __('Admin edit') }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                            </li>
                            <li class="breadcrumb-item active">{{ __('Admin edit') }}</li>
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
                                <h5 class="m-0">{{ __('Admin Edit') }}
                                    <span class="float-right">
                                        <a href="{{ route('admin.admins.index') }}" class="btn btn-sm btn-primary"> <i
                                            class="fa fa-angle-left"></i> back</a>
                                    </span>
                                </h5>
                            </div>
                            <div class="card-body">

                                <form method="post" action="{{ route('admin.admins.update', $user->id) }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $user->id }}" />
                                    <div class="mb-3">
                                        <div class="form-group">
                                            <label for="image" class="form-lable">User Image <span class="text-danger">(prefer image size(120x120))</span></label>
                                            <input type="file" name="image" id="image" class="form-control" >
                                              <img class="custom-img mt-2" src="@if($user->image)
                                                {{ asset($user->image) }}
                                                @else
                                                    {{ asset('assets/images/default-user.png') }}
                                              @endif" alt="{{ $user->name }}" width="120" height="120">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                        <input value="{{ $user->name }}" type="text" class="form-control" name="name"
                                            placeholder="Name" required>
                                        @if ($errors->has('name'))
                                            <span class="text-danger text-left">{{ $errors->first('name') }}</span>
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                        <input value="{{ $user->email }}" type="email" class="form-control" name="email"
                                            placeholder="Email address" required>
                                        @if ($errors->has('email'))
                                            <span class="text-danger text-left">{{ $errors->first('email') }}</span>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                        <select class="form-control" name="roles" required>
                                            <option value="">Select role</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}"
                                                    {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                    {{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('role'))
                                            <span class="text-danger text-left">{{ $errors->first('role') }}</span>
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="form-control form-select" name="status" id="status" required>
                                            <option value="1" {{ $user->status == '1' ? 'selected' : ''}}>Active</option>
                                            <option value="0" {{ $user->status == '0' ? 'selected' : ''}}>Inactive</option>
                                        </select>
                                        @if ($errors->has('status'))
                                            <span class="text-danger text-left">{{ $errors->first('status') }}</span>
                                        @endif
                                    </div>
                                    <button type="submit" class="btn btn-primary">Update</button>

                                </form>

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
