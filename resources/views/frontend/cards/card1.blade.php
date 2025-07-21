@extends('user.card.preview.app')

@section('title')
    {{ $card->card_name ?? $card->meta_title }}
@endsection

@section('meta')
    <meta name="description" content="{{ $card->meta_description }}">
    <meta name="keywords" content="{{ $card->meta_keyword }}">
    <meta property="og:title" content="{{ $card->meta_title }}">
    <meta property="og:description" content="{{ $card->meta_description }}">

@endsection
@php

@endphp

@push('style')
  
@endpush
@section('content')
 <div>
    {{--  new image   --}}
    <img src="https://taponlink.com/assets/images/templates/make/vcard-01-CEO.png" />
 </div>
@endsection

@push('script')
    

@endpush
