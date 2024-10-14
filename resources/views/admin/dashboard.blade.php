@extends('admin.layouts.master')
@section('dashboard', 'active')

@section('title') {{ $data['title'] ?? '' }} @endsection
@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $data['totalcards'] }}</h3>
                                <p>{{ __('messages.user_dashboard.total_cards') }}</p>
                            </div>
                            <div class="icon">
                                <i class="fa-solid fa-cart-shopping"></i>
                            </div>
                            <a href="{{ route('admin.card.index') }}" class="small-box-footer">More info
                                <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $data['plan'] }}</h3>
                                <p>{{ __('messages.user_dashboard.total_package') }}</p>
                            </div>
                            <div class="icon">
                                <i class="fa-solid fa-chart-simple"></i>
                            </div>
                            <a href="{{ route('admin.plan.index') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ $data['users']->count() }}</h3>
                                <p>{{ __('main.total_users') }}</p>
                            </div>
                            <div class="icon">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>
                            <a href="{{ route('admin.customer.index') }}" class="small-box-footer">More info <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">

                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>€{{ number_format($data['totalTransaction'], 2) }}</h3>
                                <p>{{ __('messages.user_dashboard.total_transaction') }}</p>
                            </div>
                            <div class="icon">
                                <i class="fa-solid fa-dollar-sign"></i>
                            </div>
                            <a href="{{ route('admin.transaction.index') }}" class="small-box-footer">More info
                                <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    {{-- <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <div class="info-box-content">
                                <span class="info-box-text">{{__('messages.user_dashboard.total_cards')}}</span>
                                <span class="info-box-number">{{$data['totalcards']}}</span>
                            </div>
                            <a href="{{route('admin.card.index')}}" class="stretched-link"></a>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <div class="info-box-content">
                                <span class="info-box-text">{{__('messages.user_dashboard.total_package')}}</span>
                                <span class="info-box-number">{{($data['plan'])}}</span>
                            </div>
                            <a href="{{route('admin.plan.index')}}" class="stretched-link"></a>
                        </div>
                    </div>

                    <div class="clearfix hidden-md-up"></div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <div class="info-box-content">
                                <span class="info-box-text">{{__('main.total_users')}}</span>
                                <span class="info-box-number">{{$data['users']->count()}}</span>
                            </div>
                            <a href="{{route('admin.customer.index')}}" class="stretched-link"></a>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <div class="info-box-content">
                                <span class="info-box-text">{{__('messages.user_dashboard.total_transaction')}}</span>
                                <span class="info-box-number">€{{number_format($data['totalTransaction'], 2)}}</span>
                            </div>
                            <a href="{{route('admin.transaction.index')}}" class="stretched-link"></a>
                        </div>
                    </div> --}}
                </div>
                <div class="row">
                    <div class="col-lg-6 col-6">
                        <div class="card">
                            <div class="card-header ui-sortable-handle" style="cursor: move;">
                                <h3 class="card-title">
                                    <i class="fas fa-chart-pie mr-1"></i>
                                    Sales
                                </h3>
                                <div class="card-tools">
                                    <ul class="nav nav-pills ml-auto">
                                        <li class="nav-item">
                                            <a class="nav-link active" href="#revenue-chart" data-toggle="tab">Area</a>
                                        </li>
                                        {{-- <li class="nav-item">
                                            <a class="nav-link" href="#sales-chart" data-toggle="tab">Donut</a>
                                        </li> --}}
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="tab-content p-0">

                                    <div class="chart tab-pane active" id="revenue-chart"
                                        style="position: relative; height: 300px;">
                                        <div class="chartjs-size-monitor">
                                            <div class="chartjs-size-monitor-expand">
                                                <div class=""></div>
                                            </div>
                                            <div class="chartjs-size-monitor-shrink">
                                                <div class=""></div>
                                            </div>
                                        </div>
                                        <canvas id="revenue-chart-canvas" height="300"
                                            style="height: 300px; display: block; width: 900px;" width="900"
                                            class="chartjs-render-monitor"></canvas>
                                    </div>
                                    <div class="chart tab-pane" id="sales-chart" style="position: relative; height: 300px;">
                                        <canvas id="sales-chart-canvas" height="0"
                                            style="height: 0px; display: block; width: 0px;" class="chartjs-render-monitor"
                                            width="0"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- card creation --}}
                    <div class="col-lg-6 col-6">
                        <div class="card">
                            <div class="card-header ui-sortable-handle" style="cursor: move;">
                                <h3 class="card-title">
                                    <i class="fas fa-id-card mr-1"></i>
                                    Card Creations
                                </h3>
                                <div class="card-tools">
                                    <ul class="nav nav-pills ml-auto">
                                        <li class="nav-item">
                                            <a class="nav-link active" href="#card-creation-chart"
                                                data-toggle="tab">Area</a>
                                        </li>
                                        {{-- Uncomment to add a second chart type
                                        <li class="nav-item">
                                            <a class="nav-link" href="#card-creation-pie-chart" data-toggle="tab">Pie</a>
                                        </li>
                                        --}}
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="tab-content p-0">
                                    <!-- Card Creation Chart Tab -->
                                    <div class="chart tab-pane active" id="card-creation-chart"
                                        style="position: relative; height: 300px;">
                                        <div class="chartjs-size-monitor">
                                            <div class="chartjs-size-monitor-expand">
                                                <div></div>
                                            </div>
                                            <div class="chartjs-size-monitor-shrink">
                                                <div></div>
                                            </div>
                                        </div>
                                        <canvas id="card-creation-chart-canvas" height="300"
                                            style="height: 300px; display: block; width: 900px;" width="900"
                                            class="chartjs-render-monitor"></canvas>
                                    </div>
                                    <!-- Card Creation Pie Chart Tab (hidden initially) -->
                                    <div class="chart tab-pane" id="card-creation-pie-chart"
                                        style="position: relative; height: 300px;">
                                        <canvas id="card-creation-pie-chart-canvas" height="0"
                                            style="height: 0px; display: block; width: 0px;"
                                            class="chartjs-render-monitor" width="0"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="">
                            <div class="card">
                                <div class="card-header">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="">
                                            <h4 class="card-title">{{ __('main.users') }}</h4>
                                        </div>
                                        <div class="">
                                            <a href="{{ route('admin.card.index') }}"
                                                class="btn btn-sm btn-primary">{{ __('main.view_all') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body p-0 table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>SN</th>
                                                <th>{{ __('main.image') }}</th>
                                                <th>{{ __('main.user') }}</th>
                                                <th>{{ __('main.date') }}</th>
                                                <th>{{ __('main.status') }}</th>
                                                <th>{{ __('main.actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data['users'] as $user)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <img src="{{ getPhoto($user->image) }}" width="50"
                                                            class="rounded-pill" alt="">
                                                    </td>
                                                    <td>{{ $user->name }}</td>


                                                    <td>
                                                        {{ date('d M Y', strtotime($user->created_at)) }} <br>
                                                        <small>{{ date('H:i:s', strtotime($user->created_at)) }}</small>

                                                    </td>
                                                    <td>
                                                        @if ($user->status == 1)
                                                            <span class="text-success">Active</span>
                                                        @else
                                                            <span class="text-danger">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                                type="button" data-toggle="dropdown"
                                                                aria-expanded="false">
                                                                {{ __('main.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                {{-- @if (Auth::user()->can('admin.card.index'))
                                                                <a href="{{route('admin.card.index',['user_id'=>$user->id])}}"
                                                                    class="cards  dropdown-item"
                                                                    data-id="{{ $user->id }}"
                                                                    title="{{__('main.cards')}}">
                                                                    {{ __('main.cards') }}
                                                                </a>
                                                            @endif
                                                                @if (Auth::user()->can('admin.customer.edit'))
                                                                <a href="javascript:void(0)"
                                                                    class="pass_change  dropdown-item"
                                                                    data-id="{{ $user->id }}"
                                                                    title="Password Edit">
                                                                    {{ __('main.change_password') }}
                                                                </a>
                                                            @endif --}}
                                                                @if (Auth::user()->can('admin.customer.view'))
                                                                    <a href="{{ route('admin.customer.view', $user->id) }}"
                                                                        class="view dropdown-item">{{ __('main.view') }}</a>
                                                                @endif

                                                                @if (Auth::user()->can('admin.customer.edit'))
                                                                    <a href="{{ route('admin.customer.edit', $user->id) }}"
                                                                        class="edit dropdown-item">{{ __('main.edit') }}</a>
                                                                @endif

                                                                @if (Auth::user()->can('admin.customer.delete'))
                                                                    <a href="{{ route('admin.customer.delete', $user->id) }}"
                                                                        id="deleteData"
                                                                        class="dropdown-item">{{ __('main.delete') }}</a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            {{-- <tr>
                                                <td>02</td>
                                                <td>
                                                    <img src="{{ asset('assets/images/default-user.png') }}" width="50"
                                                        class="rounded-pill" alt="">
                                                </td>
                                                <td>Ashley James Fletcher</td>

                                                <td>24 Feb, 2024</td>
                                                <td>
                                                    <span class="text-success">{{ __('main.active') }}</span>
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a href="#" target="_blank"
                                                                class="dropdown-item">{{ __('main.preview') }}</a>
                                                            <a href="#"
                                                                onclick="return confirm('Are you sure to change status?')"
                                                                class="dropdown-item">{{ __('main.deactive') }}</a>
                                                            <a href="#" id="deleteData"
                                                                class="dropdown-item text-danger">{{ __('main.delete') }}</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr> --}}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="">
                            <div class="card">
                                <div class="card-header">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="">
                                            <h4 class="card-title">{{ __('main.cards') }}</h4>
                                        </div>
                                        <div class="">
                                            <a href="{{ route('admin.card.index') }}"
                                                class="btn btn-sm btn-primary">{{ __('main.view_all') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body p-0 table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>SN</th>
                                                <th>{{ __('main.image') }}</th>
                                                <th>{{ __('main.card_name') }}</th>
                                                <th>{{ __('main.user') }}</th>
                                                <th>{{ __('main.link') }}</th>
                                                <th>{{ __('main.views') }}</th>
                                                <th>{{ __('main.date') }}</th>
                                                <th>{{ __('main.status') }}</th>
                                                <th>{{ __('main.actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data['cards'] as $card)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <img src="{{ getPhoto($card->profile_image) }}" width="50"
                                                            class="rounded-pill" alt="">
                                                    </td>
                                                    <td>{{ $card->first_name }} {{ $card->last_name }}</td>
                                                    <td>{{ $card->user->name }}</td>
                                                    <td>
                                                        <a href="#" class="text-info"
                                                            target="_blank">{{ $card->url_alias }}</a>
                                                    </td>
                                                    <td>{{ $card->analytics_count ?? '0' }}</td>
                                                    <td>
                                                        {{ date('d M Y', strtotime($card->created_at)) }}<br>
                                                        <small>{{ date('H:i:s', strtotime($card->created_at)) }}</small>

                                                    </td>
                                                    <td>
                                                        @if ($card->status == '1')
                                                            <span class="text-danger">Active</span>
                                                        @else
                                                            <span class="text-danger">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                                type="button" data-toggle="dropdown"
                                                                aria-expanded="false">
                                                                {{ __('messages.common.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a href="{{ route('card.preview', ['card_url' => $card->url_alias]) }}"
                                                                    target="_blank"
                                                                    class="dropdown-item">{{ __('messages.common.preview') }}</a>
                                                                <a href="{{ route('admin.card.status', ['id' => $card->id]) }}"
                                                                    onclick="return confirm('Are you sure to change status?')"
                                                                    class="dropdown-item">
                                                                    @if ($card->status == '1')
                                                                        {{ __('messages.common.deactive') }}
                                                                    @else
                                                                        {{ __('messages.common.active') }}
                                                                    @endif

                                                                </a>
                                                                <a href="{{ route('admin.card.edit', ['id' => $card->id]) }}"
                                                                    class="dropdown-item">{{ __('messages.common.edit') }}</a>
                                                                <a href="{{ route('admin.card.delete', ['id' => $card->id]) }}"
                                                                    id="deleteData"
                                                                    class="dropdown-item text-danger">{{ __('messages.common.delete') }}</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            {{-- <tr>
                                                <td>02</td>
                                                <td>
                                                    <img src="{{ asset('assets/images/default-user.png') }}"
                                                        width="50" class="rounded-pill" alt="">
                                                </td>
                                                <td>Ashley James Fletcher</td>
                                                <td>Jhon Doe</td>
                                                <td><a href="#" class="text-info" target="_blank">6626414acf5c5</a>
                                                </td>
                                                <td>12</td>
                                                <td>24 Feb, 2024</td>
                                                <td>
                                                    <span class="text-success">{{ __('main.active') }}</span>
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                            {{ __('main.actions') }}
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a href="#" target="_blank"
                                                                class="dropdown-item">{{ __('main.preview') }}</a>
                                                            <a href="#"
                                                                onclick="return confirm('Are you sure to change status?')"
                                                                class="dropdown-item">{{ __('main.deactive') }}</a>
                                                            <a href="#" id="deleteData"
                                                                class="dropdown-item text-danger">{{ __('main.delete') }}</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr> --}}
                                        </tbody>
                                    </table>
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
    <script>
        var salesChartCanvas = document.getElementById("revenue-chart-canvas").getContext("2d");
        var salesChartData = {
            labels: ["January", "February", "March", "April", "May", "June", "July"],
            datasets: [{
                    label: "Digital Goods",
                    backgroundColor: "rgba(60,141,188,0.9)",
                    borderColor: "rgba(60,141,188,0.8)",
                    pointRadius: false,
                    pointColor: "#3b8bba",
                    pointStrokeColor: "rgba(60,141,188,1)",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "rgba(60,141,188,1)",
                    data: [28, 48, 40, 19, 86, 27, 90],
                },
                {
                    label: "Electronics",
                    backgroundColor: "rgba(210, 214, 222, 1)",
                    borderColor: "rgba(210, 214, 222, 1)",
                    pointRadius: false,
                    pointColor: "rgba(210, 214, 222, 1)",
                    pointStrokeColor: "#c1c7d1",
                    pointHighlightFill: "#fff",
                    pointHighlightStroke: "rgba(220,220,220,1)",
                    data: [65, 59, 80, 81, 56, 55, 40],
                },
            ],
        };
        var salesChartOptions = {
            maintainAspectRatio: false,
            responsive: true,
            legend: {
                display: false
            },
            scales: {
                xAxes: [{
                    gridLines: {
                        display: false
                    }
                }],
                yAxes: [{
                    gridLines: {
                        display: false
                    }
                }]
            }
        };
        var salesChart = new Chart(salesChartCanvas, {
            type: "line",
            data: salesChartData,
            options: salesChartOptions
        });
        var pieChartCanvas = $("#sales-chart-canvas").get(0).getContext("2d");
        var pieData = {
            labels: ["Instore Sales", "Download Sales", "Mail-Order Sales"],
            datasets: [{
                data: [30, 12, 20],
                backgroundColor: ["#f56954", "#00a65a", "#f39c12"]
            }]
        };
        var pieOptions = {
            legend: {
                display: false
            },
            maintainAspectRatio: false,
            responsive: true
        };
        var pieChart = new Chart(pieChartCanvas, {
            type: "doughnut",
            data: pieData,
            options: pieOptions
        });
        var salesGraphChartCanvas = $("#line-chart").get(0).getContext("2d");
        var salesGraphChartData = {
            labels: ["2011 Q1", "2011 Q2", "2011 Q3", "2011 Q4", "2012 Q1", "2012 Q2", "2012 Q3", "2012 Q4", "2013 Q1",
                "2013 Q2"
            ],
            datasets: [{
                label: "Digital Goods",
                fill: false,
                borderWidth: 2,
                lineTension: 0,
                spanGaps: true,
                borderColor: "#efefef",
                pointRadius: 3,
                pointHoverRadius: 7,
                pointColor: "#efefef",
                pointBackgroundColor: "#efefef",
                data: [2666, 2778, 4912, 3767, 6810, 5670, 4820, 15073, 10687, 8432],
            }, ],
        };
    </script>
    <script>
        // Area Chart for Card Creations
        const ctxCardCreation = document.getElementById('card-creation-chart-canvas').getContext('2d');
        const cardCreationChart = new Chart(ctxCardCreation, {
            type: 'line', // Change to 'bar' or another type if desired
            data: {
                labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'], // Sample labels
                datasets: [{
                    label: 'Cards Created',
                    data: [10, 20, 30, 40, 50, 60, 70], // Sample data
                    backgroundColor: 'rgba(153, 102, 255, 0.2)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Optional: Pie Chart for Card Creation Breakdown
        const ctxCardCreationPie = document.getElementById('card-creation-pie-chart-canvas').getContext('2d');
        const cardCreationPieChart = new Chart(ctxCardCreationPie, {
            type: 'pie', // Pie chart type
            data: {
                labels: ['Design A', 'Design B', 'Design C'], // Sample categories
                datasets: [{
                    label: 'Card Types',
                    data: [30, 50, 20], // Sample breakdown data
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
@endpush
