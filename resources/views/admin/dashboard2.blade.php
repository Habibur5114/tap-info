@extends('admin.layouts.master')
@section('dashboard', 'active')

@section('title') {{ $data['title'] ?? '' }} @endsection
@section('content')
<div class="content-wrapper">
    <div class="content pt-4">
        <div class="container-fluid">
            <div class="row mb-5">
                <div class="col-lg-6 mb-3 mb-lg-0">
                    <div class="d-flex align-items-center">
                        <div class="search_bx mr-4">
                            <form action="#" method="post">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                    <input type="text" name="search" class="form-control" placeholder="Search 4 cards">
                                </div>
                            </form>
                        </div>
                        <div class="tab_bar">
                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">
                                        <svg viewBox="0 0 24 24" width="22px" height="22px" focusable="false" class="chakra-icon chakra-icon css-qltjup">
                                            <path d="M20.6555 3C20.8942 3 21.1232 3.10536 21.2919 3.29289C21.4607 3.48043 21.5555 3.73478 21.5555 4V20C21.5555 20.2652 21.4607 20.5196 21.2919 20.7071C21.1232 20.8946 20.8942 21 20.6555 21H4.45554C4.21685 21 3.98793 20.8946 3.81915 20.7071C3.65036 20.5196 3.55554 20.2652 3.55554 20V4C3.55554 3.73478 3.65036 3.48043 3.81915 3.29289C3.98793 3.10536 4.21685 3 4.45554 3H20.6555ZM11.6555 13H5.35554V19H11.6555V13ZM19.7555 13H13.4555V19H19.7555V13ZM11.6555 5H5.35554V11H11.6555V5ZM19.7555 5H13.4555V11H19.7555V5Z" fill="currentColor"></path>
                                        </svg>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">
                                        <svg viewBox="0 0 24 24" width="22px" height="22px" focusable="false" class="chakra-icon chakra-icon css-1soy112">
                                            <path d="M11 4H21V6H11V4ZM11 8H17V10H11V8ZM11 14H21V16H11V14ZM11 18H17V20H11V18ZM3 4H9V10H3V4ZM5 6V8H7V6H5ZM3 14H9V20H3V14ZM5 16V18H7V16H5Z" fill="currentColor"></path>
                                        </svg>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="float-lg-right">
                        <div class="d-sm-flex align-items-center">
                            <div class="sort_by mb-3 mb-sm-0 mr-sm-4">
                                <div class="input-group">
                                    <span class="align-self-center mr-2">Sort by</span>
                                    <select name="sort_by" id="sort_by" class="form-control form-select">
                                        <option value="Alphabetically">Alphabetically</option>
                                        <option value="Last updated">Last updated</option>
                                    </select>
                                    <button type="button" class="">
                                        <svg viewBox="0 0 24 24" width="15px" height="15px" focusable="false" class="chakra-icon css-onkibi" aria-hidden="true">
                                            <path fill="currentColor" d="M4 12l1.41 1.41L11 7.83V20h2V7.83l5.58 5.59L20 12l-8-8-8 8z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="new_card">
                                <a href="#" class="btn btn-primary w-100">
                                    <i class="fa fa-plus"></i>
                                    New Card
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="">
                <div class="tab-content" id="pills-tabContent">
                    {{-- grid card --}}
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="grid_card">
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-3 row-cols-xl-5 d-flex justify-content-center">
                                <div class="col mb-3 mb-xl-0">
                                    <div class="card overflow-hidden position-relative">
                                        <a href="#" class="stretched-link">
                                            <div class="card_header">
                                                <div class="card_profile h-100">
                                                    <img src="{{ asset('assets/images/default-user.png') }}" class="img-fluid" alt="User">
                                                </div>
                                                <div class="shape_divider">
                                                    <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57" xmlns="http://www.w3.org/2000/svg" class="css-1a7aau">
                                                        <path clip-rule="evenodd" d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z" fill="white" fill-rule="evenodd"></path>
                                                        <path clip-rule="evenodd" d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z " fill="white" fill-rule="evenodd"></path>
                                                        <path clip-rule="evenodd" d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z " fill-rule="evenodd"></path>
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
                                <div class="col mb-3 mb-xl-0">
                                    <div class="card overflow-hidden position-relative">
                                        <a href="#" class="stretched-link">
                                            <div class="card_header">
                                                <div class="card_profile h-100">
                                                    <img src="{{ asset('assets/images/default-user.png') }}" class="img-fluid" alt="User">
                                                </div>
                                                <div class="shape_divider">
                                                    <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57" xmlns="http://www.w3.org/2000/svg" class="css-1a7aau">
                                                        <path clip-rule="evenodd" d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z" fill="white" fill-rule="evenodd"></path>
                                                        <path clip-rule="evenodd" d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z " fill="white" fill-rule="evenodd"></path>
                                                        <path clip-rule="evenodd" d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z " fill-rule="evenodd"></path>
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
                                <div class="col mb-3 mb-xl-0">
                                    <div class="card position-relative overflow-hidden">
                                        <a href="#" class="stretched-link">
                                            <div class="card_header">
                                                <div class="card_profile h-100">
                                                    <img src="{{ asset('assets/images/avatar.png') }}" class="img-fluid" alt="">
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
                                                <div class="name">Prefix Firstname Middlename Lastname Suffix (Maiden Name)</div>
                                                <div class="accreditations">Accreditations</div>
                                                <div class="title">Title</div>
                                                <div class="department">Department</div>
                                            </div>
                                            <div class="card-footer mt-auto">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="name">Personal</div>
                                                    <div class="date d-flex align-items-center">
                                                        <img src="{{ asset('assets/images/icons/calendar.svg') }}" alt="Calendar">
                                                        Aug 11, 2024
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col mb-3 mb-xl-0">
                                    <div class="card position-relative overflow-hidden">
                                        <a href="#" class="stretched-link">
                                            <div class="card_header">
                                                <div class="card_profile h-100">
                                                    <img src="{{ asset('assets/images/user4.png') }}" class="img-fluid" alt="">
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
                                                <div class="name">Prefix Firstname Middlename Lastname Suffix (Maiden Name)</div>
                                                <div class="accreditations">Accreditations</div>
                                                <div class="title">Title</div>
                                                <div class="department">Department</div>
                                            </div>
                                            <div class="card-footer mt-auto">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="name">Personal</div>
                                                    <div class="date d-flex align-items-center">
                                                        <img src="{{ asset('assets/images/icons/calendar.svg') }}" alt="Calendar">
                                                        Aug 11, 2024
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col mb-3 mb-xl-0">
                                    <div class="card position-relative overflow-hidden">
                                        <a href="#" class="stretched-link">
                                            <div class="card_header">
                                                <div class="card_profile h-100">
                                                    <img src="{{ asset('assets/images/user2.png') }}" class="img-fluid" alt="">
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
                                                <div class="name">Prefix Firstname Middlename Lastname Suffix (Maiden Name)</div>
                                                <div class="accreditations">Accreditations</div>
                                                <div class="title">Title</div>
                                                <div class="department">Department</div>
                                            </div>
                                            <div class="card-footer mt-auto">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="name">Personal</div>
                                                    <div class="date d-flex align-items-center">
                                                        <img src="{{ asset('assets/images/icons/calendar.svg') }}" alt="Calendar">
                                                        Aug 11, 2024
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    {{-- list card --}}
                    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                        <div class="table-responsive">
                            <table class="table align-middle bg-white rounded-4 card_table table-hover">
                                <thead>
                                    <th class="text-uppercase" style="width:30%">Name</th>
                                    <th class="text-uppercase" style="width:20%">Title</th>
                                    <th class="text-uppercase" style="width:20%">Card</th>
                                    <th class="text-uppercase" style="width:15%">Date Created</th>
                                    <th class="text-uppercase" style="width:10%">Status</th>
                                    <th class="text-uppercase" style="width:5%"></th>
                                </thead>
                                <tbody>
                                    <tr class="overflow-hidden position-relative">
                                        <td>
                                            <a href="#" class="stretched-link">
                                                <img src="{{ asset('assets/images/default-user.png') }}" width="30" class="rounded mr-2" alt="">
                                            </a>
                                            <span>Daniela Riddeal</span>
                                        </td>
                                        <td>Aperiam quos dicta qd</td>
                                        <td><strong>Danieal riddeal</strong></td>
                                        <td>Aug 11, 2024</td>
                                        <td>
                                            <span class="badge badge-dark">Active</span>
                                        </td>
                                        <td class="action_btn">
                                            <div class="dropdown">
                                                <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a href="#" target="_blank" class="dropdown-item">
                                                        <i class="fa-regular fa-copy"></i>
                                                        Duplicate
                                                    </a>
                                                    <a href="#" class="dropdown-item">
                                                        <i class="fa fa-pause"></i>
                                                        Pause
                                                    </a>
                                                    <a href="#" id="deleteData" class="dropdown-item text-danger">
                                                        <i class="fa fa-trash"></i>
                                                        Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="overflow-hidden position-relative">
                                        <td>
                                            <a href="#" class="stretched-link">
                                                <img src="{{ asset('assets/images/default-user.png') }}" width="30" class="rounded mr-2" alt="">
                                            </a>
                                            <span>Daniela Riddeal</span>
                                        </td>
                                        <td>Aperiam quos dicta qd</td>
                                        <td><strong>Danieal riddeal</strong></td>
                                        <td>Aug 11, 2024</td>
                                        <td>
                                            <span class="badge badge-dark">Active</span>
                                        </td>
                                        <td class="action_btn">
                                            <div class="dropdown">
                                                <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a href="#" target="_blank" class="dropdown-item">
                                                        <i class="fa-regular fa-copy"></i>
                                                        Duplicate
                                                    </a>
                                                    <a href="#" class="dropdown-item">
                                                        <i class="fa fa-pause"></i>
                                                        Pause
                                                    </a>
                                                    <a href="#" id="deleteData" class="dropdown-item text-danger">
                                                        <i class="fa fa-trash"></i>
                                                        Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="overflow-hidden position-relative paused">
                                        <td>
                                            <a href="#" class="stretched-link">
                                                <img src="{{ asset('assets/images/default-user.png') }}" width="30" class="rounded mr-2" alt="">
                                            </a>
                                            <span>Daniela Riddeal</span>
                                        </td>
                                        <td>Aperiam quos dicta qd</td>
                                        <td><strong>Danieal riddeal</strong></td>
                                        <td>Aug 11, 2024</td>
                                        <td>
                                            <span class="badge badge-outline-danger">Paused</span>
                                        </td>
                                        <td class="action_btn">
                                            <div class="dropdown">
                                                <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a href="#" target="_blank" class="dropdown-item">
                                                        <i class="fa-regular fa-copy"></i>
                                                        Duplicate
                                                    </a>
                                                    <a href="#" class="dropdown-item">
                                                        <i class="fa fa-pause"></i>
                                                        Pause
                                                    </a>
                                                    <a href="#" id="deleteData" class="dropdown-item text-danger">
                                                        <i class="fa fa-trash"></i>
                                                        Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6">1 - 4 of 4 cards</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
