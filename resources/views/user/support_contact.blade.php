@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('support', 'active')

@push('style')
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.Support') }}</li>
@endsection

@section('content')

    <div class="content">
        <div class="container pt-3">
            <div class="row">
                <div class="col-12">
                    <div class="pt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card card_bg p-4 mb-3 mb-md-4">
                                    <div class="">
                                        <div>
                                            <p class="title_head mb-0">{{ __('main.have_a_question') }}</p>
                                            <p class="title_head">{{ __('main.check_out_our_help_center') }}</p>
                                        </div>
                                        <div>
                                            <a href="{{ route('frontend.help.center') }}" target="_blank"
                                                class="btn btn-primary">
                                                {{ __('main.open_help_center') }}
                                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card card_bg p-4">
                                    <div class="">
                                        <div>
                                            <p class="title_head mb-0">
                                                {{ __('main.want_to_get_the_most_out_of_taponline') }}</p>
                                            <p class="title_head">
                                                {{ __('main.explore_helpful_tips_and_tricks_in_our_blog') }}</p>
                                        </div>
                                        <div>
                                            <a href="{{ route('frontend.blogs') }}" target="_blank"
                                                class="btn btn-light border">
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
            <div class="row pt-3 pb-5">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('main.contact_taponlink') }}</h4>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-0"><i class="fa-solid fa-circle-info"></i>
                                {{ __('main.for_bugs_suggestions_feedback_and_other') }}</p>
                            <p class="text-muted text-sm">{{ __('main.submit_an_issue') }}</h5>
                            <form action="">
                                <div>
                                    <textarea name="" id="" class="form-control" cols="5" rows="5"
                                        placeholder="{{ __('main.describe_your_issue_concern_or_suggestion_here_to_get_in_touch_with_our_support_team') }}"
                                        required></textarea>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-3">
                                    <div>

                                    </div>
                                    <div>
                                        <button class="btn btn-primary">
                                            {{ __('main.Submit') }}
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



@endsection

@push('script')
@endpush
