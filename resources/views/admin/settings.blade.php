@extends('admin.layouts.master')


@section('settings_menu', 'menu-open')
@section('general', 'active')

@section('title') {{ __($data['title'] ?? '') }} @endsection

@push('style')
@endpush

@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    @if (Session::get('success'))
                        <div class="col-lg-12">
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ Session::get('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    @endif
                    <div class="col-lg-12">
                        <form action="{{ route('admin.settings.general_store') }}" method="post"
                            enctype="multipart/form-data" id="settingUpdate">
                            @csrf
                            <div class="">
                                <div class="">
                                    <h5 class="">{{ __($data['title'] ?? '') }}</h5>
                                </div>
                                <div class="">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">{{ __('main.Site Settings') }}</h3>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-lg-3">
                                                            <img src="{{ getLogo($setting->site_logo) }}" height="50px" />
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.site_logo') }} <span
                                                                        class="text-danger">
                                                                        ({{ __('Recommended size : 180x60') }})</span>
                                                                </label>
                                                                <input type="file" class="form-control" name="site_logo"
                                                                    placeholder="{{ __('main.site_logo') }}..."
                                                                    accept=".png,.jpg,.jpeg,.gif,.svg" />
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3">
                                                            <img src="{{ getLogo($setting->admin_logo) }}" height="50px" />

                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.admin_logo') }} <span
                                                                        class="text-danger">({{ __('Recommended size : 180x60') }})</span>
                                                                </label>
                                                                <input type="file" class="form-control" name="admin_logo"
                                                                    placeholder="{{ __('main.admin_logo') }}..."
                                                                    accept=".png,.jpg,.jpeg,.gif,.svg" />
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3">

                                                            <img src="{{ getSeoImage($setting->seo_image) }}"
                                                                height="50px" />

                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.seo_image') }} <span
                                                                        class="text-danger">
                                                                        ({{ __('Recommended size : 728x680') }})</span>
                                                                </label>
                                                                <input type="file" class="form-control" name="seo_image"
                                                                    placeholder="{{ __('main.seo_image') }}..."
                                                                    accept=".png,.jpg,.jpeg,.gif,.svg" />
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-3">
                                                            @if ($setting->favicon)
                                                                <img src="{{ getIcon($setting->favicon) }}"
                                                                    height="50px" />
                                                            @endif
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.favicon') }} <span
                                                                        class="text-danger">
                                                                        ({{ __('Recommended size : 200x200') }})</span>
                                                                </label>
                                                                <input type="file" class="form-control" name="favicon"
                                                                    placeholder="{{ __('main.favicon') }}..."
                                                                    accept=".png,.jpg,.jpeg,.gif,.svg" />
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-3">
                                                            @if ($setting->help_center_image)
                                                                <img src="{{ getIcon($setting->help_center_image) }}"
                                                                    height="50px" />
                                                            @endif
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.help_center') }}
                                                                    <span
                                                                        class="text-danger">
                                                                        ({{ __('Recommended size : 1920x380') }})</span>
                                                                </label>
                                                                <input type="file" class="form-control"
                                                                    name="help_center_image"
                                                                    placeholder="{{ __('main.help_center') }}..."
                                                                    accept=".png,.jpg,.jpeg,.gif,.svg" />
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6"></div>

                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.app_name') }}</label>
                                                                <input type="text" class="form-control" name="app_name"
                                                                    value="{{ config('app.name') }}"
                                                                    placeholder="{{ __('main.app_name') }}..." readonly>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{ __('main.site_title') }}
                                                                    <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" name="site_name"
                                                                    value="{{ $setting->site_name }}"
                                                                    placeholder="{{ __('main.site_title') }}..." required>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{ __('main.seo_meta_description') }}
                                                                    <span class="text-danger">*</span></label>
                                                                <textarea class="form-control" name="seo_meta_desc" rows="3"
                                                                    placeholder="{{ __('main.seo_meta_description') }}" style="height: 120px !important;" required>{{ $setting->seo_meta_description }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.seo_keywords') }}
                                                                    <span class="text-danger">*</span></label>
                                                                <textarea class="form-control required" name="meta_keywords" rows="3"
                                                                    placeholder="{{ __('main.seo_keywords (Keyword 1, Keyword 2)') }}" style="height: 120px !important;" required>{{ $setting->seo_keywords }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('main.copy_right_text') }}</label>
                                                                <textarea class="form-control required" name="copyright_text" rows="3"
                                                                    placeholder="{{ __('main.copy_right_text') }}" style="height: 120px !important;" required>{{ $setting->copyright_text }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('main.invoice_footer_text') }}</label>
                                                                <textarea class="form-control required" name="invoice_footer_text" rows="3"
                                                                    placeholder="{{ __('main.invoice_footer_text') }}" style="height: 120px !important;" required>{{ $setting->invoice_footer_text }}</textarea>
                                                            </div>
                                                        </div>
                                                        {{-- <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('Main Motto') }}</label>
                                                                <textarea class="form-control required" name="main_motto" rows="3" placeholder="{{ __('Main moto') }}"
                                                                    style="height: 120px !important;" required>{{ $setting->main_motto }}</textarea>
                                                            </div>
                                                        </div> --}}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- email setting --}}
                                        {{-- <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">Email Configuration Settings
                                                    </h3>
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('Mailer Host') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="mail_host" value="{{ $setting->host }}"
                                                                    placeholder="{{ __('Mailer Host') }}...">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('Mailer Port') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="mail_port" value="{{ $setting->port }}"
                                                                    placeholder="{{ __('Mailer Port') }}...">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('Mailer Encryption') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="mail_encryption"
                                                                    value="{{ $setting->encryption }}"
                                                                    placeholder="{{ __('Mailer Encryption') }}...">
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('Mailer Username') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="mail_username"
                                                                    value="{{ $setting->username }}"
                                                                    placeholder="{{ __('Mailer Username') }}...">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('Mailer Password') }}</label>
                                                                <input type="password" class="form-control"
                                                                    name="mail_password"
                                                                    value="{{ $setting->password }}"
                                                                    placeholder="{{ __('Mailer Password') }}...">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}

                                        {{-- Socail Login setup --}}
                                        <div class="col-lg-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">{{ __('main.social_login') }}</h3>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h3 class="card-title">{{ __('main.google_settings') }}</h3>
                                                                </div>
                                                                <div class="card-body">

                                                                    <div class="row">
                                                                        <div class="col-lg-12">
                                                                            <div class="mb-3">
                                                                                <label
                                                                                    class="form-label required">{{ __('main.google_login_enable') }}</label>
                                                                                <select type="text"
                                                                                    class="form-select form-control"
                                                                                    placeholder="Enable Google login"
                                                                                    id="select-tags-advanced"
                                                                                    name="login_with_google">
                                                                                    <option value="1"
                                                                                        {{ $setting->login_with_google == '1' ? 'selected' : '' }}>
                                                                                        {{ __('main.on') }}</option>
                                                                                    <option value="0"
                                                                                        {{ $setting->login_with_google == '0' ? 'selected' : '' }}>
                                                                                        {{ __('main.off') }}</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <div class="mb-3">
                                                                                <label
                                                                                    class="form-label">{{ __('main.client_id') }}</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="google_client_id"
                                                                                    value="{{ $setting->google_client_id }}"
                                                                                    placeholder="{{ __('main.client_id') }}...">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <div class="mb-3">
                                                                                <label
                                                                                    class="form-label">{{ __('main.secret') }}</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="google_client_secret"
                                                                                    value="{{ $setting->google_client_secret }}"
                                                                                    placeholder="{{ __('main.secret') }}...">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <div class="mb-3">
                                                                                <label
                                                                                    class="form-label">{{ __('main.redirect_link') }}</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="google_callback_url"
                                                                                    value="{{ $setting->google_callback_url }}"
                                                                                    placeholder="{{ __('main.redirect_link') }}...">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h3 class="card-title">{{ __('main.facebook_settings') }}</h3>
                                                                </div>
                                                                <div class="card-body">

                                                                    <div class="row">
                                                                        <div class="col-lg-12">
                                                                            <div class="mb-3">
                                                                                <label
                                                                                    class="form-label required">{{ __('Facebook login Enable') }}</label>
                                                                                <select type="text"
                                                                                    class="form-select form-control"
                                                                                    placeholder="Select a payment mode"
                                                                                    id="select-tags-advanced"
                                                                                    name="login_with_facebook">
                                                                                    <option value="1"
                                                                                        {{ $setting->login_with_facebook == '1' ? 'selected' : '' }}>
                                                                                        {{ __('main.on') }}</option>
                                                                                    <option value="0"
                                                                                        {{ $setting->login_with_facebook == '0' ? 'selected' : '' }}>
                                                                                        {{ __('main.off') }}</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <div class="mb-3">
                                                                                <label
                                                                                    class="form-label required">{{ __('main.client_id') }}</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="facebook_client_id"
                                                                                    value="{{ $setting->facebook_client_id }}"
                                                                                    placeholder="{{ __('main.client_key') }}...">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <div class="mb-3">
                                                                                <label
                                                                                    class="form-label">{{ __('main.secret') }}</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="facebook_client_secret"
                                                                                    value="{{ $setting->facebook_client_secret }}"
                                                                                    placeholder="{{ __('main.secret') }}...">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-12">
                                                                            <div class="mb-3">
                                                                                <label
                                                                                    class="form-label">{{ __('main.redirect_link') }}</label>
                                                                                <input type="text" class="form-control"
                                                                                    name="facebook_callback_url"
                                                                                    value="{{ $setting->facebook_callback_url }}"
                                                                                    placeholder="{{ __('main.redirect_link') }}...">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        {{-- paypal setting --}}
                                        <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">{{__('main.paypal_settings')}}</h3>
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{ __('main.status') }}</label>
                                                                <select type="text" class="form-select form-control"
                                                                    placeholder="{{ __('Select a paypal status') }}"
                                                                    id="select-tags-advanced" name="paypal_status">
                                                                    <option value="on"
                                                                        {{ $config[12]->config_value == 'on' ? 'selected' : '' }}>
                                                                        {{ __('main.on') }}</option>
                                                                    <option value="off"
                                                                        {{ $config[12]->config_value == 'off' ? 'selected' : '' }}>
                                                                        {{ __('main.off') }}</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{ __('main.mode') }}</label>
                                                                <select type="text" class="form-select form-control"
                                                                    placeholder="Select a payment mode"
                                                                    id="select-tags-advanced" name="paypal_mode">
                                                                    <option value="sandbox"
                                                                        {{ $config[3]->config_value == 'sandbox' ? 'selected' : '' }}>
                                                                        {{ __('main.sandbox') }}</option>
                                                                    <option value="live"
                                                                        {{ $config[3]->config_value == 'live' ? 'selected' : '' }}>
                                                                        {{ __('main.live') }}</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('main.client_key') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="paypal_client_key"
                                                                    value="{{ $config[4]->config_value }}"
                                                                    placeholder="{{ __('main.client_key') }}...">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.secret') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="paypal_secret"
                                                                    value="{{ $config[5]->config_value }}"
                                                                    placeholder="{{ __('main.secret') }}...">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- strip setting --}}
                                        <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">{{__('main.stripe_settings')}}</h3>
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{ __('main.status') }}</label>
                                                                <select type="text" class="form-select form-control"
                                                                    placeholder="{{ __('Select a striple status') }}"
                                                                    id="select-tags-advanced" name="stripe_status">
                                                                    <option value="on"
                                                                        {{ $config[13]->config_value == 'on' ? 'selected' : '' }}>
                                                                        {{ __('main.on') }}</option>
                                                                    <option value="off"
                                                                        {{ $config[13]->config_value == 'off' ? 'selected' : '' }}>
                                                                        {{ __('main.off') }}</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{ __('main.mode') }}</label>
                                                                <select type="text" class="form-select form-control"
                                                                    placeholder="Select a payment mode"
                                                                    id="select-tags-advanced" name="paypal_mode">
                                                                    <option value="sandbox"
                                                                        {{ $config[3]->config_value == 'sandbox' ? 'selected' : '' }}>
                                                                        {{ __('main.sandbox') }}</option>
                                                                    <option value="live"
                                                                        {{ $config[3]->config_value == 'live' ? 'selected' : '' }}>
                                                                        {{ __('main.live') }}</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{__('main.publishable_key')}}</label>
                                                                <input type="text" class="form-control"
                                                                    name="stripe_publishable_key"
                                                                    value="{{ $config[9]->config_value }}"
                                                                    placeholder="{{__('main.publishable_key')}}...">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{ __('main.secret') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="stripe_secret"
                                                                    value="{{ $config[10]->config_value }}"
                                                                    placeholder="{{ __('main.secret') }}...">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- General Settings --}}
                                        <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">{{__('main.general_settings')}}</h3>
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        {{-- <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label class="form-label required"
                                                                    for="timezone">{{ __('Timezone') }}</label>
                                                                <select name="timezone" id="timezone"
                                                                    class="form-control" required>
                                                                    @foreach (timezone_identifiers_list() as $timezone)
                                                                        <option value="{{ $timezone }}"
                                                                            {{ $config[2]->config_value == $timezone ? ' selected' : '' }}>
                                                                            {{ $timezone }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('timezone')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div> --}}
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label class="form-label required"
                                                                    for="currency">{{ __('Currency') }}</label>
                                                                <select name="currency" id="currency"
                                                                    class="form-control" required>
                                                                    @foreach ($currencies as $currency)
                                                                        <option value="{{ $currency->iso_code }}"
                                                                            {{ $config[1]->config_value == $currency->iso_code ? ' selected' : '' }}>
                                                                            {{ $currency->name }}
                                                                            ({{ $currency->symbol }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                @error('currency')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.email') }}</label>
                                                                <input type="email" name="email" class="form-control"
                                                                    value="{{ $setting->email }}">
                                                                @error('email')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('main.support_email') }}</label>
                                                                <input type="support_email" name="support_email"
                                                                    class="form-control"
                                                                    value="{{ $setting->support_email }}">
                                                                @error('support_email')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.phone') }}</label>
                                                                <input type="phone_no" name="phone_no"
                                                                    class="form-control"
                                                                    value="{{ $setting->phone_no }}">
                                                                @error('phone_no')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('main.office_address') }}</label>
                                                                <textarea class="form-control" name="office_address" cols="1" rows="2">{{ $setting->address }}</textarea>
                                                                @error('office_address')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('main.map_link') }} <span
                                                                        class="text-info">(Embed Link)</span></label>
                                                                <input type="map_link" name="map_link"
                                                                    class="form-control"
                                                                    value="{{ $setting->map_link }}">
                                                                @error('map_link')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Rechaptcha --}}
                                        <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">{{__('main.recaptcha_settings')}}</h3>
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{ __('Recaptcha Enable') }}</label>
                                                                <select type="text" class="form-select form-control"
                                                                    id="select-tags-advanced" name="google_recaptcha3">
                                                                    <option value="1"
                                                                        {{ $setting->google_recaptcha3 == '1' ? 'selected' : '' }}>
                                                                        {{ __('main.on') }}</option>
                                                                    <option value="0"
                                                                        {{ $setting->google_recaptcha3 == '0' ? 'selected' : '' }}>
                                                                        {{ __('main.off') }}</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{ __('Recaptcha Site Key') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="recaptcha_site_key"
                                                                    value="{{ $setting->recaptcha_site_key }}"
                                                                    placeholder="{{ __('Recaptcha Site Key') }}...">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label required">{{ __('main.recaptcha_secret_key') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="recaptcha_secret_key"
                                                                    value="{{ $setting->recaptcha_secret_key }}"
                                                                    placeholder="{{ __('main.recaptcha_secret_key') }}...">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- order --}}
                                        <div class="col-lg-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">{{ __('main.product_order_settings') }}</h3>
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <label
                                                                            class="form-label required">{{ __('main.default_shipping_cost') }} ({{ $config[1]->config_value ?? '' }})</label>
                                                                        <input type="text" class="form-control"
                                                                            name="default_shipping_cost"
                                                                            value="{{ $setting->default_shipping_cost }}"
                                                                            placeholder="{{ __('main.default_shipping_cost') }}...">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                     <div class="mb-3">
                                                                         <label
                                                                             class="form-label required">{{ __('main.default_payment_fee') }} ({{ $config[1]->config_value ?? '' }})</label>
                                                                         <div class="input-group">
                                                                             <input type="text" class="form-control"
                                                                                 name="default_payment_fee"
                                                                                 value="{{ $setting->default_payment_fee }}"
                                                                                 placeholder="{{ __('main.default_payment_fee') }}...">
                                                                             <span class="input-group-text">%</span>
                                                                         </div>
                                                                     </div>

                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="mb-3">
                                                                        <label
                                                                            class="form-label required">{{ __('main.default_vat') }} ({{ $config[1]->config_value ?? '' }})</label>
                                                                        <div class="input-group">
                                                                            <input type="text" class="form-control"
                                                                                name="default_vat"
                                                                                value="{{ $setting->default_vat }}"
                                                                                placeholder="{{ __('main.default_vat') }}...">
                                                                            <span class="input-group-text">%</span>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label
                                                                            class="form-label">{{ __('main.compatibility') }}</label>
                                                                        <textarea class="form-control summernote" id="summernote" name="compatibility" rows="3"
                                                                            placeholder="{{ __('main.compatibility') }}" style="height: 120px !important;">{{ $setting->compatibility }}</textarea>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label
                                                                            class="form-label">{{ __('main.shipping_and_return') }}</label>
                                                                        <textarea class="form-control summernote" id="summernote" name="shipping_and_return" rows="3"
                                                                            placeholder="{{ __('main.shipping_and_return') }}" style="height: 120px !important;">{{ $setting->shipping_and_return }}</textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">OCR Setting(card Scan)</h3>
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('API Key') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="ocr_api_key"
                                                                    value="{{ $setting->ocr_api_key }}"
                                                                    placeholder="{{ __('API Key') }}...">
                                                                @error('ocr_api_key')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                                <small class="form-text text-muted mt-2">
                                                                    To get your API key, please register at
                                                                    <a href="https://ocr.space/ocrapi" target="_blank" rel="noopener noreferrer">
                                                                        ocr.space API
                                                                    </a>.
                                                                    After signing up, paste your API key here.
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Social --}}
                                        {{-- <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">Social URL</h3>
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('Facebook URL') }}</label>
                                                                <input type="url" class="form-control"
                                                                    name="facebook_url"
                                                                    value="{{ $setting->facebook_url }}"
                                                                    placeholder="{{ __('Facebook URL') }}...">
                                                                @error('facebook_url')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('Youtube Url') }}</label>
                                                                <input type="url" class="form-control"
                                                                    name="youtube_url"
                                                                    value="{{ $setting->youtube_url }}"
                                                                    placeholder="{{ __('Youtube Url') }}...">
                                                                @error('youtube_url')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label class="form-label">{{ __('Twitter Url') }}</label>
                                                                <input type="url" class="form-control"
                                                                    name="twitter_url"
                                                                    value="{{ $setting->twitter_url }}"
                                                                    placeholder="{{ __('Twitter Url') }}...">
                                                                @error('twitter_url')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('Linkedin url') }}</label>
                                                                <input type="url" class="form-control"
                                                                    name="linkedin_url"
                                                                    value="{{ $setting->linkedin_url }}"
                                                                    placeholder="{{ __('Linkedin url') }}...">
                                                                @error('linkedin_url')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('Telegram url') }}</label>
                                                                <input type="url" class="form-control"
                                                                    name="telegram_url"
                                                                    value="{{ $setting->telegram_url }}"
                                                                    placeholder="{{ __('Linkedin url') }}...">
                                                                @error('telegram_url')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('WhatsApp Number') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="whatsapp_number"
                                                                    value="{{ $setting->whatsapp_number }}"
                                                                    placeholder="{{ __('WhatsApp Number') }}...">
                                                                @error('whatsapp_number')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}
                                        {{-- Google Settings --}}
                                        {{-- <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">Google Login</h3>
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('Google client id') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="google_client_id"
                                                                    value="{{ $setting->google_client_id }}"
                                                                    placeholder="{{ __('Google client id') }}...">
                                                                @error('google_client_id')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('Google client secret') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="google_client_secret"
                                                                    value="{{ $setting->google_client_secret }}"
                                                                    placeholder="{{ __('Google client secret') }}...">
                                                                @error('google_client_secret')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}
                                        {{-- {{ __('main.facebook_settings') }} --}}
                                        {{-- <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">Facebook Login</h3>
                                                </div>
                                                <div class="card-body">

                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('Facebook client id') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="facebook_client_id"
                                                                    value="{{ $setting->facebook_client_id }}"
                                                                    placeholder="{{ __('Facebook client id') }}...">
                                                                @error('facebook_client_id')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label
                                                                    class="form-label">{{ __('Facebook client secret') }}</label>
                                                                <input type="text" class="form-control"
                                                                    name="facebook_client_secret"
                                                                    value="{{ $setting->facebook_client_secret }}"
                                                                    placeholder="{{ __('Facebook client secret') }}...">
                                                                @error('facebook_client_secret')
                                                                    <span
                                                                        class="help-block text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                                <div class="">
                                    <div class="row">
                                        <div class="col-md-12 text-center mt-3 mb-3">
                                            <button type="submit" class="btn btn-success"
                                                id="updateButton">{{ __('main.update') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
@endsection

@push('script')
    <script>
        const form = document.getElementById("settingUpdate");
        const submitButton = form.querySelector("button[type='submit']");

        form.addEventListener("submit", function() {

            $("#updateButton").html(`
                <span id="">
                    <span class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="true"></span>
                    Updating Setting...
                </span>
            `);

            submitButton.disabled = true;

        });
    </script>
@endpush
