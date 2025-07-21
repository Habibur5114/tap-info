@extends('admin.layouts.master')
@section('dashboard', 'active')

@section('title') {{ $title ?? '' }} @endsection
@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-lg-3 col-sm-6">

                        <div class="small-box">
                            <div class="inner">
                                <h3>{{ $totalcards ?? 0 }}</h3>
                                <p>{{ __('main.total_cards') }}</p>
                            </div>
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"
                                    fill="none" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-shopping-cart">
                                    <circle cx="8" cy="21" r="1" />
                                    <circle cx="19" cy="21" r="1" />
                                    <path
                                        d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                                </svg>
                            </div>
                            <a href="{{ route('admin.card.index') }}" class="small-box-footer">{{ __('main.more_info') }}
                                <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">

                        <div class="small-box">
                            <div class="inner">
                                <h3>{{ $plan ?? '' }}</h3>
                                <p>{{ __('main.total_package') }}</p>
                            </div>
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"
                                    fill="none" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-package-open">
                                    <path d="M12 22v-9" />
                                    <path
                                        d="M15.17 2.21a1.67 1.67 0 0 1 1.63 0L21 4.57a1.93 1.93 0 0 1 0 3.36L8.82 14.79a1.655 1.655 0 0 1-1.64 0L3 12.43a1.93 1.93 0 0 1 0-3.36z" />
                                    <path
                                        d="M20 13v3.87a2.06 2.06 0 0 1-1.11 1.83l-6 3.08a1.93 1.93 0 0 1-1.78 0l-6-3.08A2.06 2.06 0 0 1 4 16.87V13" />
                                    <path
                                        d="M21 12.43a1.93 1.93 0 0 0 0-3.36L8.83 2.2a1.64 1.64 0 0 0-1.63 0L3 4.57a1.93 1.93 0 0 0 0 3.36l12.18 6.86a1.636 1.636 0 0 0 1.63 0z" />
                                </svg>
                            </div>
                            <a href="{{ route('admin.plan.index') }}" class="small-box-footer">{{ __('main.more_info') }} <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">

                        <div class="small-box">
                            <div class="inner">
                                <h3>{{ $users->count() }}</h3>
                                <p>{{ __('main.total_users') }}</p>
                            </div>
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"
                                    fill="none" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-user">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </div>
                            <a href="{{ route('admin.customer.index') }}"
                                class="small-box-footer">{{ __('main.more_info') }} <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <style>
                        .small-box .inner h3 {
                            font-size: clamp(1rem, 1.8vw, 1.8rem);
                            white-space: normal;
                            word-wrap: break-word;
                        }
                    </style>
                    <div class="col-lg-3 col-sm-6">

                        <div class="small-box">
                            <div class="inner">
                                <h3>{{ getCurrencySymbol() }} {{ number_format($totalTransaction, 2) }}</h3>
                                <p>{{ __('main.total_transaction') }}</p>
                            </div>
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"
                                    fill="none" stroke="#8a2be2" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-dollar-sign">
                                    <line x1="12" x2="12" y1="2" y2="22" />
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                                </svg>
                            </div>
                            <a href="{{ route('admin.transaction.index') }}"
                                class="small-box-footer">{{ __('main.more_info') }}
                                <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    {{ __('main.sales') }}
                                </h3>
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
                                    <div class="chart tab-pane" id="sales-chart"
                                        style="position: relative; height: 300px;">
                                        <canvas id="sales-chart-canvas" height="0"
                                            style="height: 0px; display: block; width: 0px;"
                                            class="chartjs-render-monitor" width="0"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- card creation --}}
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    {{ __('main.card_creations') }}
                                </h3>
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
                    <div class="col-xl-6">
                        <div class="">
                            <div class="card">
                                <div class="card-header">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="">
                                            <h4 class="card-title">{{ __('main.customers') }}</h4>
                                        </div>
                                        <div class="">
                                            <a href="{{ route('admin.customer.index') }}"
                                                class="btn btn-sm btn-primary">{{ __('main.view_all') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body p-0 table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('main.sl') }}</th>
                                                <th>{{ __('main.image') }}</th>
                                                <th>{{ __('main.user') }}</th>
                                                <th>{{ __('main.date') }}</th>
                                                <th>{{ __('main.status') }}</th>
                                                <th>{{ __('main.actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($users as $row)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <img src="{{ getPhoto($row->image) }}" width="50"
                                                            class="rounded-pill" alt="">
                                                    </td>
                                                    <td>{{ $row->name }} {{ $row->last_name }}</td>


                                                    <td>
                                                        {{ date('d M Y', strtotime($row->created_at)) }} <br>
                                                        <small>{{ date('H:i:s', strtotime($row->created_at)) }}</small>

                                                    </td>
                                                    <td>
                                                        @if ($row->status == 1)
                                                            <span class="text-success">{{ __('main.enabled') }}</span>
                                                        @elseif($row->status == 0)
                                                            <span class="text-danger">{{ __('main.expired') }}</span>
                                                        @else
                                                            <span class="text-danger">{{ __('main.disabled') }}</span>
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
                                                                <a href="{{route('admin.card.index',['user_id'=>$row->id])}}"
                                                                    class="cards  dropdown-item"
                                                                    data-id="{{ $row->id }}"
                                                                    title="{{__('main.cards')}}">
                                                                    {{ __('main.cards') }}
                                                                </a>
                                                            @endif
                                                                @if (Auth::user()->can('admin.customer.edit'))
                                                                <a href="javascript:void(0)"
                                                                    class="pass_change  dropdown-item"
                                                                    data-id="{{ $row->id }}"
                                                                    title="Password Edit">
                                                                    {{ __('main.change_password') }}
                                                                </a>
                                                            @endif --}}
                                                                @if (Auth::user()->can('admin.customer.view'))
                                                                    <a href="{{ route('admin.customer.view', $row->id) }}"
                                                                        class="view dropdown-item">{{ __('main.view') }}</a>
                                                                @endif

                                                                @if (Auth::user()->can('admin.customer.edit'))
                                                                    <a href="{{ route('admin.customer.edit', $row->id) }}"
                                                                        class="edit dropdown-item">{{ __('main.edit') }}</a>
                                                                @endif

                                                                @if (Auth::user()->can('admin.customer.delete'))
                                                                    <a href="{{ route('admin.customer.delete', $row->id) }}"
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
                    <div class="col-xl-6">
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
                                                <th>{{ __('main.sl') }}</th>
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
                                            @foreach ($cards as $row)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <img src="{{ getPhoto($row->profile_image) }}" width="50"
                                                            class="rounded-pill" alt="">
                                                    </td>
                                                    <td>{{ $row->first_name }} {{ $row->last_name }}</td>
                                                    <td>{{ $row->user?->name }} {{ $row->user?->last_name }}</td>
                                                    <td>
                                                        <a href="{{ route('card.preview', $row->url_alias) }}"
                                                            class="text-info" target="_blank">{{ $row->url_alias }}</a>
                                                    </td>
                                                    <td>{{ $row->total_view }}</td>
                                                    <td>
                                                        {{ date('d M Y', strtotime($row->created_at)) }}<br>
                                                        <small>{{ date('H:i:s', strtotime($row->created_at)) }}</small>

                                                    </td>
                                                    <td>
                                                        @if ($row->status == '1')
                                                            <span class="text-danger">{{ __('main.active') }}</span>
                                                        @else
                                                            <span class="text-danger">{{ __('main.inactive') }}</span>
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
                                                                <a href="{{ route('card.preview', ['card_url' => $row->url_alias]) }}"
                                                                    target="_blank"
                                                                    class="dropdown-item">{{ __('main.preview') }}</a>
                                                                <a href="{{ route('admin.card.status', ['id' => $row->id]) }}"
                                                                    onclick="return confirm('Are you sure to change status?')"
                                                                    class="dropdown-item">
                                                                    @if ($row->status == '1')
                                                                        {{ __('main.deactive') }}
                                                                    @else
                                                                        {{ __('main.active') }}
                                                                    @endif

                                                                </a>
                                                                <a href="{{ route('admin.card.edit', ['id' => $row->id]) }}"
                                                                    class="dropdown-item">{{ __('main.edit') }}</a>
                                                                <a href="{{ route('admin.card.delete', ['id' => $row->id]) }}"
                                                                    id="deleteData"
                                                                    class="dropdown-item text-danger">{{ __('main.delete') }}</a>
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
