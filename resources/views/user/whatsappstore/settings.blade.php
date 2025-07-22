@extends('user.layouts.app')

@section('title')
{{ $data['title'] ?? 'Digital Card Builder' }}
@endsection
@section('whatsappstore', 'active')

@php 
    $part = request('part');
@endphp

@section('wp_'.$part, 'active')


@push('style')
<style>
    .nav-link.disabled{
    color: #6c757d;
    cursor: default;
    pointer-events: none;
    }
    .nav-link i{margin-right: 5px;}
</style>
@endpush

@section('breadcrumb')
<li class="breadcrumb-item active">{{ __('main.settings') }}</li>
@endsection

@section('content')
<!-- ======================= Setting start  ============================ -->
<div class="content">
    <div class="container-fluid pt-3">
        <div class="row">
            <div class="col-lg-2 col-md-2 col-sm-3">
                @include('user.whatsappstore.sidebar')

            </div>
            <div class="col-lg-10 col-md-10 col-sm-9">                             
                <div class="card">                           
                    <div class="card-body">   

                        @if($part == 'Basic')
                        @include('user.whatsappstore.basic')
                        @elseif($part == 'Templates')
                        @include('user.whatsappstore.templates')
                        @elseif($part == 'Categories')
                        @include('user.whatsappstore.categories')
                        @elseif($part == 'Products')
                        @include('user.whatsappstore.products')
                        @elseif($part == 'Orders')
                        @include('user.whatsappstore.orders')
                        @elseif($part == 'Advance')
                        @include('user.whatsappstore.advance')
                        @elseif($part == 'Fonts')
                        @include('user.whatsappstore.fonts')
                        @elseif($part == 'SEO')
                        @include('user.whatsappstore.seo')
                        @endif

                    </div>
                </div>                   
            </div>
        </div>
    </div>
</div>
<!-- ======================= Setting end  ============================ -->
@endsection

@push('script')



@endpush
