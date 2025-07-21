@extends('user.layouts.app')
@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')
@section('content')
    <div class="content">
        <div class="container-fluid">

            <div class="d-none d-md-block d-lg-block text-center pt-3">
                <h4 class="mb-0 fs-4 fw-bold text-muted">{{__('main.welcome_cards_page')}}</h4>
            </div>

            <div class="grid_card pt-3">
                <div
                    class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-3 row-cols-lg-3 row-cols-xl-5 d-flex justify-content-center">
                    @foreach ($cards as $card)
                        <div class="col mb-5">
                            <div class="card h-100 position-relative">
                                <div
                                    class="card_header {{ $card->template_id == '2' ? 'card_shape2' : '' }} {{ $card->template_id == '3' ? 'card_shape3' : '' }}">
                                    <div class="card_profile h-100" style="background: {{ $card->card_color }} !important;">
                                        @if ($card->cover_image)
                                            <a href="{{ route('user.card.cardSettings', $card->url_alias) }}">
                                                <img src="{{ asset($card->cover_image) }}" class="img-fluid"
                                                    alt="{{ $card->first_name }} {{ $card->last_name }}">
                                            </a>
                                        @endif
                                    </div>
                                    @if ($card->template_id == '1')
                                        <div class="shape_divider position-relative">
                                            <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57"
                                                xmlns="http://www.w3.org/2000/svg" class="css-1a7aau">
                                                <path clip-rule="evenodd"
                                                    d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                                    fill="white" fill-rule="evenodd"></path>
                                                <path clip-rule="evenodd"
                                                    d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                                    fill="white" fill-rule="evenodd"></path>
                                                <path clip-rule="evenodd"
                                                    d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z"
                                                    fill="{{ $card->card_color }}" fill-rule="evenodd"></path>
                                            </svg>
                                            <div class="logo_1 position-absolute">
                                                <img src="{{ $card->profile_image ? asset($card->profile_image) : asset('assets/images/user.jpg') }}"
                                                    width="50" class="rounded"
                                                    alt="{{ $card->first_name }} {{ $card->last_name }}">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                @if ($card->template_id == '2')
                                    <div class="logo_2 text-right">
                                        <img src="{{ $card->profile_image ? asset($card->profile_image) : asset('assets/images/user.jpg') }}"
                                            width="70" class="rounded-pill"
                                            alt="{{ $card->first_name }} {{ $card->last_name }}">
                                    </div>
                                @endif
                                <div
                                    class="card_info {{ $card->template_id == '3' ? 'template_3' : '' }} {{ $card->template_id == '2' ? '' : 'mt-4' }}">
                                    @if ($card->template_id == '3')
                                        <div class="logo_3 mb-3 text-center">
                                            <img src="{{ $card->profile_image ? asset($card->profile_image) : asset('assets/images/user.jpg') }}"
                                                width="60" class="rounded-pill"
                                                alt="{{ $card->first_name }} {{ $card->last_name }}">
                                        </div>
                                    @endif
                                    <div class="">
                                        <a href="{{ route('user.card.cardSettings', $card->url_alias) }}"
                                            class="name stretched-link">
                                            {{ $card->first_name }} {{ $card->last_name }}
                                        </a>
                                    </div>
                                    <div class="accreditations">{{ $card->location ?? '' }}</div>
                                    <div class="title">{{ $card->company ?? '' }}</div>
                                    <div class="department">{{ $card->job_title ?? '' }}</div>
                                </div>
                                <div class="card-footer mt-auto">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="name">{{ $card->card_name ?? '' }}</div>
                                        <div class="date d-flex align-items-center">
                                            <img src="{{ asset('assets/images/icons/calendar.svg') }}" alt="Calendar">
                                            {{ date('M d, Y', strtotime($card->created_at)) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card mt-2 p-2"> <a href="{{ route('user.card.cardSettings', $card->url_alias) }}">Manage your vcard</a> </div>
                        
                            
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-center mt-5 mb-5">
                    <a href="{{ route('user.card.create') }}" class="btn btn-primary rounded-2 px-5 py-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-plus">
                            <path d="M5 12h14" />
                            <path d="M12 5v14" />
                        </svg>
                        {{__('main.new_card')}}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
