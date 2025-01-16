@extends('user.layouts.app')
@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('setting', 'active')
@section('subscription', 'active')
@push('style')
<style>
.payment-methods .form-check {
    margin-bottom: 15px;
}

.payment-methods .form-check-label {
    font-size: 16px;
    padding-left: 10px;
    font-weight: normal;
    display: flex;
    align-items: center;
    cursor: pointer;
}

.payment-methods .form-check-input {
    margin-right: 10px;
    transform: scale(1.2); /* Make the radio button a bit larger */
}

</style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.subscription') }}</li>
@endsection

@section('content')
    <!-- ======================= Setting start  ============================ -->
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-xl-3">
                    @include('user.setting_sidebar')
                </div>
                <div class="col-xl-9">
                    <form class="checkout_form" action="{{route('user.process.payment')}}"
                        method="POST" class="rbt-profile-row rbt-default-form row row--15">
                        @csrf
                        <div class="card checkout-wrapper p-3">
                            <!-- Checkout Header -->
                            <div class="checkout-header mb-4">
                                <h3 class="">{{__('main.checkout')}}</h3>
                            </div>
                            <input type="hidden" name="plan_id" value="{{ $planId }}">
                            <!-- Payment Methods -->
                            <div class="payment-methods p-1 mb-3 rounded">
                                <h5 class="mb-3">{{__('main.payment_methods')}}</h5>
                                <div class="form-check">
                                    <!-- Stripe Payment Option -->
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="stripeRadio" value="stripe" checked>
                                    <label class="form-check-label" for="stripeRadio">
                                        <img src="{{asset('assets/stripe.png')}}" alt="Stripe"
                                                width="30" class="me-2 mx-1 rounded-circle">  {{__('main.pay_with_stripe')}}
                                    </label>
                                </div>
                                <div class="form-check">
                                    <!-- PayPal Payment Option -->
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="paypalRadio" value="paypal">
                                    <label class="form-check-label" for="paypalRadio">
                                        <img src="{{asset('assets/paypal.png')}}" alt="Stripe"
                                                width="30" class="me-2 mx-1 rounded-circle">  {{__('main.pay_with_paypal')}}
                                    </label>
                                </div>
                            </div>

                            <!-- Order Confirmation Button -->
                            <div class="">
                                <button class="btn btn-primary btn-lg" id="confirmOrderButton">{{__('main.proceed_to_payment')}}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================= Setting end  ============================ -->
@endsection

@push('script')


@endpush
