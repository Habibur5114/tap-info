@extends('admin.layouts.master')

@section('admin-user', 'active')
@section('title') Admin Edit @endsection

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
                                <h5 class="m-0">{{ __('Admin Edit') }}
                                    <span class="float-right">
                                        <a href="{{ route('admin.admins.index') }}" class="btn btn-sm btn-primary">{{__('main.back')}}</a>
                                    </span>
                                </h5>
                            </div>
                            <div class="card-body">

                                <form method="post" action="{{ route('admin.admins.update', $user->id) }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $user->id }}" />
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="row">
                                                <div class="small-12 medium-2 large-2 columns">
                                                    <div class="circle">
                                                        <img class="profile-pic"
                                                            src="{{getProfile($user->image)}}">

                                                    </div>
                                                    <div class="p-image">
                                                        <i class="fa fa-camera upload-button"></i>
                                                        <input class="file-upload" name="image" type="file"
                                                            accept="image/*" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="mb-3">
                                            <div class="form-group">
                                                <label for="image" class="form-lable">{{__('main.image')}} <span class="text-danger">({{__('main.prefer_image_size')}}(120x120))</span></label>
                                                <input type="file" name="image" id="image" class="form-control" >
                                                  <img class="custom-img mt-2" src="@if($user->image)
                                                    {{ asset($user->image) }}
                                                    @else
                                                        {{ asset('assets/images/default-user.png') }}
                                                  @endif" alt="{{ $user->name }}" width="120" height="120">
                                            </div>
                                        </div> --}}
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">{{__('main.name')}} <span class="text-danger">*</span></label>
                                            <input value="{{ $user->name }}" type="text" class="form-control" name="name"
                                                placeholder="{{__('main.name')}}" required>
                                            @if ($errors->has('name'))
                                                <span class="text-danger text-left">{{ $errors->first('name') }}</span>
                                            @endif
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">{{__('main.email')}} <span class="text-danger">*</span></label>
                                            <input value="{{ $user->email }}" type="email" class="form-control" name="email"
                                                placeholder="{{__('main.email')}}" required>
                                            @if ($errors->has('email'))
                                                <span class="text-danger text-left">{{ $errors->first('email') }}</span>
                                            @endif
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="role" class="form-label">{{__('main.role')}} <span class="text-danger">*</span></label>
                                            <select class="form-control" name="roles" required>
                                                <option value="">{{__('main.select_role')}}</option>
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
                                        <div class="col-md-6 mb-3">
                                            <label for="status" class="form-label">{{__('main.status')}} <span class="text-danger">*</span></label>
                                            <select class="form-control form-select" name="status" id="status" required>
                                                <option value="1" {{ $user->status == '1' ? 'selected' : ''}}>{{__('main.active')}}</option>
                                                <option value="0" {{ $user->status == '0' ? 'selected' : ''}}>{{__('main.inactive')}}</option>
                                            </select>
                                            @if ($errors->has('status'))
                                                <span class="text-danger text-left">{{ $errors->first('status') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-primary">{{__('main.update')}}</button>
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
