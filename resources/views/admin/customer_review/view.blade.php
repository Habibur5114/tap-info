@extends('admin.layouts.master')

@section('testimonial', 'active')
@section('title') {{ $data['title'] ?? '' }} @endsection

@push('style')

@endpush
@section('content')
<div class="content-wrapper">
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h3 class="card-title"> {{ __('main.review_view') }}</h3>
                                </div>
                                <div class="col-6">
                                    <div class="float-right">
                                        <a href="{{ route('admin.customer-review.index') }}"
                                            class="btn btn-primary btn-gradient btn-sm">{{ __('main.back') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0 table-responsive p-4">
                            <table class="table">
                                <tr>
                                    <td>{{__('main.platform')}} : </td>
                                    <td>{{ $testimonial->platform }}</td>
                                </tr>
                                <tr>
                                    <td>{{__('main.message')}}</td>
                                    <td>{{$testimonial->body}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('main.status')}} :</td>
                                    <td>
                                        @if ($testimonial->status == 1)
                                            <span class="text-success">{{__('main.published')}}</span>
                                        @else
                                            <span class="text-danger">{{__('main.unpublished')}}</span>
                                        @endif

                                    </td>
                                </tr>
                            </table>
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



