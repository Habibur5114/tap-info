@extends('user.layouts.app')

@section('title')
{{ $data['title'] ?? 'Taponlink' }}
@endsection

@section('dashboard', 'active')

@push('style')
<style>
    .bg-custom{
        background-color: #a2adb7 !important;
        color: #fff !important;
    }
</style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{__('main.dashboard')}}</li>
@endsection

@section('content')
    <!-- ======================= Dashboard start  ============================ -->
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>{{$totalCard}}</h3>
                                        <p>{{ __('main.cards') }}</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fa-solid fa-address-card"></i>
                                    </div>
                                    <a href="" class="small-box-footer">More info
                                        <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>

                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3>10</h3>
                                        <p>{{ __('main.most_viewd_cards') }}</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fa-solid fa-eye"></i>
                                    </div>
                                    <a href="" class="small-box-footer">More info <i
                                            class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>

                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h3>€ {{number_format($totalTransaction, 2)}}</h3>
                                        <p>{{ __('main.total_transaction') }}</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fa-solid fa-dollar-sign"></i>
                                    </div>
                                    <a href="{{ route('admin.customer.index') }}" class="small-box-footer">More info <i
                                            class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            <div class="col-lg-3 col-6">

                                <div class="small-box bg-danger">
                                    <div class="inner">
                                        <h3>{{$totalContact}}</h3>
                                        <p>{{__('main.new_contacts')}}</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fa-solid fa-user-plus"></i>
                                    </div>
                                    <a href="" class="small-box-footer">More info
                                        <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-custom">
                                    <div class="inner">
                                        <h3>{{$totalContact}}</h3>
                                        <p>{{__('main.free_plan')}} (05 days left)</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fa-regular fa-square-plus"></i>
                                    </div>
                                    <a href="" class="small-box-footer">More info
                                        <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box">
                            <span class="info-box-icon bg-info elevation-1">
                                <img src="{{ asset('assets/images/icons/card.svg')}}" alt="Cards">
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">{{__('main.cards')}}</span>
                                <span class="info-box-number">
                                    {{$totalCard}}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-danger elevation-1">
                                <img src="{{ asset('assets/images/icons/card.svg')}}" alt="Cards">
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">{{__('main.most_viewd_cards')}}</span>
                                <span class="info-box-number">10</span>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix hidden-md-up"></div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-success elevation-1">
                                <img src="{{ asset('assets/images/icons/transaction.svg')}}" alt="Cards">
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">{{__('main.total_transaction')}}</span>
                                <span class="info-box-number">€ {{number_format($totalTransaction, 2)}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-warning elevation-1">
                                <img src="{{ asset('assets/images/icons/contact.svg')}}" alt="Contacts">
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">{{__('main.new_contacts')}}</span>
                                <span class="info-box-number">{{$totalContact}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box mb-3">
                            <span class="info-box-icon bg-warning elevation-1">
                                <img src="{{ asset('assets/images/icons/plan.svg')}}" alt="Contacts">
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">{{__('main.subscription')}}</span>
                                <span class="info-box-number">
                                    {{__('main.free_plan')}} (05 days left)
                                </span>
                            </div>
                        </div>
                    </div> --}}

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4 class="card-title">{{__('main.latest_cards')}}</h4>
                                    </div>
                                    <div>
                                        <a href="theme.html" class="btn btn-sm btn-primary">{{__('main.add_new_card')}} <i
                                                class="fa fa-plus"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive">
                                <table id="dataTables" class="table table-bordered table-striped" style="min-width:1000px;">
                                    <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>{{__('main.card_name')}}</th>
                                            <th>{{__('main.image')}}</th>
                                            <th>{{__('main.link')}}</th>
                                            <th>{{__('main.views')}}</th>
                                            <th>{{__('main.date')}}</th>
                                            <th>{{__('main.status')}}</th>
                                            <th>{{__('main.actions')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cards as $key => $row)
                                        <tr>
                                            <td>{{$key+1}}</td>
                                            <td>{{$row->first_name ?? ''}}&nbsp;{{$row->last_name ?? ''}}</td>
                                            <td>
                                                <img src="{{ getProfile($row->profile_image) }}" width="50" class="rounded-pill" alt="">
                                            </td>
                                            <td><a href="{{route('card.preview', $row->url_alias)}}" class="text-info" target="_blank">{{$row->url_alias}}</a></td>
                                            <td>05</td>
                                            <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d M, Y') }}</td>
                                            <td>
                                                <span class="badge badge-{{$row->status == '1' ? 'success' : 'danger' }}">
                                                    {{$row->status == '1' ? __('main.active') : __('main.inactive') }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-secondary dropdown-toggle btn-sm" type="button"
                                                        data-toggle="dropdown" aria-expanded="false">
                                                       {{__('main.actions')}}
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a href="{{route('card.preview', $row->url_alias)}}" target="_blank" class="dropdown-item">{{__('main.preview')}}</a>
                                                        <a href="#" class="dropdown-item">{{__('main.share')}}</a>
                                                        <a href="#" class="dropdown-item text-success">{{__('main.set_as_live')}}</a>
                                                        <a href="{{route('user.card.edit', $row->id)}}" class="dropdown-item text-primary">{{__('main.edit')}}</a>
                                                        <a href="#" onclick="return confirm('Are you sure you want to delete this card?')" class="dropdown-item text-danger">{{__('main.delete')}}</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- ======================= Dashboard end  ============================ -->
@endsection

@push('script')
@endpush
