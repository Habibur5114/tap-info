@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')

@push('style')

@endpush


@section('content')
    <div class="content p-0">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
                {{-- --------------------- Card Preview---------------------- --}}
                <div class="col-lg-5 col-xl-3">

                </div>
                {{-- --------------------- Card Form---------------------- --}}
                <div class="col-lg-7 col-xl-9">
                    <div class="position-relative">
                        <div class="card_tabs bg-white shadow-sm pt-3">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link active" id="nav-share-info-tab" data-toggle="tab"
                                        data-target="#nav-share-info" type="button" role="tab"
                                        aria-controls="nav-share-info" aria-selected="true">
                                        Share
                                    </button>
                                    <button class="nav-link" id="nav-setting-tab" data-toggle="tab"
                                        data-target="#nav-setting" type="button" role="tab"
                                        aria-controls="nav-setting" aria-selected="false">
                                        Settings
                                    </button>
                                    <a href="{{route('user.card.edit', $card->url_alias)}}" class="btn btn-outline-primary">
                                        <i class="fa-solid fa-pen"></i> Edit Card
                                    </a>
                                </div>
                            </nav>
                        </div>
                        <div class="card_create_form bg-white shadow-sm" style="padding-right: 0 !important;">
                            <div class="card_tabs">
                                <div class="tab-content" id="nav-tabContent">
                                    {{-- share --}}
                                    <div class="tab-pane fade show active p-4" id="nav-share-info" role="tabpanel"
                                        aria-labelledby="nav-share-info-tab">

                                        <h2>QR Code</h2>
                                        <div>
                                            <!-- Dynamically generate the QR code for the card's URL -->
                                            {!! QrCode::size(150)->generate(route('card.preview', $card->url_alias)) !!}
                                        </div>

                                    </div>

                                    {{-- setting --}}
                                    <div class="tab-pane fade" id="nav-setting" role="tabpanel"
                                        aria-labelledby="nav-setting-tab">

                                    </div>
                                </div>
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
