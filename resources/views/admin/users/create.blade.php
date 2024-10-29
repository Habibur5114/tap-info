@extends('admin.layouts.master')

@section('admin-user', 'active')
@section('title') Admin create @endsection

@push('style')
    <style>
        .profile-pic {
            width: 200px;
            max-height: 200px;
            display: inline-block;
        }

        .file-upload {
            display: none;
        }

        .circle {
            border-radius: 100% !important;
            overflow: hidden;
            width: 128px;
            height: 128px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            position: relative;
            /* top: 72px; */
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .p-image {
            position: absolute;
            top: 88px;
            left: 92px;
            color: #666666;
            transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
        }

        .p-image:hover {
            transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
        }

        .upload-button {
            font-size: 1.2em;
        }

        .upload-button:hover {
            transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
            color: #999;
        }

        .upload-button {
            cursor: pointer;
        }
        span.input-group-text.px-3 {
            border-radius: 0 3px 5px 0px;
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="m-0">{{ __('main.admin_create') }}
                                    <span class="float-right">
                                        <a href="{{ route('admin.admins.index') }}"
                                            class="btn btn-sm btn-primary">{{ __('main.back') }}</a>
                                    </span>
                                </h5>
                            </div>
                            <div class="card-body">

                                <form method="POST" action="{{ route('admin.admins.store') }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div class="row">
                                                <div class="small-12 medium-2 large-2 columns">
                                                    <div class="circle">
                                                        <img class="profile-pic"
                                                            src="https://t3.ftcdn.net/jpg/03/46/83/96/360_F_346839683_6nAPzbhpSkIpb8pmAwufkC7c5eD7wYws.jpg">

                                                    </div>
                                                    <div class="p-image">
                                                        <i class="fa fa-camera upload-button"></i>
                                                        <input class="file-upload" name="image" type="file"
                                                            accept="image/*" />
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- <div class="form-group">
                                                <label for="image" class="form-lable">{{__('main.image')}} <span class="text-danger">({{__('main.prefer_image_size')}}(120x120))</span></label>
                                                <input type="file" name="image" id="image" class="form-control" >
                                            </div> --}}
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">{{ __('main.name') }} <span
                                                    class="text-danger">*</span></label>
                                            <input value="{{ old('name') }}" type="text" class="form-control"
                                                name="name" placeholder="{{ __('main.name') }}" required>

                                            @if ($errors->has('name'))
                                                <span class="text-danger text-left">{{ $errors->first('name') }}</span>
                                            @endif
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">{{ __('main.email') }} <span
                                                    class="text-danger">*</span></label>
                                            <input value="{{ old('email') }}" type="email" class="form-control"
                                                name="email" placeholder="{{ __('main.email') }}" required>
                                            @if ($errors->has('email'))
                                                <span class="text-danger text-left">{{ $errors->first('email') }}</span>
                                            @endif
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">{{ __('main.Password') }} <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group input-group-flat">
                                                <input type="password" name="password" id="password-field" value=""
                                                    class="form-control" required>
                                                <span class="input-group-text px-3">
                                                    <a href="javascript:void(0)"
                                                        class="link-secondary fa fa-fw fa-eye field-icon toggle-password"
                                                        toggle="#password-field">
                                                    </a>
                                                </span>
                                            </div>
                                            @if ($errors->has('password'))
                                                <span class="text-danger text-left">{{ $errors->first('password') }}</span>
                                            @endif
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="role" class="form-label">{{ __('main.role') }} <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control" name="roles" required>
                                                <option value="">{{ __('main.select_role') }}</option>
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('roles'))
                                                <span class="text-danger text-left">{{ $errors->first('roles') }}</span>
                                            @endif
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="status" class="form-label">{{ __('main.status') }}</label>
                                            <select class="form-control form-select" name="status" id="status" required>
                                                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>
                                                    {{ __('main.active') }}</option>
                                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                                                    {{ __('main.inactive') }}</option>
                                            </select>
                                            @if ($errors->has('status'))
                                                <span class="text-danger text-left">{{ $errors->first('status') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-primary">{{ __('main.save') }}</button>
                                    </div>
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
        $(document).ready(function() {
            // password show hide
            $(".toggle-password").click(function() {
                $(this).toggleClass("fa-eye fa-eye-slash");
                var input = $($(this).attr("toggle"));
                if (input.attr("type") == "password") {
                    input.attr("type", "text");
                } else {
                    input.attr("type", "password");
                }
            });
        });
        $(document).ready(function() {
            var readURL = function(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('.profile-pic').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }
            $(".file-upload").on('change', function() {
                readURL(this);
            });

            $(".upload-button").on('click', function() {
                $(".file-upload").click();
            });
        });
    </script>
@endpush
