@extends('admin.layouts.master')
@section('title') {{ $data['title'] ?? 'Profile' }} @endsection
@php
    $user= Auth::user();
@endphp
@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{__('main.profile_update')}}</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{route('admin.profile.update')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="" class="form-label">{{__('main.profile_image')}} <span class="text-danger">(prefer image size(120x120))</span></label>
                                    <input type="file" name="image" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="" class="form-label">{{__('main.name')}} <span class="text-danger">*</span></label>
                                    <input type="text" name="name" value="{{$user->name ?? old('name')}}" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="" class="form-label">{{__('main.email')}} <span class="text-danger">*</span></label>
                                    <input type="email" name="email" value="{{$user->email ?? old('email')}}" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-success">{{__('main.submit')}}</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{__('main.change_password')}}</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{route('admin.password.update')}}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label for="" class="form-label">{{__('main.new_password')}} <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-flat">
                                        <input type="password" name="password" id="password-field" value="" class="form-control" required>
                                        <span class="input-group-text px-3">
                                            <a href="javascript:void(0)"
                                                class="link-secondary fa fa-fw fa-eye field-icon toggle-password"
                                                toggle="#password-field">
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class="form-label">{{__('main.confirm_password')}} <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-flat">
                                        <input type="password" name="confirm_password" id="confirm_password" value="" class="form-control" required>
                                        <span class="input-group-text px-3">
                                            <a href="javascript:void(0)"
                                                class="link-secondary fa fa-fw fa-eye field-icon confirm-toggle-password"
                                                toggle="#confirm_password">
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                 <button type="submit" class="btn btn-success">{{__('main.change_password')}}</button>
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
<script>
    $(document).ready(function () {

    // password show hide
    $(".toggle-password").click(function () {
    $(this).toggleClass("fa-eye fa-eye-slash");
    var input = $($(this).attr("toggle"));
    if (input.attr("type") == "password") {
        input.attr("type", "text");
    } else {
        input.attr("type", "password");
    }
    });

    $(".confirm-toggle-password").click(function () {
    $(this).toggleClass("fa-eye fa-eye-slash");
    var input = $($(this).attr("toggle"));
    if (input.attr("type") == "password") {
        input.attr("type", "text");
    } else {
        input.attr("type", "password");
    }
    });

    })
</script>
@endpush
