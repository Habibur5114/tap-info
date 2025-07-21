@extends('admin.layouts.master')

@section('customer', 'active')
@section('title') {{ $data['title'] ?? __('main.user') }} @endsection

@push('style')
    <style>
        span.input-group-text {
            border-radius: 0 3px 3px 0;
        }

        .add_new {
            padding: 6px 15px;
        }
    </style>
@endpush
@php
    $localLanguage = Session::get('languageName');
@endphp
@section('content')
    <div class="content-wrapper">

        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-sm-flex align-items-center justify-content-between">
                                    <div class="mb-3 mb-sm-0">
                                        <h4 class="card-title d-block">{{ __('main.customer_list') }} </h4>
                                    </div>
                                    <div class="">
                                        <div class="d-flex align-items-center">
                                            <div class="mr-2">
                                                <form action="{{ route('admin.customer.index') }}" method="GET"
                                                    id="filter_form">
                                                    <select class="form-select form-control pt-0 pb-0" name="search"
                                                        id="search" style="height: 36px !important;">
                                                        <option value="" class="d-none">{{ __('main.select') }}
                                                        </option>
                                                        <option value="all"
                                                            {{ Request::get('search') == 'all' ? 'selected' : '' }}>
                                                            {{ __('main.all') }}
                                                        </option>
                                                        <option value="2"
                                                            {{ Request::get('search') == '2' ? 'selected' : '' }}>
                                                            {{ __('main.paid') }}
                                                        </option>
                                                        <option value="3"
                                                            {{ Request::get('search') == '3' ? 'selected' : '' }}>
                                                            {{ __('main.free') }}
                                                        </option>
                                                        <option value="4"
                                                            {{ Request::get('search') == '4' ? 'selected' : '' }}>
                                                            {{ __('main.not_verified') }}</option>
                                                        <option value="5"
                                                            {{ Request::get('search') == '5' ? 'selected' : '' }}>
                                                            {{ __('main.verified') }}
                                                        </option>
                                                        <option value="6"
                                                            {{ Request::get('search') == '6' ? 'selected' : '' }}>
                                                            {{ __('main.enabled') }}
                                                        </option>
                                                        <option value="7"
                                                            {{ Request::get('search') == '7' ? 'selected' : '' }}>
                                                            {{ __('main.disabled') }}
                                                        </option>
                                                        <option value="8"
                                                            {{ Request::get('search') == '8' ? 'selected' : '' }}>
                                                            {{ __('main.expired') }}
                                                        </option>
                                                    </select>

                                                </form>
                                            </div>
                                            <div class="">
                                                @if (Auth::user()->can('admin.customer.create'))
                                                    <a href="{{ route('admin.customer.create') }}"
                                                        class="btn btn-primary add_new btn-sm">{{ __('main.add_new') }}</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive p-0">
                                <table id="dataTables" class="table table-hover jsgrid-table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('main.sl') }}</th>
                                            <th>{{ __('main.image') }}</th>
                                            <th>{{ __('main.contact') }}</th>
                                            {{-- <th>{{ __('main.email') }}</th>
                                            <th>{{ __('main.phone') }}</th> --}}
                                            <th>{{ __('main.current_plan') }}</th>
                                            <th>{{ __('main.data') }}</th>
                                            <th>{{ __('main.status') }}</th>
                                            <th>{{ __('main.register_at') }}</th>
                                            <th>{{ __('main.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($data['rows']) && count($data['rows']) > 0)
                                            @foreach ($data['rows'] as $key => $row)
                                                @php
                                                    $today = \Carbon\Carbon::today();
                                                    $validDate = \Carbon\Carbon::parse($row->current_pan_valid_date);
                                                    $currentPlan = $row->current_pan_name;
                                                    $day = $today->diffInDays($validDate, false);
                                                    $day = $day < 0 ? 0 : $day;
                                                @endphp
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>
                                                        <img src="{{ getProfile($row->image) }}" class="img-fluid rounded"
                                                            alt="" width="50" height="50">
                                                        <div>{{ '#' . $row->id }}</div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <p class="mb-0 pb-1">{{ $row->name }} {{ $row->last_name }}
                                                            </p>
                                                            <p class="mb-0 pb-1"><a
                                                                    href="mailto:{{ $row->email }}">{{ $row->email }}</a>
                                                            </p>
                                                            <p class="mb-0 pb-1"><a
                                                                    href="tel:{{ $row->phone }}">{{ $row->phone ? '+' . $row->dial_code . $row->phone : '' }}</a>
                                                            </p>
                                                        </div>

                                                    </td>

                                                    <td><strong>{{ $currentPlan }}</strong>
                                                        ({{ $day }} {{ __('Days Left') }})
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <a
                                                                href="{{ route('admin.card.index', ['user_id' => $row->id]) }}">
                                                                <p class="mb-0 pb-1"> {{ __('main.card') }} -
                                                                    {{ count($row->card) }} </p>
                                                            </a>
                                                            <a href="{{ route('admin.customer.userContact', $row->id) }}">
                                                                <p class="mb-0 pb-1"> {{ __('main.contact') }} -
                                                                    {{ $row->userContacts->count() }} </p>
                                                            </a>
                                                            {{-- <p class="mb-0 pb-1"> {{ __('main.contact_message') }} - 0 </p> --}}
                                                        </div>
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
                                                    <td>{{ $row->created_at }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-xs btn-secondary dropdown-toggle btn-sm"
                                                                type="button" data-toggle="dropdown" aria-expanded="false">
                                                                {{ __('main.actions') }}
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                @if (Auth::user()->can('admin.customer.view'))
                                                                    <a href="{{ route('admin.customer.login', $row->id) }}"
                                                                        class="login  dropdown-item"
                                                                        data-id="{{ $row->id }}"
                                                                        title="{{ __('main.login_as_customer') }}">
                                                                        <i class="fa-solid fa-right-to-bracket"></i>
                                                                        {{ __('main.login_as_customer') }}
                                                                    </a>
                                                                @endif
                                                                @if (Auth::user()->can('admin.card.view'))
                                                                    <a href="{{ route('admin.card.index', ['user_id' => $row->id]) }}"
                                                                        class="cards  dropdown-item"
                                                                        data-id="{{ $row->id }}"
                                                                        title="{{ __('main.cards') }}">
                                                                        <i class="fa-regular fa-address-card"></i>
                                                                        {{ __('main.cards') }}
                                                                    </a>
                                                                @endif
                                                                @if (Auth::user()->can('admin.customer.edit'))
                                                                    <a href="javascript:void(0)"
                                                                        class="pass_change  dropdown-item"
                                                                        data-id="{{ $row->id }}"
                                                                        title="Password Edit">
                                                                        <i class="fa-solid fa-key"></i>
                                                                        {{ __('main.change_password') }}
                                                                    </a>
                                                                @endif
                                                                @if (Auth::user()->can('admin.customer.view'))
                                                                    <a href="{{ route('admin.customer.view', $row->id) }}"
                                                                        class="view dropdown-item">
                                                                        <i class="fa-solid fa-eye"></i>
                                                                        {{ __('main.view') }}
                                                                    </a>
                                                                @endif
                                                                <li>
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item open-subscription-modal"
                                                                        style="font-size: 16px;" data-bs-toggle="modal"
                                                                        data-bs-target="#subscription_modal"
                                                                        data-id="{{ $row->id }}">
                                                                        <i class="fa-solid fa-cubes"></i>
                                                                        {{ __('main.subscription') }}
                                                                    </a>
                                                                </li>

                                                                @if (Auth::user()->can('admin.customer.edit'))
                                                                    <a href="{{ route('admin.customer.edit', $row->id) }}"
                                                                        class="edit dropdown-item">
                                                                        <i class="fa-regular fa-pen-to-square"></i>
                                                                        {{ __('main.edit') }}
                                                                    </a>
                                                                @endif

                                                                @if (Auth::user()->can('admin.customer.delete'))
                                                                    <a href="{{ route('admin.customer.delete', $row->id) }}"
                                                                        id="deleteData" class="dropdown-item">
                                                                        <i class="fa-solid fa-trash-can"></i>
                                                                        {{ __('main.delete') }}
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>

                                                    </td>
                                                </tr>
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

    {{-- Password edit modal --}}
    <div class="modal fade" id="editPasswordModal" tabindex="-1" aria-labelledby="editPasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPasswordModalLabel">{{ __('main.change_password') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('assets/images/icons/close.svg') }}" alt="">
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.customer.password.change') }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="user_id" id="user_id">
                        <div class="form-group">
                            <label for="code" class="form-label">{{ __('main.Password') }} <span
                                    class="text-danger">*</span></label>
                            <div class="input-group input-group-flat">
                                <input type="password" name="password" id="password-field" class="form-control"
                                    placeholder="{{ __('main.new_password') }}" autocomplete="off" required>
                                <span class="input-group-text">
                                    <a href="javascript:void(0)"
                                        class="link-secondary fa fa-fw fa-eye field-icon toggle-password"
                                        toggle="#password-field" style="color: #8a2be2">
                                    </a>
                                </span>
                            </div>
                        </div>
                        <div class="form-group float-right">
                            <button type="button" class="btn btn-danger"
                                data-dismiss="modal">{{ __('main.cancel') }}</button>
                            <button type="submit" class="btn btn-primary">{{ __('main.update') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="subscription_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title fs-5" id="exampleModalLabel">{{ __('main.subscription') }}</div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('assets/images/icons/close.svg') }}" alt="">
                    </button>
                </div>
                <div class="modal-body p-lg-4">
                    <div id="modal_body"></div>
                </div>
            </div>
        </div>
    </div>



@endsection
@push('script')
    <script type="text/javascript">
        $(document).on('click', '.pass_change', function() {
            let user_id = $(this).data('id');
            $('#user_id').val(user_id);
            $('#editPasswordModal').modal('show');
        });
        // password show hide
        $(".toggle-password").click(function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $($(this).attr("toggle"));
            if (input.attr("type") == "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
        $(document).ready(function() {
            $('#search').on('change', function() {
                $('#filter_form').submit();
            });
        });

        $(document).on('click', '.open-subscription-modal', function() {
            let id = $(this).data('id');

            $.get('customer/subscription/' + id, function(response) {
                // Inject the fetched HTML content into the modal body
                $('#modal_body').html(response.html);
                // Show the modal
                $('#subscription_modal').modal('show');

                $('#plan_id').off('change').on('change', function() {
                    const selectedOption = $(this).find(':selected');
                    // console.log(selectedOption);

                    const duration = selectedOption.attr('data-duration');
                    const price = selectedOption.attr('data-price');

                    // console.log(price);
                    // console.log(duration);

                    if (duration) {
                        // console.log('duration has value');
                        $('#plan-duration-container').show();
                        $('#plan_duration').val(duration);
                    } else {
                        // console.log('duration has no value');
                        $('#plan-duration-container').hide();
                        $('#plan_duration').val('');
                    }

                    if (price != 0) {
                        // console.log('duration has value');
                        $('#plan-price-container').show();
                        $('#plan_price').val(price);
                    } else {
                        // console.log('duration has no value');
                        $('#plan-price-container').hide();
                        $('#plan_price').val('');
                    }
                });
            }).fail(function() {
                alert('Failed to load subscription details. Please try again.');
            });
        });
    </script>
@endpush
