@extends('user.layouts.app')

@section('title')
{{ $data['title'] ?? 'Taponlink' }}
@endsection

@section('dashboard', 'active')

@push('style')
<style>
    .bg-custom {
        background-color: #a2adb7 !important;
        color: #fff !important;
    }
</style>
@endpush

@section('breadcrumb')
<li class="breadcrumb-item active">{{ __('main.dashboard') }}</li>
@endsection

@section('content')
<!-- ======================= Dashboard start  ============================ -->
<div class="content">
    <div class="container-fluid pt-3">
        {{-- laptop device --}}
        <div class="row d-none d-md-flex">
            <div class="col-12">
                <div class="row">

                    <div class="col-lg-3 col-6 mb-3">
                        <div
                            class="dash_card position-relative overflow-hidden bg-white rounded shadow-sm d-flex align-items-center justify-content-between">
                            <div>
                                <h3><a href="{{ route('user.card.index') }}" class="stretched-link">{{ $totalCard }}</a>
                                </h3>
                                <p>{{ __('main.cards') }}</p>
                            </div>
                            <div class="icon rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-shopping-bag">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                    <path d="M3 6h18" />
                                    <path d="M16 10a4 4 0 0 1-8 0" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-lg-3 col-6 mb-3">
                        <div
                            class="dash_card position-relative overflow-hidden bg-white rounded shadow-sm d-flex align-items-center justify-content-between">
                            <div>
                                <h3><a href="{{ route('user.card.index') }}" class="stretched-link">{{ $totalCardViews
                                        ?? 0 }}</a></h3>
                                <p>{{ __('main.cards_total_views') }}</p>
                            </div>
                            <div class="icon rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-eye">
                                    <path
                                        d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </div>
                        </div>
                    </div> --}}

                    <div class="col-lg-3 col-6 mb-3">
                        <div
                            class="dash_card position-relative overflow-hidden bg-white rounded shadow-sm d-flex align-items-center justify-content-between">
                            <div>
                                <h3><a href="{{ route('user.transaction.index') }}"
                                        class="stretched-link">{{getCurrencySymbol()}}
                                        {{ number_format($totalTransaction, 2) }}</a> </h3>
                                <p>{{ __('main.total_transaction') }}</p>
                            </div>
                            <div class="icon rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-dollar-sign">
                                    <line x1="12" x2="12" y1="2" y2="22" />
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6 mb-3">
                        <div
                            class="dash_card position-relative overflow-hidden bg-white rounded shadow-sm d-flex align-items-center justify-content-between">
                            <div>
                                <h3><a href="{{ route('user.contact.index') }}" class="stretched-link">{{ $totalContact
                                        }}</a></h3>
                                <p>{{ __('main.new_contacts') }}</p>
                            </div>
                            <div class="icon rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-book-user">
                                    <path d="M15 13a3 3 0 1 0-6 0" />
                                    <path
                                        d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                                    <circle cx="12" cy="8" r="2" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    @php
                    $currentDate = \Carbon\Carbon::now();
                    $validDate = \Carbon\Carbon::parse(auth()->user()->current_pan_valid_date);
                    $daysLeft = $currentDate->diffInDays($validDate, false); // Calculate days difference with allowance
                    @endphp

                    <div class="col-lg-3 col-6 mb-3">
                        <div
                            class="dash_card position-relative overflow-hidden bg-white rounded shadow-sm d-flex align-items-center justify-content-between">
                            <div>
                                <h3><a href="{{ route('user.allPlan') }}" class="stretched-link">{{
                                        auth()->user()->current_pan_name ?? 'Free Trial' }}</a>
                                </h3>
                                <p>
                                    @if ($daysLeft > 0)
                                    {{ $daysLeft }} {{__('main.days_Left')}}
                                    @else
                                    <span class="text-danger">{{__('main.plan_expired')}}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="icon rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-package">
                                    <path
                                        d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                                    <path d="M12 22V12" />
                                    <path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7" />
                                    <path d="m7.5 4.27 9 5.15" />
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="card-title">{{ __('main.latest_cards') }}</h4>
                            </div>
                            <div>
                                <a href="{{ route('user.card.create') }}"
                                    class="btn btn-sm btn-primary d-flex align-items-center">
                                    <span class="mr-1">{{ __('main.add_new_card') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table id="dataTables" class="table table-bordered border-0 text-center"
                            style="min-width:1000px;">
                            <thead>
                                <tr>
                                    <th>{{ __('main.sl') }}</th>
                                    <th>{{ __('main.card_name') }}</th>
                                    <th>{{ __('main.image') }}</th>
                                    <th>{{ __('main.link') }}</th>
                                    <th>{{ __('main.views') }}</th>
                                    <th>{{ __('main.date') }}</th>
                                    <th>{{ __('main.status') }}</th>
                                    <th>{{ __('main.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cards as $key => $row)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $row->first_name ?? '' }}&nbsp;{{ $row->last_name ?? '' }}</td>
                                    <td>
                                        <img src="{{ getProfile($row->profile_image) }}" width="50" class="rounded-pill"
                                            alt="">
                                    </td>
                                    <td><a href="{{ route('card.preview', $row->url_alias) }}" class="text-primary"
                                            target="_blank">{{ $row->url_alias }}</a></td>
                                    <td>05</td>
                                    <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d M, Y') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $row->status == '1' ? 'success' : 'danger' }}">
                                            {{ $row->status == '1' ? __('main.active') : __('main.inactive') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="border-0 bg-white rounded-pill p-1 btn-sm" type="button"
                                                data-toggle="dropdown" aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-ellipsis">
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="19" cy="12" r="1" />
                                                    <circle cx="5" cy="12" r="1" />
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a href="{{ route('card.preview', $row->url_alias) }}" target="_blank"
                                                    class="dropdown-item">
                                                    <img src="{{ asset('assets/images/icons/eye.svg') }}" alt="preview">
                                                    {{ __('main.preview') }}
                                                </a>
                                                <a href="#" class="dropdown-item">
                                                    <img src="{{ asset('assets/images/icons/share.svg') }}" alt="share">
                                                    {{ __('main.share') }}
                                                </a>
                                                <a href="#" class="dropdown-item text-success">
                                                    <img src="{{ asset('assets/images/icons/set_live.svg') }}"
                                                        alt="set as live">
                                                    {{ __('main.set_as_live') }}
                                                </a>
                                                <a href="{{ route('user.card.edit', $row->id) }}"
                                                    class="dropdown-item text-primary">
                                                    <img src="{{ asset('assets/images/icons/edit.svg') }}" alt="edit">
                                                    {{ __('main.edit') }}
                                                </a>
                                                <a href="#"
                                                    onclick="return confirm('Are you sure you want to delete this card?')"
                                                    class="dropdown-item text-danger">
                                                    <img src="{{ asset('assets/images/icons/trash.svg') }}"
                                                        alt="delete">
                                                    {{ __('main.delete') }}
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> --}}
        </div>

        {{-- mobile device --}}
        <div class="row d-flex d-md-none">
            <div class="col-12">
                <div class="row">

                    <div class="col-lg-3 col-6 mb-3">
                        <div class="dash_card d-flex flex-column flex-md-row align-items-center justify-content-between
                p-3 bg-white rounded shadow-sm h-100 position-relative overflow-hidden">

                            <!-- Text Section -->
                            <div class="text-center text-md-start mb-2 mb-md-0">
                                <h3 class="mb-0">
                                    <a href="{{ route('user.card.index') }}"
                                        class="stretched-link text-decoration-none text-dark">
                                        {{ $totalCard }}
                                    </a>
                                </h3>
                                <p class="mb-0 small py-2">{{ __('main.cards') }}</p>
                            </div>

                            <!-- Icon Section -->
                            <div
                                class="icon rounded-circle d-flex align-items-center justify-content-center bg-light p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                    fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-shopping-bag">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                    <path d="M3 6h18" />
                                    <path d="M16 10a4 4 0 0 1-8 0" />
                                </svg>
                            </div>
                        </div>
                    </div>




                    <div class="col-lg-3 col-6 mb-3">
                        <div class="dash_card d-flex flex-column flex-md-row align-items-center justify-content-between
                p-3 bg-white rounded shadow-sm h-100 position-relative overflow-hidden">
                            <div>
                                <h3><a href="{{ route('user.transaction.index') }}"
                                        class="stretched-link">{{getCurrencySymbol()}}
                                        {{ number_format($totalTransaction, 2) }}</a> </h3>
                                <p class="text-center py-2">{{ __('main.total_transaction') }}</p>
                            </div>
                            <div class="icon rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-dollar-sign">
                                    <line x1="12" x2="12" y1="2" y2="22" />
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6 mb-3">
                        <div class="dash_card d-flex flex-column flex-md-row align-items-center justify-content-between
                p-3 bg-white rounded shadow-sm h-100 position-relative overflow-hidden">
                            <div>
                                <h3 class="text-center"><a href="{{ route('user.contact.index') }}"
                                        class="stretched-link">{{ $totalContact }}</a></h3>
                                <p class="py-2">{{ __('main.new_contacts') }}</p>
                            </div>
                            <div class="icon rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-book-user">
                                    <path d="M15 13a3 3 0 1 0-6 0" />
                                    <path
                                        d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                                    <circle cx="12" cy="8" r="2" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    @php
                    $currentDate = \Carbon\Carbon::now();
                    $validDate = \Carbon\Carbon::parse(auth()->user()->current_pan_valid_date);
                    $daysLeft = $currentDate->diffInDays($validDate, false); // Calculate days difference with allowance
                   
                    @endphp

                    <div class="col-lg-3 col-6 mb-3">
                        <div class="dash_card d-flex flex-column flex-md-row align-items-center justify-content-between
                p-3 bg-white rounded shadow-sm h-100 position-relative overflow-hidden">
                            <div>
                                <h3 class="text-center"><a href="{{ route('user.allPlan') }}" class="stretched-link">{{
                                        auth()->user()->current_pan_name ?? 'Free Trial' }}</a>
                                </h3>
                                <p class="text-center py-2">
                                    @if ($daysLeft > 0)
                                    {{ $daysLeft }} {{__('main.days_Left')}}
                                    @else
                                    <span class="text-danger">{{__('main.plan_expired')}}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="icon rounded-pill">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="#8A2BE2" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-package">
                                    <path
                                        d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                                    <path d="M12 22V12" />
                                    <path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7" />
                                    <path d="m7.5 4.27 9 5.15" />
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="card-title">{{ __('main.latest_cards') }}</h4>
                            </div>
                            <div>
                                <a href="{{ route('user.card.create') }}"
                                    class="btn btn-sm btn-primary d-flex align-items-center">
                                    <span class="mr-1">{{ __('main.add_new_card') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table id="dataTables" class="table table-bordered border-0 text-center"
                            style="min-width:1000px;">
                            <thead>
                                <tr>
                                    <th>{{ __('main.sl') }}</th>
                                    <th>{{ __('main.card_name') }}</th>
                                    <th>{{ __('main.image') }}</th>
                                    <th>{{ __('main.link') }}</th>
                                    <th>{{ __('main.views') }}</th>
                                    <th>{{ __('main.date') }}</th>
                                    <th>{{ __('main.status') }}</th>
                                    <th>{{ __('main.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cards as $key => $row)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $row->first_name ?? '' }}&nbsp;{{ $row->last_name ?? '' }}</td>
                                    <td>
                                        <img src="{{ getProfile($row->profile_image) }}" width="50" class="rounded-pill"
                                            alt="">
                                    </td>
                                    <td><a href="{{ route('card.preview', $row->url_alias) }}" class="text-primary"
                                            target="_blank">{{ $row->url_alias }}</a></td>
                                    <td>05</td>
                                    <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d M, Y') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $row->status == '1' ? 'success' : 'danger' }}">
                                            {{ $row->status == '1' ? __('main.active') : __('main.inactive') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="border-0 bg-white rounded-pill p-1 btn-sm" type="button"
                                                data-toggle="dropdown" aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-ellipsis">
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="19" cy="12" r="1" />
                                                    <circle cx="5" cy="12" r="1" />
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a href="{{ route('card.preview', $row->url_alias) }}" target="_blank"
                                                    class="dropdown-item">
                                                    <img src="{{ asset('assets/images/icons/eye.svg') }}" alt="preview">
                                                    {{ __('main.preview') }}
                                                </a>
                                                <a href="#" class="dropdown-item">
                                                    <img src="{{ asset('assets/images/icons/share.svg') }}" alt="share">
                                                    {{ __('main.share') }}
                                                </a>
                                                <a href="#" class="dropdown-item text-success">
                                                    <img src="{{ asset('assets/images/icons/set_live.svg') }}"
                                                        alt="set as live">
                                                    {{ __('main.set_as_live') }}
                                                </a>
                                                <a href="{{ route('user.card.edit', $row->id) }}"
                                                    class="dropdown-item text-primary">
                                                    <img src="{{ asset('assets/images/icons/edit.svg') }}" alt="edit">
                                                    {{ __('main.edit') }}
                                                </a>
                                                <a href="#"
                                                    onclick="return confirm('Are you sure you want to delete this card?')"
                                                    class="dropdown-item text-danger">
                                                    <img src="{{ asset('assets/images/icons/trash.svg') }}"
                                                        alt="delete">
                                                    {{ __('main.delete') }}
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> --}}
        </div>

    </div>
</div>
<!-- ======================= Dashboard end  ============================ -->
@endsection
@push('script')
@endpush
