@extends('user.layouts.app')

@section('title')
    {{ $data['title'] ?? 'Taponlink' }}
@endsection
@section('card', 'active')

@push('style')
    <style>



    </style>
@endpush



@section('content')
    <div class="content">
        <div class="container-fluid pt-3">
            <div class="text-center mt-3 mb-3">
                <h3>Welcome to your cards page!</h3>
            </div>
            <div class="grid_card">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-3 row-cols-xl-5 d-flex justify-content-center">
                    @foreach ($cards as $card)
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
                        <div class="card">
                            <a href="#" class="stretched-link">
                                <div class="card_header">
                                    <div class="card_profile h-100">
                                        <img src="{{ $card->profile_image ? asset($card->profile_image) : asset('assets/images/user2.png') }}" class="img-fluid" alt="" >
                                    </div>
                                    <div class="shape_divider">
                                        <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57" xmlns="http://www.w3.org/2000/svg" class="css-1a7aau">
                                            <path clip-rule="evenodd" d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z" fill="white" fill-rule="evenodd"></path>
                                            <path clip-rule="evenodd" d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z " fill="white" fill-rule="evenodd"></path>
                                            <path clip-rule="evenodd" d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z " fill-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="card_info">
                                    <div class="name">{{$card->first_name}} {{$card->last_name}}</div>
                                    <div class="accreditations">{{$card->location ?? ''}}</div>
                                    <div class="title">{{$card->company ?? ''}}</div>
                                    <div class="department">{{$card->job_title ?? ''}}</div>
                                </div>
                                <div class="card-footer mt-auto">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="name">Personal</div>
                                        <div class="date d-flex align-items-center">
                                            <img src="{{ asset('assets/images/icons/calendar.svg') }}" alt="Calendar">
                                            {{date('M d, Y', strtotime($card->created_at))}}
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    @endforeach
                    {{-- <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
                        <div class="card">
                            <a href="#" class="stretched-link">
                                <div class="card_header">
                                    <div class="card_profile h-100">
                                        <img src="{{ asset('assets/images/default-user.png') }}" class="img-fluid"
                                            alt="User">
                                    </div>
                                    <div class="shape_divider">
                                        <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57"
                                            xmlns="http://www.w3.org/2000/svg" class="css-1a7aau">
                                            <path clip-rule="evenodd"
                                                d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                                fill="white" fill-rule="evenodd"></path>
                                            <path clip-rule="evenodd"
                                                d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                                fill="white" fill-rule="evenodd"></path>
                                            <path clip-rule="evenodd"
                                                d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z "
                                                fill-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="card_info border-0 ml-0">
                                    <div class="progress mb-1" style="width:90%;">
                                        <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                    </div>
                                    <div class="progress mb-1" style="width:75%;">
                                        <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                    </div>
                                    <div class="progress" style="width:80%;">
                                        <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                    </div>
                                    <div class="list_info mt-4">
                                        <ul class="p-0">
                                            <li class="d-flex mb-3 align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:75%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                            <li class="d-flex mb-3 align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:65%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                            <li class="d-flex mb-3 align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:75%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                            <li class="d-flex align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:65%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-footer mt-auto">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="name">Work</div>
                                        <div class="date d-flex align-items-center">
                                            <img src="{{ asset('assets/images/icons/calendar.svg') }}" alt="Calendar">
                                            Aug 11, 2024
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
                        <div class="card">
                            <a href="#" class="stretched-link">
                                <div class="card_header">
                                    <div class="card_profile h-100">
                                        <img src="{{ asset('assets/images/default-user.png') }}" class="img-fluid"
                                            alt="User">
                                    </div>
                                    <div class="shape_divider">
                                        <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57"
                                            xmlns="http://www.w3.org/2000/svg" class="css-1a7aau">
                                            <path clip-rule="evenodd"
                                                d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                                fill="white" fill-rule="evenodd"></path>
                                            <path clip-rule="evenodd"
                                                d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                                fill="white" fill-rule="evenodd"></path>
                                            <path clip-rule="evenodd"
                                                d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z "
                                                fill-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="card_info border-0 ml-0">
                                    <div class="progress mb-1" style="width:90%;">
                                        <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                    </div>
                                    <div class="progress mb-1" style="width:75%;">
                                        <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                    </div>
                                    <div class="progress" style="width:80%;">
                                        <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                    </div>
                                    <div class="list_info mt-4">
                                        <ul class="p-0">
                                            <li class="d-flex mb-3 align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:75%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                            <li class="d-flex mb-3 align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:65%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                            <li class="d-flex mb-3 align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:75%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                            <li class="d-flex align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:65%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-footer mt-auto">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="name">Work</div>
                                        <div class="date d-flex align-items-center">
                                            <img src="{{ asset('assets/images/icons/calendar.svg') }}" alt="Calendar">
                                            Aug 11, 2024
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
                        <div class="card">
                            <a href="#" class="stretched-link">
                                <div class="card_header">
                                    <div class="card_profile h-100">
                                        <img src="{{ asset('assets/images/default-user.png') }}" class="img-fluid"
                                            alt="User">
                                    </div>
                                    <div class="shape_divider">
                                        <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57"
                                            xmlns="http://www.w3.org/2000/svg" class="css-1a7aau">
                                            <path clip-rule="evenodd"
                                                d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                                fill="white" fill-rule="evenodd"></path>
                                            <path clip-rule="evenodd"
                                                d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                                fill="white" fill-rule="evenodd"></path>
                                            <path clip-rule="evenodd"
                                                d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z "
                                                fill-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="card_info border-0 ml-0">
                                    <div class="progress mb-1" style="width:90%;">
                                        <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                    </div>
                                    <div class="progress mb-1" style="width:75%;">
                                        <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                    </div>
                                    <div class="progress" style="width:80%;">
                                        <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                    </div>
                                    <div class="list_info mt-4">
                                        <ul class="p-0">
                                            <li class="d-flex mb-3 align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:75%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                            <li class="d-flex mb-3 align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:65%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                            <li class="d-flex mb-3 align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:75%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                            <li class="d-flex align-items-center">
                                                <div class="icon">
                                                    <i class="fa fa-bars mr-2"></i>
                                                </div>
                                                <div class="progress mb-1" style="width:65%;">
                                                    <div class="progress-bar progress-bar-striped" role="progressbar"></div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-footer mt-auto">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="name">Work</div>
                                        <div class="date d-flex align-items-center">
                                            <img src="{{ asset('assets/images/icons/calendar.svg') }}" alt="Calendar">
                                            Aug 11, 2024
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div> --}}


                {{-- <div class="col-md-3 ">
                <div class="card" style="width: 18rem;">
                    <img src="https://cdn.hihello.me/v/032024bb-b19e-452b-bd70-3832f0042a13.png.image_small." class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                        <a href="#" class="btn btn-primary">Go Details</a>
                    </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card" style="width: 18rem;">
                        <img src="https://cdn.hihello.me/v/032024bb-b19e-452b-bd70-3832f0042a13.png.image_small." class="card-img-top" alt="...">
                        <div class="card-body">
                          <h5 class="card-title">Card title</h5>
                          <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                          <a href="#" class="btn btn-primary">Go Details</a>
                        </div>
                      </div>
                </div>

                <div class="col-md-3">
                    <div class="card" style="width: 18rem;">
                        <img src="https://cdn.hihello.me/v/032024bb-b19e-452b-bd70-3832f0042a13.png.image_small." class="card-img-top" alt="...">
                        <div class="card-body">
                          <h5 class="card-title">Card title</h5>
                          <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                          <a href="#" class="btn btn-primary">Go Details</a>
                        </div>
                      </div>
                </div>

                <div class="col-md-3">
                    <div class="card" style="width: 18rem;">
                        <img src="https://cdn.hihello.me/v/032024bb-b19e-452b-bd70-3832f0042a13.png.image_small." class="card-img-top" alt="...">
                        <div class="card-body">
                          <h5 class="card-title">Card title</h5>
                          <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                          <a href="#" class="btn btn-primary">Go Details</a>
                        </div>
                      </div>
                </div> --}}

                </div>
            </div>
            <div class="row">
                <div class="col-12 text-center mt-5 mb-5">
                    <a href="{{ route('user.card.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> New
                        Card</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
@endpush
