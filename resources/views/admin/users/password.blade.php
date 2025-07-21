@extends('admin.layouts.master')

@section('admin-user', 'active')
@section('title') Admin password edit @endsection

@push('style')
<style>
span.input-group-text.px-3 {
    border-radius: 0 3px 3px 0;
}
</style>
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="m-0">{{ __('main.change_password') }}
                                    <span class="float-right">
                                        <a href="{{ route('admin.admins.index') }}" class="btn btn-sm btn-primary"> {{__('main.back')}}</a>
                                    </span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="col-12 col-sm-6 col-lg-8 col-xl-3 mx-auto">
                                    <form method="post" action="{{ route('admin.admins.password.update', $user->id) }}">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $user->id }}" />
                                        <div class="form-group mb-3">
                                            <label for="" class="form-label">{{__('main.new_password')}} <span class="text-danger">*</span></label>
                                            <div class="input-group input-group-flat">
                                                <input type="password" name="password" id="password-field" value="" class="form-control" required>
                                                <span class="input-group-text px-3">
                                                <a href="javascript:void(0)"
                                                   class="link-secondary fa fa-fw fa-eye field-icon toggle-password"
                                                   toggle="#password-field" style="color: #8a2be2;">
                                                </a>
                                            </span>
                                            </div>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="" class="form-label">{{__('main.confirm_password')}} <span class="text-danger">*</span></label>
                                            <div class="input-group input-group-flat">
                                                <input type="password" name="confirm_password" id="confirm_password" value="" class="form-control" required>
                                                <span class="input-group-text px-3">
                                                <a href="javascript:void(0)"
                                                   class="link-secondary fa fa-fw fa-eye field-icon confirm-toggle-password"
                                                   toggle="#confirm_password" style="color: #8a2be2;">
                                                </a>
                                            </span>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100 mb-2">{{__('main.update')}}</button>
                                    </form>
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
