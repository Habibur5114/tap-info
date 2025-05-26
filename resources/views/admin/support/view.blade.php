@extends('admin.layouts.master')
@section('support', 'active')

@section('title') {{ $title ?? '' }} @endsection

@push('style')
    <style>
        .stretch-card>.card {
            width: 100%;
            min-width: 100%
        }

        body {
            background-color: #f9f9fa
        }

        .flex {
            -webkit-box-flex: 1;
            -ms-flex: 1 1 auto;
            flex: 1 1 auto
        }

        @media (max-width:991.98px) {
            .padding {
                padding: 1.5rem
            }
        }

        @media (max-width:767.98px) {
            .padding {
                padding: 1rem
            }
        }

        .padding {
            padding: 3rem
        }

        .box.box-warning {
            border-top-color: #8a2be2;
        }

        .box {
            position: relative;
            border-radius: 3px;
            background: #ffffff;
            border-top: 3px solid #d2d6de;
            margin-bottom: 20px;
            width: 100%;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
        }

        .box-header.with-border {
            border-bottom: 1px solid #f4f4f4
        }

        .box-header.with-border {
            border-bottom: 1px solid #f4f4f4;
        }

        .box-header {
            color: #444;
            display: block;
            padding: 10px;
            position: relative;
        }

        .box-header:before,
        .box-body:before,
        .box-footer:before,
        .box-header:after,
        .box-body:after,
        .box-footer:after {
            content: " ";
            display: table;
        }

        .box-header {
            color: #444;
            display: block;
            padding: 10px;
            position: relative
        }

        .box-header>.fa,
        .box-header>.glyphicon,
        .box-header>.ion,
        .box-header .box-title {
            display: inline-block;
            font-size: 18px;
            margin: 0;
            line-height: 1;
        }

        .box-header>.box-tools {
            position: absolute;
            right: 10px;
            top: 5px;
        }

        .box-header>.box-tools [data-toggle="tooltip"] {
            position: relative;
        }

        .bg-yellow,
        .callout.callout-warning,
        .alert-warning,
        .label-warning,
        .modal-warning .modal-body {
            background-color: #8a2be2 !important;
        }

        .bg-yellow {
            color: #fff !important;
        }

        .btn {
            border-radius: 3px;
            -webkit-box-shadow: none;
            box-shadow: none;
            border: 1px solid transparent;
        }

        .btn-box-tool {
            padding: 5px;
            font-size: 12px;
            background: transparent;
            color: #97a0b3;
        }

        .direct-chat .box-body {
            border-bottom-right-radius: 0;
            border-bottom-left-radius: 0;
            position: relative;
            overflow-x: hidden;
            padding: 0;
        }

        .box-body {
            border-top-left-radius: 0;
            border-top-right-radius: 0;
            border-bottom-right-radius: 3px;
            border-bottom-left-radius: 3px;
            padding: 10px;
        }

        .box-header:before,
        .box-body:before,
        .box-footer:before,
        .box-header:after,
        .box-body:after,
        .box-footer:after {
            content: " ";
            display: table;
        }

        .direct-chat-messages {
            -webkit-transform: translate(0, 0);
            -ms-transform: translate(0, 0);
            -o-transform: translate(0, 0);
            transform: translate(0, 0);
            padding: 10px;
            height: 250px;
            overflow: auto;
        }

        .direct-chat-messages,
        .direct-chat-contacts {
            -webkit-transition: -webkit-transform .5s ease-in-out;
            -moz-transition: -moz-transform .5s ease-in-out;
            -o-transition: -o-transform .5s ease-in-out;
            transition: transform .5s ease-in-out;
        }



        .direct-chat-msg {
            margin-bottom: 10px;
        }

        .direct-chat-msg,
        .direct-chat-text {
            display: block;
        }

        .direct-chat-info {
            display: block;
            margin-bottom: 2px;
            font-size: 12px;
        }

        .direct-chat-timestamp {
            color: #999;
        }

        .btn-group-vertical>.btn-group:after,
        .btn-group-vertical>.btn-group:before,
        .btn-toolbar:after,
        .btn-toolbar:before,
        .clearfix:after,
        .clearfix:before,
        .container-fluid:after,
        .container-fluid:before,
        .container:after,
        .container:before,
        .dl-horizontal dd:after,
        .dl-horizontal dd:before,
        .form-horizontal .form-group:after,
        .form-horizontal .form-group:before,
        .modal-footer:after,
        .modal-footer:before,
        .modal-header:after,
        .modal-header:before,
        .nav:after,
        .nav:before,
        .navbar-collapse:after,
        .navbar-collapse:before,
        .navbar-header:after,
        .navbar-header:before,
        .navbar:after,
        .navbar:before,
        .pager:after,
        .pager:before,
        .panel-body:after,
        .panel-body:before,
        .row:after,
        .row:before {
            display: table;
            content: " ";
        }

        .direct-chat-img {
            border-radius: 50%;
            float: left;
            width: 40px;
            height: 40px;
        }

        .direct-chat-text {
            border-radius: 5px;
            position: relative;
            padding: 5px 10px;
            background: #d2d6de;
            border: 1px solid #d2d6de;
            margin: 5px 0 0 50px;
            color: #444;
        }

        .direct-chat-msg,
        .direct-chat-text {
            display: block;
        }

        .direct-chat-text:before {
            border-width: 6px;
            margin-top: -6px;
        }

        .direct-chat-text:after,
        .direct-chat-text:before {
            position: absolute;
            right: 100%;
            top: 15px;
            border: solid transparent;
            border-right-color: #d2d6de;
            content: ' ';
            height: 0;
            width: 0;
            pointer-events: none;
        }

        .direct-chat-text:after {
            border-width: 5px;
            margin-top: -5px;
        }

        .direct-chat-text:after,
        .direct-chat-text:before {
            position: absolute;
            right: 100%;
            top: 15px;
            border: solid transparent;
            border-right-color: #d2d6de;
            content: ' ';
            height: 0;
            width: 0;
            pointer-events: none;
        }

        :after,
        :before {
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
        }

        .direct-chat-msg:after {
            clear: both;
        }

        .direct-chat-msg:after {
            content: " ";
            display: table;
        }

        .direct-chat-info {
            display: block;
            margin-bottom: 2px;
            font-size: 12px;
        }

        .right .direct-chat-img {
            float: right;
        }

        .direct-chat-warning .right>.direct-chat-text {
            background: #8a2be2;
            border-color: #8a2be2;
            color: #fff;
        }

        .right .direct-chat-text {
            margin-right: 50px;
            margin-left: 0;
        }

        .box-footer {
            border-top-left-radius: 0;
            border-top-right-radius: 0;
            border-bottom-right-radius: 3px;
            border-bottom-left-radius: 3px;
            border-top: 1px solid #f4f4f4;
            padding: 10px;
            background-color: #fff;
        }

        .box-header:before,
        .box-body:before,
        .box-footer:before,
        .box-header:after,
        .box-body:after,
        .box-footer:after {
            content: " ";
            display: table;
        }


        .input-group-btn {
            position: relative;
            font-size: 0;
            white-space: nowrap;
        }

        .input-group-btn:last-child>.btn,
        .input-group-btn:last-child>.btn-group {
            z-index: 2;
            margin-left: -1px;
        }

        .btn-warning {
            color: #fff;
            background-color: #8a2be2;
            border-color: #8a2be2;
        }

        .custom-right {
            text-align: right;
        }

        .direct-chat-messages {
            scroll-behavior: smooth;
        }
    </style>
    <style>
        .ticket-info {
            padding: 1.25rem;
            background-color: #ffffff;
            border-radius: 0.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #f0f0f0;
        }

        .ticket-header {
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .ticket-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .ticket-meta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            align-items: center;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .meta-label {
            font-weight: 500;
            color: #6c757d;
        }

        .meta-value {
            font-weight: 500;
        }

        .form-select.change-status {
            background-color: transparent;
            background-image: none;
            padding-right: 1.5rem;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            border-bottom: 1px solid #dee2e6;
            border-radius: 0;
            padding: 0.125rem 1.5rem 0.125rem 0;
        }

        .form-select.change-status:hover {
            border-bottom-color: #0d6efd;
        }

        .text-primary {
            color: #0d6efd;
        }

        .text-warning {
            color: #ffc107;
        }

        .text-danger {
            color: #dc3545;
        }

        .text-dark {
            color: #212529;
        }
    </style>
@endpush
@section('content')
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="">
                                        <h4 class="card-title">{{ $title ?? __('main.view_plan') }} <span
                                                class="mx-3">#{{ $support->ticket_number ?? null }}</span>
                                        </h4>
                                    </div>
                                    <div class="">
                                        <a href="{{ route('admin.support.index') }}"
                                            class="btn btn-sm btn-primary">{{ __('main.back') }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                {{-- <div class="container">
                                    <p class="mt-2"><b>{{__('main.date')}}:</b>
                                        <span>{{ date('M d, Y h:i A', strtotime($support->created_at)) }}</span>

                                    <p><b>{{__('main.status')}}:</b>
                                        <select id="status"
                                            class="form-select change-status border-0 border-bottom fw-semibold 
                                            {{ $support->status == '0' ? 'text-primary' : '' }}
                                            {{ $support->status == '1' ? 'text-warning' : '' }}
                                            {{ $support->status == '2' ? 'text-danger' : '' }}
                                            {{ $support->status == '3' ? 'text-dark' : '' }}"
                                            data-id="{{ $support->id }}" style="border-radius: 0; font-size: 0.875rem;">
                                            <option value="0" class="text-primary"
                                                {{ $support->status == '0' ? 'selected' : '' }}>
                                                {{ __('main.pending') }}
                                            </option>
                                            <option value="1" class="text-warning"
                                                {{ $support->status == '1' ? 'selected' : '' }}>
                                                {{ __('main.open') }}
                                            </option>
                                            <option value="2" class="text-danger"
                                                {{ $support->status == '2' ? 'selected' : '' }}>
                                                {{ __('main.reject') }}
                                            </option>
                                            <option value="3" class="text-dark"
                                                {{ $support->status == '3' ? 'selected' : '' }}>
                                                {{ __('main.close') }}
                                            </option>
                                        </select>
                                    </p>
                                    <p><b>{{__('main.priority')}}:</b>
                                        @if ($support->priority == 'Low')
                                            <span class="text-primary">{{__('main.low')}}</span>
                                        @elseif ($support->priority == 'Medium')
                                            <span class="text-warning">{{__('main.medium')}}</span>
                                        @elseif ($support->priority == 'High')
                                            <span class="text-danger">{{__('main.high')}}</span>
                                        @endif
                                    </p>
                                    <p class="my-2"><b>{{__('main.subject')}}:</b> {{ $support->subject ?? null }}</p>
                                </div> --}}

                                <div class="container mb-3">
                                    <div class="ticket-info">
                                        <!-- Header Section with Title -->
                                        <div class="ticket-header">
                                            <h3 class="ticket-title">{{ $support->subject ?? __('main.no_subject') }}</h3>
                                            <div class="text-muted small d-flex">
                                                {{-- {{ __('main.created_at') }}: --}}
                                                {{ date('M d, Y h:i A', strtotime($support->created_at)) }}
                                                <span class="mx-3">#{{ $support->ticket_number ?? null }}</span>
                                            </div>
                                        </div>

                                        <!-- Meta Information Row -->
                                        <div class="ticket-meta-row">
                                            <!-- Status -->
                                            <div class="meta-item">
                                                <span class="meta-label">{{ __('main.status') }}:</span>
                                                <select id="status"
                                                    class="form-select change-status fw-semibold 
                    {{ $support->status == '0' ? 'text-primary' : '' }}
                    {{ $support->status == '1' ? 'text-warning' : '' }}
                    {{ $support->status == '2' ? 'text-danger' : '' }}
                    {{ $support->status == '3' ? 'text-dark' : '' }}"
                                                    data-id="{{ $support->id }}">
                                                    <option value="0" class="text-primary"
                                                        {{ $support->status == '0' ? 'selected' : '' }}>
                                                        {{ __('main.pending') }}
                                                    </option>
                                                    <option value="1" class="text-warning"
                                                        {{ $support->status == '1' ? 'selected' : '' }}>
                                                        {{ __('main.open') }}
                                                    </option>
                                                    <option value="2" class="text-danger"
                                                        {{ $support->status == '2' ? 'selected' : '' }}>
                                                        {{ __('main.reject') }}
                                                    </option>
                                                    <option value="3" class="text-dark"
                                                        {{ $support->status == '3' ? 'selected' : '' }}>
                                                        {{ __('main.close') }}
                                                    </option>
                                                </select>
                                            </div>

                                            <!-- Priority -->
                                            <div class="meta-item">
                                                <span class="meta-label">{{ __('main.priority') }}:</span>
                                                <span
                                                    class="meta-value 
                    @if ($support->priority == 'Low') text-primary
                    @elseif ($support->priority == 'Medium') text-warning
                    @elseif ($support->priority == 'High') text-danger @endif">
                                                    @if ($support->priority == 'Low')
                                                        {{ __('main.low') }}
                                                    @elseif ($support->priority == 'Medium')
                                                        {{ __('main.medium') }}
                                                    @elseif ($support->priority == 'High')
                                                        {{ __('main.high') }}
                                                    @endif
                                                </span>
                                            </div>

                                            <!-- Updated At -->
                                            <div class="meta-item">
                                                <span class="meta-label">{{ __('main.last_updated') }}:</span>
                                                <span class="meta-value">{{ $support->updated_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="page-content page-container mt-2" id="page-content">
                                    <div class="px-0 px-md-5">
                                        <div class="row justify-content-center">
                                            <div class="card col-md-9">

                                                <div class="box box-warning direct-chat direct-chat-warning">
                                                    <div class="box-header with-border">
                                                        <h3 class="box-title">{{ __('main.chat_messages') }}</h3>

                                                    </div>

                                                    <div class="box-body">

                                                        <div class="direct-chat-messages" style="height: 500px">

                                                            @foreach ($support->supportDetails as $item)
                                                                @if ($item->admin_id == null)
                                                                    <div class="direct-chat-msg">
                                                                        <div class="direct-chat-info clearfix">
                                                                            <span
                                                                                class="direct-chat-name pull-left">{{ $support->user->name . ' ' . $support->user->last_name }}</span>
                                                                            <span
                                                                                class="direct-chat-timestamp mx-1 pull-right">
                                                                                {{ $support->created_at->format('d M, h:i A') }}</span>
                                                                        </div>

                                                                        <img class="direct-chat-img"
                                                                            src="{{ getProfile($item->user->image) }}"
                                                                            alt="User">

                                                                        @if ($item->message)
                                                                            <div class="direct-chat-text">
                                                                                {!! $item->message !!}
                                                                            </div>
                                                                        @endif
                                                                        @foreach ($item->supportFiles as $file)
                                                                            <div class="col-md-6">
                                                                                <div class="direct-chat-text">
                                                                                    <div class="row justify-content-center">
                                                                                        @if ($file->file_ext == 'pdf')
                                                                                            <a
                                                                                                href="{{ asset($file->file_path) }}">
                                                                                                <img class="img"
                                                                                                    style="max-height:200px"
                                                                                                    src="https://img.icons8.com/color/48/000000/pdf.png"
                                                                                                    alt="PDF File">
                                                                                            </a>
                                                                                        @elseif($file->file_ext == 'docx' || $file->file_ext == 'doc')
                                                                                            <a
                                                                                                href="{{ asset($file->file_path) }}">
                                                                                                <img class="img"
                                                                                                    style="max-height:200px"
                                                                                                    src="https://img.icons8.com/color/48/000000/ms-word.png"
                                                                                                    alt="Word File">
                                                                                            </a>
                                                                                        @elseif($file->file_ext == 'jpg' || $file->file_ext == 'jpeg' || $file->file_ext == 'png' || $file->file_ext == 'webp')
                                                                                            <a
                                                                                                href="{{ asset($file->file_path) }}">
                                                                                                <img class="img"
                                                                                                    width="100%"
                                                                                                    src="{{ asset($file->file_path) }}"
                                                                                                    alt="Image File"></a>
                                                                                        @else
                                                                                            <a
                                                                                                href="{{ asset($file->file_path) }}">
                                                                                                <img class="img"
                                                                                                    style="max-height:200px"
                                                                                                    src="https://img.icons8.com/ios/48/000000/file.png"
                                                                                                    alt="File">
                                                                                            </a>
                                                                                        @endif


                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach


                                                                    </div>
                                                                @else
                                                                    <div class="direct-chat-msg right">
                                                                        <div class="direct-chat-info custom-right clearfix">
                                                                            <span
                                                                                class="direct-chat-timestamp pull-left mx-2">{{ $support->created_at->format('d M, h:i A') }}</span>
                                                                            <span
                                                                                class="direct-chat-name pull-right">{{ $support->admin->name ?? 'Admin' }}</span>
                                                                        </div>

                                                                        <img class="direct-chat-img"
                                                                            src="{{ getProfile($item->admin->image) }}"
                                                                            alt="Admin">
                                                                        @if ($item->message)
                                                                            <div class="direct-chat-text">
                                                                                {!! $item->message !!}
                                                                            </div>
                                                                        @endif
                                                                        <div class="row justify-content-end">

                                                                            @foreach ($item->supportFiles as $file)
                                                                                <div class="col-md-6">
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="direct-chat-text">

                                                                                        @if ($file->file_ext == 'pdf')
                                                                                            <a
                                                                                                href="{{ asset($file->file_path) }}">
                                                                                                <img class="img"
                                                                                                    style="max-height:200px"
                                                                                                    src="https://img.icons8.com/color/48/000000/pdf.png"
                                                                                                    alt="PDF File">
                                                                                            </a>
                                                                                        @elseif($file->file_ext == 'docx' || $file->file_ext == 'doc')
                                                                                            <a
                                                                                                href="{{ asset($file->file_path) }}">
                                                                                                <img class="img"
                                                                                                    style="max-height:200px"
                                                                                                    src="https://img.icons8.com/color/48/000000/ms-word.png"
                                                                                                    alt="Word File">
                                                                                            </a>
                                                                                        @elseif($file->file_ext == 'jpg' || $file->file_ext == 'jpeg' || $file->file_ext == 'png' || $file->file_ext == 'webp')
                                                                                            <a
                                                                                                href="{{ asset($file->file_path) }}">
                                                                                                <img class="img"
                                                                                                    width="100%"
                                                                                                    src="{{ asset($file->file_path) }}"
                                                                                                    alt="Image File"></a>
                                                                                        @else
                                                                                            <a
                                                                                                href="{{ asset($file->file_path) }}">
                                                                                                <img class="img"
                                                                                                    style="max-height:200px"
                                                                                                    src="https://img.icons8.com/ios/48/000000/file.png"
                                                                                                    alt="File">
                                                                                            </a>
                                                                                        @endif


                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>

                                                                    </div>
                                                                @endif
                                                            @endforeach



                                                        </div>

                                                    </div>

                                                    <div class="box-footer">
                                                        <form action="{{ route('admin.support.messageStore') }}"
                                                            method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="input-group"
                                                                style="border: 1px solid #ccc; border-radius: 5px;">
                                                                <!-- Attachment Icon -->
                                                                <div class="input-group-prepend"
                                                                    style="border-right: 1px solid #ccc;">
                                                                    <button type="button" class="btn btn-light"
                                                                        onclick="document.getElementById('fileInput').click()">
                                                                        <i class="fa fa-paperclip"></i>
                                                                    </button>
                                                                    <input id="fileInput" class="d-none" name="files[]"
                                                                        type="file" accept="image/*, .pdf, .doc, .docx"
                                                                        multiple onchange="previewImages(event)">
                                                                </div>

                                                                <!-- Message Input -->
                                                                <input type="text" name="message"
                                                                    placeholder="Type Message ..." class="form-control">

                                                                <input type="hidden" name="ticket_id"
                                                                    value="{{ $support->id }}">
                                                                <input type="hidden" name="admin_id"
                                                                    value="{{ auth()->guard('admin')->id() }}">

                                                                <!-- Send Button -->
                                                                <div class="input-group-append">
                                                                    <button type="submit"
                                                                        class="btn btn-warning btn-flat"
                                                                        style="border-radius: 1px;">
                                                                        <i class="fa fa-paper-plane"></i>
                                                                        {{ __('main.send') }}
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <!-- Image Previews -->
                                                            <div id="imagePreviewContainer"
                                                                class="mt-3 d-flex flex-wrap gap-2">
                                                                <!-- Image previews with remove buttons will be appended here -->
                                                            </div>
                                                        </form>
                                                    </div>


                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                </div>

                                <div class="mt-4 text-center">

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
        $(document).on('change', '.change-status', function() {
            let supportId = $(this).data('id');
            let status = $(this).val();

            $.ajax({
                url: '{{ route('admin.support.updateStatus') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: supportId,
                    status: status,
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message, 'success');
                        $('#status').removeClass(
                            'text-primary text-warning text-danger text-dark'
                        ); // Remove previous color classes
                        $('#status').addClass(getStatusClass(status));

                    } else {
                        toastr.error('Failed to update status.', 'Error');

                    }
                },
                error: function() {
                    toastr.error('An error occurred while updating the status.', 'Error');
                }
            });
        });

        // Function to get the class based on the status
        function getStatusClass(status) {
            switch (status) {
                case '0':
                    return 'text-primary';
                case '1':
                    return 'text-warning';
                case '2':
                    return 'text-danger';
                case '3':
                    return 'text-dark';
                default:
                    return '';
            }
        }
    </script>
    <input type="file" id="fileInput" multiple onchange="previewImages(event)">
    <div id="imagePreviewContainer"></div>

    <script>
        // Track selected files
        let selectedFiles = [];

        function previewImages(event) {
            const files = event.target.files;
            const previewContainer = document.getElementById('imagePreviewContainer');

            // Clear existing previews
            previewContainer.innerHTML = '';

            // Update selected files array
            selectedFiles = Array.from(files);

            if (files.length > 0) {
                Array.from(files).forEach((file, index) => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            // Create a wrapper div
                            const wrapper = document.createElement('div');
                            wrapper.classList.add('position-relative');
                            wrapper.style.display = 'inline-block';

                            // Create an image element
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.alt = "Image Preview";
                            img.classList.add('img-thumbnail');
                            img.style.maxWidth = '100px';
                            img.style.marginRight = '5px';

                            // Create a smaller round remove button
                            const removeBtn = document.createElement('button');
                            removeBtn.classList.add('btn', 'btn-light', 'btn-sm', 'position-absolute');
                            removeBtn.innerHTML = '&times;';
                            removeBtn.style.width = '20px';
                            removeBtn.style.height = '20px';
                            removeBtn.style.padding = '0';
                            removeBtn.style.borderRadius = '50%';
                            removeBtn.style.backgroundColor = 'white';
                            removeBtn.style.color = 'black';
                            removeBtn.style.fontSize = '14px';
                            removeBtn.style.lineHeight = '1';
                            removeBtn.style.top = '5px';
                            removeBtn.style.right = '5px';
                            removeBtn.style.boxShadow = '0 0 2px rgba(0,0,0,0.2)';

                            // Attach remove functionality
                            removeBtn.onclick = function() {
                                // Remove file from selectedFiles array
                                selectedFiles.splice(selectedFiles.indexOf(file), 1);

                                // Remove the preview wrapper from the DOM
                                wrapper.remove();

                                // Update the input value (clear input and reset files array)
                                const input = document.getElementById('fileInput');
                                input.files = createFileList(selectedFiles); // Update the input files list
                            };

                            // Append image and button to the wrapper
                            wrapper.appendChild(img);
                            wrapper.appendChild(removeBtn);

                            // Append wrapper to the container
                            previewContainer.appendChild(wrapper);
                        };

                        reader.readAsDataURL(file);
                    }
                });
            }
        }

        // Helper function to create a FileList from an array of files
        function createFileList(filesArray) {
            const dataTransfer = new DataTransfer();
            filesArray.forEach(file => dataTransfer.items.add(file));
            return dataTransfer.files;
        }
    </script>

    {{-- Scroll to bottom --}}
    <script>
        function scrollToBottom() {
            const messageContainer = document.querySelector('.direct-chat-messages');
            if (messageContainer) {
                messageContainer.scrollTop = messageContainer.scrollHeight;
            }
        }

        // Call this function after a new message is added (e.g., after form submission)
        scrollToBottom();
    </script>
@endpush
