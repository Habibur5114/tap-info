@extends('user.layouts.app')
@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('analytics', 'active')
@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        .analytics_filter {
            max-width: 300px;
            width: 100%;
            padding: 15px !important;
        }

        .analytics_filter .form-check {
            padding-bottom: 8px;
        }

        .analytics_filter .form-check-label {
            font-size: 14px !important;
            font-weight: 500 !important;
        }

        .analytics_cards {
            grid-column-gap: 20px;
            grid-row-gap: 20px;
            border-radius: 12px;
            display: flex;
            width: 713px;
        }

        .analytics_cards .card {
            max-width: 250px !important;
            width: 100%;
            margin: 0;
        }

        .analytics_views {
            overflow: auto;
        }

        ul {
            margin: 0;
            list-style: none;
            padding: 0;
        }
    </style>
@endpush
@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.analytics') }}</li>
@endsection
@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="card">
                <div class="card-header">
                    <div class="d-sm-flex justify-content-center align-items-center justify-content-sm-between">
                        <div class="mb-3 mb-sm-0">
                            <form action="{{ route('user.analytics.index') }}" method="get" id="analyticsForm">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="mr-3">
                                        <select name="duration_type" id="duration_type" class="form-control">
                                            <option value="">Select Duration</option>
                                            <option value="daily"
                                                {{ request('duration_type') == 'daily' ? 'selected' : '' }}>
                                                {{ __('main.daily') }}</option>
                                            <option value="weekly"
                                                {{ request('duration_type') == 'weekly' ? 'selected' : '' }}>
                                                {{ __('main.weekly') }}</option>
                                            <option value="monthly"
                                                {{ request('duration_type') == 'monthly' ? 'selected' : '' }}>
                                                {{ __('main.monthly') }}</option>
                                        </select>
                                    </div>
                                    <div class="">
                                        <input type="text" name="date" id="date" class="form-control date"
                                            placeholder="Select Date" value="{{ request('date') }}">
                                    </div>
                                </div>
                            </form>

                        </div>
                        <div class="justify-content-center">
                            <div class="filter_analytics text-center">
                                <button type="button" class="btn btn-light" data-toggle="dropdown" aria-expanded="true"
                                    data-bs-auto-close="outside">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-list-filter">
                                        <path d="M3 6h18" />
                                        <path d="M7 12h10" />
                                        <path d="M10 18h4" />
                                    </svg>
                                    {{ __('main.filters') }}
                                </button>
                                <div class="dropdown-menu analytics_filter dropdown-menu-right">
                                    <div class="mb-3 overflow-hidden">
                                        <h5 class="card-title text-muted">{{ __('main.card') }}</h5>
                                    </div>
                                    <form action="#" method="post">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="card[]" value=""
                                                id="card_1">
                                            <label class="form-check-label" for="card_1">
                                                Personal
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="card[]" value=""
                                                id="card_2">
                                            <label class="form-check-label" for="card_2">
                                                Tashaa Mcgowana
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="card[]" value=""
                                                id="card_3">
                                            <label class="form-check-label" for="card_3">
                                                Daniela Riddlea
                                            </label>
                                        </div>

                                        <div class="mt-4">
                                            <button type="submit"
                                                class="btn btn-primary w-100 text-md ">{{ __('main.apply') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="d-sm-flex align-items-center justify-content-between">
                        <div class="mb-3 mb-sm-0">
                            <h4 class="card-title w-100">
                                {{ __('main.analytics_overview') }}
                            </h4>
                            <p class="m-0">
                                <small>
                                    <svg viewBox="0 0 20 20" width="15" height="15" focusable="false"
                                        class="chakra-icon css-7b7hq6">
                                        <path
                                            d="M13.4333 6.1238C13.4333 6.53489 13.27 6.92914 12.9793 7.21982C12.6887 7.5105 12.2944 7.6738 11.8833 7.6738C11.4722 7.6738 11.078 7.5105 10.7873 7.21982C10.4966 6.92914 10.3333 6.53489 10.3333 6.1238C10.3333 5.71272 10.4966 5.31847 10.7873 5.02779C11.078 4.73711 11.4722 4.5738 11.8833 4.5738C12.2944 4.5738 12.6887 4.73711 12.9793 5.02779C13.27 5.31847 13.4333 5.71272 13.4333 6.1238ZM18.6667 6.4613C18.6667 6.14964 18.6667 5.9263 18.6358 5.72964C18.5813 5.3849 18.4557 5.05526 18.2671 4.76161C18.0785 4.46796 17.8309 4.21672 17.54 4.0238C17.475 3.98047 17.3925 4.03714 17.4033 4.11464C17.4867 4.73464 17.5008 5.47047 17.5033 6.27297V13.7263C17.5008 14.5296 17.4867 15.2655 17.4033 15.8855C17.3925 15.963 17.475 16.0188 17.54 15.9763C17.8309 15.7834 18.0785 15.5321 18.2671 15.2385C18.4557 14.9448 18.5813 14.6152 18.6358 14.2705C18.6667 14.0738 18.6667 13.8505 18.6667 13.5388V6.4613ZM3.1625 6.5113C3.16248 6.38213 3.16303 6.25297 3.16417 6.1238C3.1675 5.3788 3.185 4.69547 3.26417 4.11464C3.27417 4.03714 3.19167 3.9813 3.12667 4.0238C2.83581 4.21672 2.5882 4.46796 2.39956 4.76161C2.21092 5.05526 2.08536 5.3849 2.03083 5.72964C2 5.9263 2 6.14964 2 6.4613V13.538C2 13.8496 2 14.073 2.03083 14.2696C2.08531 14.6144 2.21085 14.944 2.3995 15.2377C2.58814 15.5314 2.83577 15.7826 3.12667 15.9755C3.19167 16.0188 3.27417 15.9621 3.26333 15.8846C3.185 15.3038 3.1675 14.6205 3.16333 13.8763C3.16299 13.7469 3.16299 13.6174 3.16333 13.488L3.1625 6.5113Z"
                                            fill="currentColor"></path>
                                        <path clip-rule="evenodd"
                                            d="M6.92593 2.0864C7.59653 2 8.45206 2 9.5117 2H11.1453C12.2049 2 13.0596 2 13.7311 2.0864C14.4292 2.1768 15.0165 2.3696 15.483 2.8176C15.9495 3.2656 16.1494 3.8296 16.2435 4.4992C16.3335 5.144 16.3335 5.9648 16.3335 6.9824V13.0176C16.3335 14.0352 16.3335 14.856 16.2435 15.5008C16.1494 16.1704 15.9486 16.7344 15.483 17.1824C15.0165 17.6304 14.4292 17.8232 13.7311 17.9136C13.0613 18 12.2058 18 11.1461 18H9.5117C8.45206 18 7.59736 18 6.92593 17.9136C6.22784 17.8232 5.64054 17.6304 5.17404 17.1824C4.70753 16.7344 4.5076 16.1704 4.41347 15.5008C4.3235 14.856 4.3235 14.0352 4.3235 13.0176V6.9824C4.3235 5.9648 4.3235 5.144 4.41347 4.4992C4.5076 3.8296 4.70836 3.2656 5.17404 2.8176C5.64054 2.3696 6.22784 2.1768 6.92593 2.0864ZM5.50142 14.536C5.48643 14.1072 5.48559 13.596 5.48559 12.976V7.024C5.48559 5.9552 5.48726 5.2104 5.56557 4.648C5.64221 4.1016 5.78216 3.8128 5.99625 3.6064C6.21118 3.4008 6.5119 3.2664 7.08087 3.1928C7.66567 3.1176 8.44123 3.116 9.55418 3.116H11.1036C12.2158 3.116 12.9922 3.1176 13.5778 3.1928C14.1459 3.2664 14.4467 3.4008 14.6607 3.6064C14.8757 3.8128 15.0156 4.1024 15.0923 4.648C15.1706 5.2104 15.1722 5.9552 15.1722 7.024V10.7232L15.1697 10.7208C15.1722 9.79953 15.1722 9.79756 15.1722 9V8.17669C8.3335 12.5 5.50142 14.536 5.50142 14.536Z"
                                            fill="currentColor" fill-rule="evenodd"></path>
                                    </svg>
                                    Viewing data for {{ $totalCards->count() }} cards
                                </small>
                            </p>
                        </div>
                        <div class="">
                            <div class="d-flex align-items-center">
                                <button type="button" class="btn btn-light btn-sm mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-arrow-down-to-line">
                                        <path d="M12 17V3" />
                                        <path d="m6 11 6 6 6-6" />
                                        <path d="M19 21H5" />
                                    </svg>
                                    {{ __('main.export') }}
                                </button>
                                <div class="filter_analytics text-center">
                                    <button type="button" class="btn btn-light" data-toggle="dropdown"
                                        aria-expanded="true" data-bs-auto-close="outside">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-chart-line">
                                            <path d="M3 3v16a2 2 0 0 0 2 2h16" />
                                            <path d="m19 9-5 5-4-4-3 3" />
                                        </svg>
                                        {{ __('main.lins') }}
                                        <i class="fa fa-angle-down"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item" href="#">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-chart-line">
                                                <path d="M3 3v16a2 2 0 0 0 2 2h16" />
                                                <path d="m19 9-5 5-4-4-3 3" />
                                            </svg>
                                            {{ __('main.lins') }}
                                        </a>
                                        <a class="dropdown-item" href="#">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-chart-column">
                                                <path d="M3 3v16a2 2 0 0 0 2 2h16" />
                                                <path d="M18 17V9" />
                                                <path d="M13 17V5" />
                                                <path d="M8 17v-3" />
                                            </svg>
                                            {{ __('main.bars') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="w-100 d-block mb-3">
                        <h4 class="card-title text-uppercase text-muted text-md">{{ __('main.total_values') }}</h4>
                    </div> <br>
                    <div class="analytics_views">
                        <div class="analytics_cards">
                            <div class="card shadow-none border rounded p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-muted text-sm text-uppercase">{{ __('main.total_views') }}</div>
                                    <div data-toggle="tooltip" data-placement="left"
                                        title="The total number of views received by the cards currently displayed">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 16v-4" />
                                            <path d="M12 8h.01" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="value text-dark text-lg">{{ $totalCards->sum('total_view') }}</div>
                            </div>
                            <div class="card shadow-none border rounded p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-muted text-sm text-uppercase">{{ __('main.total_saves') }}</div>
                                    <div data-toggle="tooltip" data-placement="left"
                                        title="The total number of saves received by the cards currently displayed">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 16v-4" />
                                            <path d="M12 8h.01" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="value text-dark text-lg">{{ $totalCards->sum('total_contact_saved') }}</div>
                            </div>
                            <div class="card shadow-none border rounded p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-muted text-sm text-uppercase">{{ __('main.total_contacts') }}</div>
                                    <div data-toggle="tooltip" data-placement="left"
                                        title="The total number of user contacts added.">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 16v-4" />
                                            <path d="M12 8h.01" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="value text-dark text-lg">{{ $totalUserContacts }}</div>
                            </div>
                        </div>
                    </div>


                    @if ($totalCards->sum('total_view') > 0)
                        @php
                            $viewsLast7Days = [10, 15, 8, 20, 25, 18, 30]; // Replace with real logic
                            $savesLast7Days = [2, 5, 3, 6, 4, 7, 5]; // Replace with real logic
                            $topViewedCards = $totalCards->sortByDesc('total_view')->take(5);
                            // dd($topViewedCards);
                        @endphp
                        <div class="row">
                            <div class="col-md-6">
                                {{-- flow chart --}}
                                <div style="max-width: 700px; margin: 40px auto;">
                                    <h2 style="text-align:center;">Card Analytics (Last 7 Days)</h2>
                                    <canvas id="viewsChart"></canvas>
                                </div>
                            </div>


                            <div class="col-md-6">
                                {{-- bar chart --}}
                                <div style="max-width: 700px; margin: 40px auto;">
                                    <h4 class="text-center mb-3">Card Summary</h4>
                                    <canvas id="barChart"></canvas>
                                </div>
                            </div>

                        </div>
                    @else
                        <div class="row mt-5 d-flex align-items-center">
                            <div class="col-md-6">
                                <div class="">
                                    <img src="{{ asset('assets/images/analytics.png') }}" class="img-fluid"
                                        alt="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="">
                                    <h3 class="card-title w-100 mb-2 d-block">Looking for data?</h3>
                                    <p class="text-muted">
                                        Adjust the date range, or start sharing your cards! Check out these resources to get
                                        started building connections and marketing your brand with HiHello.
                                    </p>
                                    <ul>
                                        <li>
                                            <a href="#"
                                                class="text-muted text-md mb-2 d-block text-decoration-underline">
                                                → How to customize digital business cards.</a>
                                        </li>
                                        <li>
                                            <a href="#"
                                                class="text-muted text-md mb-2 d-block text-decoration-underline">
                                                → How to create a professional email signature.</a>
                                        </li>
                                        <li>
                                            <a href="#"
                                                class="text-muted text-md mb-2 d-block text-decoration-underline">
                                                → Elevate your brand presence with custom virtual backgrounds.</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            @if ($totalCards->sum('total_view') > 0)
                <div class="card">
                    <div class="card-header">
                        <div class="d-sm-flex align-items-center justify-content-between">
                            <div class="mb-3 mb-sm-0">
                                <h4 class="card-title w-100">
                                    Most Popular Cards According to Views
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-9">
                                <div class="grid_card pt-5 mr-4">
                                    <div
                                        class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-3 row-cols-lg-3 row-cols-xl-5 d-flex justify-content-center">
                                        @foreach ($topViewedCards as $card)
                                            <div class="col mb-5">
                                                <div class="card h-100 position-relative">
                                                    <div
                                                        class="card_header {{ $card->template_id == '2' ? 'card_shape2' : '' }} {{ $card->template_id == '3' ? 'card_shape3' : '' }}">
                                                        <div class="card_profile"
                                                            style="background: {{ $card->card_color }} !important;">
                                                            @if ($card->cover_image)
                                                                <a
                                                                    href="{{ route('user.card.cardSettings', $card->url_alias) }}">
                                                                    <img src="{{ asset($card->cover_image) }}"
                                                                        class="img-fluid"
                                                                        alt="{{ $card->first_name }} {{ $card->last_name }}">
                                                                </a>
                                                            @endif
                                                        </div>
                                                        @if ($card->template_id == '1')
                                                            <div class="shape_divider position-relative">
                                                                <svg preserveAspectRatio="xMinYMax meet"
                                                                    viewBox="0 0 246 57"
                                                                    xmlns="http://www.w3.org/2000/svg" class="css-1a7aau">
                                                                    <path clip-rule="evenodd"
                                                                        d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                                                        fill="white" fill-rule="evenodd"></path>
                                                                    <path clip-rule="evenodd"
                                                                        d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                                                        fill="white" fill-rule="evenodd"></path>
                                                                    <path clip-rule="evenodd"
                                                                        d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z"
                                                                        fill="{{ $card->card_color }}"
                                                                        fill-rule="evenodd">
                                                                    </path>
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
                                                                <img src="{{ asset('assets/images/icons/calendar.svg') }}"
                                                                    alt="Calendar">
                                                                {{ date('M d, Y', strtotime($card->created_at)) }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                {{-- pie chart --}}
                                <div style="max-width: 350px; margin: 40px auto;">
                                    <h4 class="text-center mb-3">Top 5 Cards by Views</h4>
                                    <canvas id="pieChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const durationTypeSelect = document.getElementById('duration_type');
            const dateInput = document.getElementById('date');
            const analyticsForm = document.getElementById('analyticsForm');

            // Initialize flatpickr
            const flatpickrInstance = flatpickr('.date', {
                mode: "range",
                dateFormat: "Y-m-d",
                onChange: function(selectedDates, dateStr) {
                    if (selectedDates.length === 2) {
                        // When date is selected, clear duration_type
                        durationTypeSelect.value = '';
                        analyticsForm.submit();
                    }
                }
            });

            // Handle duration type change
            durationTypeSelect.addEventListener('change', function() {
                // When duration_type is selected, clear the date
                if (this.value) {
                    flatpickrInstance.clear();
                    // dateInput.disabled = this.value !== 'daily';
                }
                analyticsForm.submit();
            });

            // // Initial setup based on current values
            // if (durationTypeSelect.value && durationTypeSelect.value !== 'daily') {
            //     dateInput.disabled = true;
            // }
        });
    </script>

    {{-- charts --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $(document).ready(function() {
            const ctx = document.getElementById('viewsChart').getContext('2d');

            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                            label: 'Views',
                            data: {!! json_encode($viewsLast7Days) !!},
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.2)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Saves',
                            data: {!! json_encode($savesLast7Days) !!},
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.2)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
    {{-- bar chart --}}
    <script>
        $(document).ready(function() {
            const barCtx = document.getElementById('barChart').getContext('2d');

            const barChart = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: ['Total Views', 'Total Saves'],
                    datasets: [{
                        label: 'Count',
                        data: [
                            {{ $totalCards->sum('total_view') }},
                            {{ $totalCards->sum('total_contact_saved') }}
                        ],
                        backgroundColor: ['#3b82f6', '#10b981'],
                        borderRadius: 6,
                        barThickness: 60
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 5
                            }
                        }
                    }
                }
            });
        });
    </script>
    {{-- pie chart --}}
    <script>
        $(document).ready(function() {
            const pieCtx = document.getElementById('pieChart').getContext('2d');

            const pieChart = new Chart(pieCtx, {
                type: 'pie',
                data: {
                    labels: {!! json_encode($topViewedCards->pluck('card_name')) !!}, // or use 'name', 'card_name' as appropriate
                    datasets: [{
                        data: {!! json_encode($topViewedCards->pluck('total_view')) !!},
                        backgroundColor: [
                            '#3b82f6',
                            '#10b981',
                            '#f59e0b',
                            '#ef4444',
                            '#8b5cf6'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.formattedValue + ' views';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
