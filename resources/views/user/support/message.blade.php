@extends('user.layouts.app')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection
@section('support', 'active')

@push('style')
    <style>
        .stretch-card>.card {
            width: 100%;
            min-width: 100%
        }

        /* body {
                                                    background-color: #f9f9fa
                                                } */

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
            /* border-radius: 3px; */
            -webkit-box-shadow: none;
            box-shadow: none;
            /* border: 1px solid transparent; */
        }

        .btn-box-tool {
            /* padding: 5px; */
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
            border-color: #eea236;
        }

        .custom-right {
            text-align: right;
        }

        .direct-chat-messages {
            scroll-behavior: smooth;
        }
    </style>
    <style>
        .support-ticket-details {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .ticket-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .ticket-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0 0 5px 0;
            color: #2c3e50;
        }

        .ticket-meta {
            display: flex;
            gap: 15px;
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        .ticket-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        /* .info-item {
            display: flex;
            flex-direction: column;
        } */

        .info-label {
            font-weight: 600;
            color: #7f8c8d;
            font-size: 0.85rem;
            margin-bottom: 3px;
        }

        .info-value {
            padding: 0px 10px;
            font-size: 1rem;
        }

        .status-badge,
        .priority-badge {
            display: inline-block;
            /* padding: 4px 10px; */
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        /* Status colors */
        .status-pending {
            /* background-color: #e3f2fd; */
            color: #1976d2;
        }

        .status-open {
            /* background-color: #fff8e1; */
            color: #ff8f00;
        }

        .status-rejected {
            /* background-color: #ffebee; */
            color: #c62828;
        }

        .status-closed {
            /* background-color: #e8eaf6; */
            color: #3949ab;
        }

        /* Priority colors */
        .priority-low {
            /* background-color: #e8f5e9; */
            color: #2e7d32;
        }

        .priority-medium {
            /* background-color: #fff3e0; */
            color: #ef6c00;
        }

        .priority-high {
            /* background-color: #ffebee; */
            color: #d32f2f;
        }
    </style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('main.Support') }}</li>
@endsection

@section('content')

    <div class="content">
        <div class="container pt-3">
            <div class="row">
                <div class="col-12">
                    <div class="pt-4">
                    </div>
                </div>
            </div>
            <div class="row pt-3 pb-5">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">{{ __('main.support_ticket') }} #{{ $support->ticket_number ?? null }}
                            </h4>
                        </div>
                        <div class="card-body">
                            {{-- <div class="container">

                                <p><b>{{__('main.date')}}:</b> <span>{{ date('M d, Y h:i A', strtotime($support->created_at)) }}</span>

                                <p><b>{{__('main.status')}}:</b>
                                    @if ($support->status == '0')
                                        <span class="text-primary">{{ __('main.pending') }}</span>
                                    @elseif ($support->status == '1')
                                        <span class="text-warning">{{ __('main.open') }}</span>
                                    @elseif ($support->status == '2')
                                        <span class="text-danger">{{ __('main.rejected') }}</span>
                                    @elseif ($support->status == '3')
                                        <span class="text-dark">{{ __('main.close') }}</span>
                                    @endif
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
                                <p><b>{{__('main.subject')}}:</b> {{ $support->subject ?? null }}</p>



                            </div> --}}
                            <div class="container support-ticket-details">
                                <div class="ticket-header mb-4">
                                    <h3 class="ticket-title">{{ $support->subject ?? __('main.no_subject') }}</h3>
                                    <div class="ticket-meta">
                                        <span
                                            class="ticket-date">{{ date('M d, Y h:i A', strtotime($support->created_at)) }}</span>
                                        {{-- <span class="ticket-id">#{{ $support->id ?? '' }}</span> --}}
                                    </div>
                                </div>

                                <div class="ticket-info-grid">
                                    <div class="info-item d-flex">
                                        <span class="info-label">{{ __('main.status') }}:</span>
                                        <span
                                            class="info-value status-badge 
                @if ($support->status == '0') status-pending
                @elseif ($support->status == '1') status-open
                @elseif ($support->status == '2') status-rejected
                @elseif ($support->status == '3') status-closed @endif">
                                            @if ($support->status == '0')
                                                {{ __('main.pending') }}
                                            @elseif ($support->status == '1')
                                                {{ __('main.open') }}
                                            @elseif ($support->status == '2')
                                                {{ __('main.rejected') }}
                                            @elseif ($support->status == '3')
                                                {{ __('main.close') }}
                                            @endif
                                        </span>
                                    </div>

                                    <div class="info-item d-flex">
                                        <span class="info-label">{{ __('main.priority') }}:</span>
                                        <span
                                            class="info-value priority-badge 
                @if ($support->priority == 'Low') priority-low
                @elseif ($support->priority == 'Medium') priority-medium
                @elseif ($support->priority == 'High') priority-high @endif">
                                            @if ($support->priority == 'Low')
                                                {{ __('main.low') }}
                                            @elseif ($support->priority == 'Medium')
                                                {{ __('main.medium') }}
                                            @elseif ($support->priority == 'High')
                                                {{ __('main.high') }}
                                            @endif
                                        </span>
                                    </div>

                                    <div class="info-item">
                                        <span class="info-label">{{ __('main.last_updated') }}:</span>
                                        <span class="info-value">{{ $support->updated_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="page-content page-container" id="page-content">
                                <div class="p-0 p-md-5">
                                    <div class="row container d-flex justify-content-center">
                                        <div class="card col-md-12">

                                            <div class="box box-warning direct-chat direct-chat-warning">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">{{ __('main.chat_messages') }}</h3>
                                                    {{-- <div class="box-tools pull-right">
                                                        <span data-toggle="tooltip" title="" class="badge bg-yellow"
                                                            data-original-title="3 New Messages">20</span>
                                                        <button type="button" class="btn btn-box-tool"
                                                            data-widget="collapse"><i class="fa fa-minus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-box-tool"
                                                            data-toggle="tooltip" title=""
                                                            data-widget="chat-pane-toggle" data-original-title="Contacts">
                                                            <i class="fa fa-comments"></i></button>
                                                        <button type="button" class="btn btn-box-tool"
                                                            data-widget="remove"><i class="fa fa-times"></i>
                                                        </button>
                                                    </div> --}}
                                                </div>

                                                <div class="box-body">

                                                    <div class="direct-chat-messages" style="height: 500px">

                                                        @foreach ($support->supportDetails as $item)
                                                            @if ($item->admin_id == null)
                                                                <div class="direct-chat-msg">
                                                                    <div class="direct-chat-info clearfix">
                                                                        <span
                                                                            class="direct-chat-name pull-left">{{ $support->user->name . ' ' . $support->user->last_name }}</span>
                                                                        <span class="direct-chat-timestamp mx-1 pull-right">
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
                                                                                        <img class="img" width="100%"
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

                                                                </div>
                                                            @endif
                                                        @endforeach



                                                    </div>

                                                </div>

                                                <div class="box-footer">
                                                    <form action="{{ route('user.support.messageStore') }}"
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
                                                                placeholder="Type Message ..." class="form-control"
                                                                style="border-left: 1px solid #ccc; border-right: 1px solid #ccc;">

                                                            <input type="hidden" name="ticket_id"
                                                                value="{{ $support->id }}">

                                                            <!-- Send Button -->
                                                            <div class="input-group-append"
                                                                style="border-left: 1px solid #8a2be2;">
                                                                <button type="submit" class=""
                                                                    style="border-top-left-radius: 0; border-bottom-left-radius: 0; border: 1px solid #8a2be2; background-color: #8a2be2; color: white; padding: 10px 20px;">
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
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


@endsection
@push('script')
    <script>
        function previewImages(event) {
            const files = event.target.files;
            const previewContainer = document.getElementById('imagePreviewContainer');

            // Clear existing previews
            previewContainer.innerHTML = '';

            if (files.length > 0) {
                Array.from(files).forEach((file) => {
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
                                wrapper.remove();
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
