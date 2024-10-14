@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('contact', 'active')

@push('style')
    <style>
        .title_head {
            font-size: 16px;
            font-weight: 500;
        }
        .card_bg{
            border-radius: 15px;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.Support') }}</li>
@endsection

@section('content')

    <div class="content">
        <div class="container pt-3">
            <div class="row pb-3">
                <div class="col-12">
                    <div class="pt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card card_bg p-5">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <p class="title_head mb-0">{{ __('main.have_a_question') }}</p>
                                            <p class="title_head">{{ __('main.check_out_our_help_center') }}</p>
                                        </div>
                                        <div>
                                            <a href="{{route('frontend.help.center')}}"  target="_blank" class="btn btn-primary">
                                                {{ __('main.open_help_center') }} <i
                                                    class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card card_bg p-5">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <p class="title_head mb-0">
                                                {{ __('main.want_to_get_the_most_out_of_taponline') }}</p>
                                            <p class="title_head">
                                                {{ __('main.explore_helpful_tips_and_tricks_in_our_blog') }}</p>
                                        </div>
                                        <div>
                                            <a href="{{route('frontend.blogs')}}" target="_blank" class="btn btn-light border">
                                                {{ __('main.taponlink_blog') }} <i
                                                    class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row pt-3 pb-5">
                <h3>{{__('main.request_support')}}</h3>
                <div class="col-12">
                    <div class="pt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class=" border p-3">
                                    <div class="">
                                        <div>
                                            <p class="title_head mb-0">{{ __('main.contact_taponlink') }}</p>
                                            <p class="text-muted"><i class="fa-solid fa-circle-info"></i> {{ __('main.for_bugs_suggestions_feedback_and_other') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5>{{__('main.submit_an_issue')}}</h5>
                                <form action="">
                                    <div>
                                        <textarea name="" id="" class="form-control" cols="5" rows="5" placeholder="{{ __('main.describe_your_issue_concern_or_suggestion_here_to_get_in_touch_with_our_support_team') }}">
                                        </textarea>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-3">
                                        <div>

                                        </div>
                                        <div>
                                            <button class="btn btn-primary">
                                                {{__('main.Submit')}}
                                            </button>
                                        </div>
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
@endpush
