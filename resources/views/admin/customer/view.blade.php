@extends('admin.layouts.master')
@section('customer', 'active')
@section('title') {{ $data['title'] ?? '' }} @endsection

@push('style')
    <style>
        td {
            width: 0;
        }
        .table td{
            border: none;
        }
    </style>
@endpush
@php
    $user = $data['user'];
    $cards = $data['cards'];
    $localLanguage = Session::get('languageName');

    $today = \Carbon\Carbon::today();
    $validDate = \Carbon\Carbon::parse($user->current_pan_valid_date);
    $day = $today->diffInDays($validDate, false);
    $day = $day < 0 ? 0 : $day;
@endphp

@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row d-flex justify-content-center">
                    <div class="col-xl-8">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h3 class="card-title"> {{ __('main.customer_view') }}</h3>
                                    </div>
                                    <div class="col-6">
                                        <div class="float-right">
                                            <a href="{{ route('admin.customer.index') }}"
                                                class="btn btn-primary btn-sm">{{ __('main.back') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-0 table-responsive p-4">
                                <table class="table">
                                    <tr class="">
                                        <td colspan="2">
                                            <img src="{{ getProfile($user->image) }}" width="100" class="" alt="{{ $user->name }} {{ $user->last_name }}">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:30%;"><strong>{{ __('main.name') }}:</strong></td>
                                        <td>{{ $user->name }} {{ $user->last_name }}</td>
                                    </tr>
                                    <tr>
                                        <td  style="width:30%;"><strong>{{ __('main.email') }}:</strong></td>
                                        <td><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></td>
                                    </tr>
                                    @if ($user->phone)
                                        <tr>
                                            <td  style="width:30%;"><strong>{{ __('main.phone') }}:</strong></td>
                                            <td><a href="tel:{{ $user->phone }}">+{{ $user->dial_code }}{{ $user->phone }}</a></td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td  style="width:30%;"><strong>{{ __('main.status') }}:</strong></td>
                                        <td>
                                            @if ($user->status == 1)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if ($user->address)
                                        <tr>
                                            <td  style="width:30%;"><strong>{{ __('main.address') }}:</strong></td>
                                            <td>{{ $user->address }}</td>
                                        </tr>
                                    @endif
                                    @if ($user->current_pan_id)
                                        <tr>
                                            <td  style="width:30%;"><strong>{{ __('main.current_plan') }}:</strong></td>
                                            <td>{{ $user->userPlan->name }}</td>
                                        </tr>
                                    @endif
                                    @if ($user->current_pan_valid_date)
                                        <tr>
                                            <td  style="width:30%;"><strong>{{ __('main.plan_validity') }}:</strong></td>
                                            <td>{{ $day }} Days</td>
                                        </tr>
                                    @endif
                                    @if (isset($user->card) && count($user->card) > 0)
                                        <tr>
                                            <td  style="width:30%;"><strong>{{ __('main.total_cards') }}:</strong></td>
                                            <td>{{ count($user->card) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td  style="width:30%;"><strong>Last OTP</strong></td>
                                        <td>{{ $user->verification_code }}</td>
                                    </tr>

                                </table>
                            </div>

                        </div>

                        @if (isset($cards) && count($cards) > 0)
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">{{__('main.cards')}}</h4>
                            </div>
                            <div class="card-body">
                                <div class="card-body p-0 table-responsive">
                                    <table id="dataTables" class="table table-hover jsgrid-table">
                                        <thead>
                                            <tr>
                                                <th>{{ __('main.sl') }}</th>
                                                <th>{{__('main.image')}}</th>
                                                <th>{{__('main.card_name')}}</th>
                                                <th>{{__('main.link')}}</th>
                                                <th>{{__('main.views')}}</th>
                                                <th>{{__('main.date')}}</th>
                                                <th>{{__('main.status')}}</th>
                                                <th>{{__('main.actions')}}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($cards as $card)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td>
                                                    <img src="{{ getProfile($card->profile_image) }}" height="50" width="50"
                                                    class="rounded-pill" alt="">
                                                </td>
                                                <td>{{$card->first_name ?? ''}}&nbsp;{{$card->last_name ?? ''}}</td>
                                                <td><a href="{{route('card.preview', $card->url_alias)}}" class="text-info" target="_blank">{{$card->url_alias}}</a></td>
                                                <td>{{$card->analytics_count ?? 0}}</td>
                                                <td>{{date('d F, Y',strtotime($card->created_at))}}</td>
                                                <td>
                                                    <span class="text-{{$card->status == '1' ? 'success' : 'danger' }} pl-2">
                                                        {{$card->status == '1' ? __('main.active') : __('main.inactive') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{route('card.preview', $card->url_alias)}}" class="btn btn-info" target="_blank">{{__('main.preview')}}</a>
                                                    {{-- <div class="dropdown">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm" type="button"
                                                            data-toggle="dropdown" aria-expanded="false">
                                                            {{__('main.actions')}}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a href="#" target="_blank" class="dropdown-item">{{__('main.preview')}}</a>
                                                            <a href="#"
                                                                onclick="return confirm('Are you sure to change status?')"
                                                                class="dropdown-item">{{__('main.active')}}</a>
                                                            <a href="#" id="deleteData" class="dropdown-item text-danger">{{__('main.delete')}}</a>
                                                        </div>
                                                    </div> --}}
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
