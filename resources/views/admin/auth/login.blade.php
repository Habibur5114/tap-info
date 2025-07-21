<!DOCTYPE html>
<html lang="{{ app()->getLocale() ?? 'en' }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $setting->site_name }}</title>
    @include('frontend.layouts.style')
</head>
<style>
    .signin_form {
        background: #fff !important;
        position: absolute;
        top: 50%;
        left: 50%;
        border-radius: 12px;
        transform: translate(-50%, -50%);
        width: 90%;
        max-width: 450px;
    }

    .btn-primary {
        height: 49px;
        border-radius: 10px;
        font-size: 16px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .form-label {
        font-size: 14px;
        font-family: 'Roboto', sans-serif;
        font-weight: 500;
    }

    .form-control {
        border: 1px solid #c5c5c5;
        font-size: 15px;
        border-radius: 5px;
        font-weight: 500;
        outline: none !important;
        box-shadow: none !important;
    }

    .form-control::placeholder {
        color: #BBB;
    }

    #password {
        border-right: none;
    }
    #togglePassword {
        border: 1px solid #BBB;
        border-left: none;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
    }
</style>

<body style="background:rgb(114,17,214)">
    <!--  SignIn  -->
    <div class="">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-md-6 col-lg-5 col-xl-5">
                    <form class="signin_sec shadow-sm" method="POST" action="{{ route('admin.login') }}">
                        @csrf
                        <div class="signin_form p-3  p-md-5 bg-white">
                            <div class="mb-5 text-center">
                                <a href="{{ route('home') }}">
                                    <img src="{{ getLogo($setting->site_logo) }}" width="150" alt="logo">
                                </a>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('auth.login.admin_email') }}</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="{{ __('auth.placeholder.enter_your_email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">{{ __('auth.login.admin_password') }}</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="{{ __('auth.placeholder.enter_your_password') }}" required>
                                    <button type="button" class="btn rounded"
                                        id="togglePassword">
                                        <i class="fas fa-eye-slash"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100">{{ __('Sign In') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function() {
            $('#togglePassword').on('click', function() {
                const passwordInput = $('#password');
                const icon = $(this).find('i');

                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                }
            });
        });
    </script>
    <!-- js file -->
    @include('frontend.layouts.script')
</body>

</html>
