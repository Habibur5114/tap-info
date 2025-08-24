@extends('user.layouts.app')

@section('title')
{{ $title ?? 'Digital Card Builder' }}
@endsection
@section('whatsappstore', 'active')

@push('style')

@endpush

@section('content')
<div class="content">
    <div class="container-fluid pt-3">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="m-4" style="display: flex; justify-content: flex-end; align-items: center;">
                        <h6 style="margin-right: auto;">{{ $title ?? 'Digital Card Builder' }}</h6>
                        <a href="{{ route('user.whatsappstore.settings') }}?part=Basic" class="btn btn-primary">{{
                            __('main.new_whatsapp_store') }}</a>
                    </div>

                    <div class="card-body p-0 table-responsive">
                        <table id="dataTables" class="table table-striped border-0">
                            <thead>
                                <tr>
                                    <th style="width:5%;">{{ __('main.sl') }}</th>
                                    <th style="width:20%;">{{ __('main.store_name') }}</th>
                                    <th style="width:10%;">{{ __('main.whatsapp_no') }}</th>
                                    <th style="width:7%;">{{ __('main.state') }}</th>
                                    <th style="width:7%;">{{ __('main.subscribers') }}</th>
                                    <th style="width:7%;">{{ __('main.status_W') }}</th>
                                    <th style="width:7%;">{{ __('main.created_at') }}</th>
                                    <th style="width:7%;">{{ __('main.action_W') }}</th>
                                </tr>
                            </thead>
                            <tbody class="mt-5">
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            <div class="media">
                                            <img class="mr-3" style="width: 60px;" src="https://infyvcards-demo.nyc3.digitaloceanspaces.com/whatsapp-logo/22688/jXTypFiDlcwSb6jMWlM6.png" alt="Generic placeholder image">
                                            <div class="media-body">
                                                <h6 class="mt-0"><a href="">My Store</a></h6>
                                                <a href="https://vcards.infyom.com/whatsapp-store/superstore ">https://vcards.infyom.com/whatsapp-store/superstore</a>
                                            </div>
                                            </div>
                                        </td>
                                        <td>+228 70303948</td>
                                         <td>
                                            <a href="" target="_blank" rel="noopener noreferrer">
                                                <i class="fa fa-bar-chart"></i>
                                            </a>
                                        </td>

                                        <td>
                                            <a href="" target="_blank" rel="noopener noreferrer">
                                                <i class="fa fa-users"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <label class="switch">
                                                <input type="checkbox" checked>
                                                <span class="slider round"></span>
                                            </label>
                                        </td>

                                        <td> <span class="badge badge-purple">Jul 07 2025</span></td>
                                        <td>
                                            <a href="" target="_blank" rel="noopener noreferrer">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                    <path
                                                        d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                                    <path fill-rule="evenodd"
                                                        d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                                                </svg>
                                            </a>
                                            <a href="" target="_blank" rel="noopener noreferrer">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="text-danger" width="16"
                                                    height="16" fill="currentColor" class="bi bi-trash3-fill"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5" />
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')

@endpush
