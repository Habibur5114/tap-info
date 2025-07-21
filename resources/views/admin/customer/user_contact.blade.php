@extends('admin.layouts.master')

@section('customer', 'active')
@section('title') {{ $data['title'] ?? __('main.manage_user_contact') }} @endsection

@php
    $user = $data['user'];
@endphp
@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h3 class="card-title">{{ __('main.manage_user_contact') }} ({{ $user->name }}
                                            {{ $user->last_name }})</h3>
                                    </div>

                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">{{ __('main.sl') }}</th>
                                            <th width="10%">{{ __('main.name') }}</th>
                                            <th width="10%">{{ __('main.email') }}</th>
                                            <th width="10%">{{ __('main.phone') }}</th>
                                            <th width="10%">{{ __('main.date') }}</th>
                                            <th width="10%">{{ __('main.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data['rows']) && count($data['rows']) > 0)
                                            @foreach ($data['rows'] as $key => $row)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $row->first_name }} {{ $row->last_name }}</td>
                                                    <td>
                                                        <a href="mailto:{{ $row->email }}">{{ $row->email }}</a>
                                                    </td>
                                                    <td>{{ $row->phone ?? 'n/a' }}</td>


                                                    <td>{{ date('d M Y', strtotime($row->created_at)) }}</td>

                                                    </td>
                                                    <td>

                                                        <div class="dropdown">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                                type="button" data-toggle="dropdown" aria-expanded="false">
                                                                {{ __('main.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <button class="dropdown-item view" data-toggle="modal"
                                                                    data-target="#view{{ $row->id }}exampleModalLong">
                                                                    <i class="fa-solid fa-eye"></i>
                                                                    {{ __('main.view') }}
                                                                </button>
                                                                {{-- @if (Auth::user()->can('admin.contact.edit'))
                                                                    <a href="javascript:void(0)" class="btn btn-secondary edit btn-xs" data-id="{{$row->id}}" >Edit</a>
                                                                @endif --}}
                                                                <a href="{{ route('admin.customer.userContactDelete', $row->id) }}"
                                                                    id="deleteData" class="dropdown-item">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                    {{ __('main.delete') }}
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- Modal view  -->
                                                <div class="modal fade" id="view{{ $row->id }}exampleModalLong"
                                                    data-backdrop="static" data-keyboard="false"
                                                    aria-labelledby="staticBackdropLabel" tabindex="-1" role="dialog"
                                                    aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <p class="modal-title" id="exampleModalLongTitle">
                                                                    {{ __('main.view_contact') }}
                                                                </p>

                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <div class="text-center">
                                                                    <div class="py-1">
                                                                        <div class="p-3">

                                                                            <div class="py-3">
                                                                                <h3 class="contact-name">
                                                                                    {{ $row->first_name }}
                                                                                    {{ $row->last_name }}</h3>
                                                                                @if ($row->email)
                                                                                    <p>
                                                                                        <a class="text-primary"
                                                                                            href="mailto:{{ $row->email }}">
                                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                                width="20"
                                                                                                height="20"
                                                                                                viewBox="0 0 24 24"
                                                                                                fill="none"
                                                                                                stroke="currentColor"
                                                                                                stroke-width="2"
                                                                                                stroke-linecap="round"
                                                                                                stroke-linejoin="round"
                                                                                                class="lucide lucide-mail">
                                                                                                <rect width="20"
                                                                                                    height="16" x="2"
                                                                                                    y="4" rx="2" />
                                                                                                <path
                                                                                                    d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                                                                            </svg>
                                                                                            <a class="text-primary"
                                                                                                href="mailto:{{ $row->email }}">{{ $row->email }}</a>
                                                                                    </p>
                                                                                @endif
                                                                                @if ($row->phone)
                                                                                    <p>
                                                                                        <a class="text-primary"
                                                                                            href="tel:{{ '+' . $row->dial_code . $row->phone }}">
                                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                                width="20"
                                                                                                height="20"
                                                                                                viewBox="0 0 24 24"
                                                                                                fill="none"
                                                                                                stroke="currentColor"
                                                                                                stroke-width="2"
                                                                                                stroke-linecap="round"
                                                                                                stroke-linejoin="round"
                                                                                                class="lucide lucide-phone-call">
                                                                                                <path
                                                                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                                                                                <path
                                                                                                    d="M14.05 2a9 9 0 0 1 8 7.94" />
                                                                                                <path
                                                                                                    d="M14.05 6A5 5 0 0 1 18 10" />
                                                                                            </svg>
                                                                                            {{ '+' . $row->dial_code . $row->phone }}</a>
                                                                                    </p>
                                                                                @endif
                                                                            </div>
                                                                            <div class="user_contact_info">
                                                                                @if ($row->location)
                                                                                    <p>
                                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                                            width="20" height="20"
                                                                                            viewBox="0 0 24 24"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-width="2"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            class="lucide lucide-map-pin">
                                                                                            <path
                                                                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                                                                            <circle cx="12"
                                                                                                cy="10" r="3" />
                                                                                        </svg>
                                                                                        {{ $row->location }}
                                                                                    </p>
                                                                                @endif
                                                                                @if ($row->job_title)
                                                                                    <p>
                                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                                            width="20" height="20"
                                                                                            viewBox="0 0 24 24"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-width="2"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            class="icon icon-tabler icons-tabler-outline icon-tabler-briefcase">
                                                                                            <path stroke="none"
                                                                                                d="M0 0h24v24H0z"
                                                                                                fill="none" />
                                                                                            <path
                                                                                                d="M3 7m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                                                                                            <path
                                                                                                d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2" />
                                                                                            <path d="M12 12l0 .01" />
                                                                                            <path
                                                                                                d="M3 13a20 20 0 0 0 18 0" />
                                                                                        </svg>
                                                                                        {{ $row->job_title }}
                                                                                    </p>
                                                                                @endif
                                                                                @if ($row->company)
                                                                                    <p>
                                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                                            width="20" height="20"
                                                                                            viewBox="0 0 24 24"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-width="2"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            class="lucide lucide-building">
                                                                                            <rect width="16"
                                                                                                height="20" x="4" y="2"
                                                                                                rx="2"
                                                                                                ry="2" />
                                                                                            <path d="M9 22v-4h6v4" />
                                                                                            <path d="M8 6h.01" />
                                                                                            <path d="M16 6h.01" />
                                                                                            <path d="M12 6h.01" />
                                                                                            <path d="M12 10h.01" />
                                                                                            <path d="M12 14h.01" />
                                                                                            <path d="M16 10h.01" />
                                                                                            <path d="M16 14h.01" />
                                                                                            <path d="M8 10h.01" />
                                                                                            <path d="M8 14h.01" />
                                                                                        </svg>
                                                                                        {{ $row->company }}
                                                                                    </p>
                                                                                @endif
                                                                                @if ($row->note)
                                                                                    <p>
                                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                                            width="20" height="20"
                                                                                            viewBox="0 0 24 24"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-width="2"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            class="lucide lucide-notebook-pen">
                                                                                            <path
                                                                                                d="M13.4 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7.4" />
                                                                                            <path d="M2 6h4" />
                                                                                            <path d="M2 10h4" />
                                                                                            <path d="M2 14h4" />
                                                                                            <path d="M2 18h4" />
                                                                                            <path
                                                                                                d="M21.378 5.626a1 1 0 1 0-3.004-3.004l-5.01 5.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z" />
                                                                                        </svg>
                                                                                        {!! nl2br($row->note) !!}
                                                                                    </p>
                                                                                @endif
                                                                                @if ($row->created_at)
                                                                                    <p>
                                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                                            width="20" height="20"
                                                                                            viewBox="0 0 24 24"
                                                                                            fill="none"
                                                                                            stroke="currentColor"
                                                                                            stroke-width="2"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            class="lucide lucide-calendar-days">
                                                                                            <path d="M8 2v4" />
                                                                                            <path d="M16 2v4" />
                                                                                            <rect width="18"
                                                                                                height="18" x="3" y="4"
                                                                                                rx="2" />
                                                                                            <path d="M3 10h18" />
                                                                                            <path d="M8 14h.01" />
                                                                                            <path d="M12 14h.01" />
                                                                                            <path d="M16 14h.01" />
                                                                                            <path d="M8 18h.01" />
                                                                                            <path d="M12 18h.01" />
                                                                                            <path d="M16 18h.01" />
                                                                                        </svg>
                                                                                        {{ date('M d, Y', strtotime($row->created_at)) }}
                                                                                    </p>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection

@push('script')
    <script type="text/javascript">
        $(document).on('click', '.view', function() {
            let cat_id = $(this).data('id');
            $.get('contact/' + cat_id + '/view', function(data) {
                console.log(data);
                $('#viewContactModal').modal('show');
                $('#modal_body').html(data);
            });
        });
    </script>
@endpush
