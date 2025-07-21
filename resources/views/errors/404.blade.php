@extends('frontend.layouts2.master')
@section('content')
    <div class="not_found pt-5 pb-5">
        <div class="container">
            <div class="error_page text-center">
                <div class="mb-2">
                    <img src="{{ asset('assets/404.png') }}" class="img-fluid" alt="">
                </div>
                <h2 class="fw-bold fs-2 text-dark">Opps! Page Not Found!</h2>
                <p class="text-muted fs-6 mb-4">We didn't find the page for you. Please go back to home page.</p>
                <a href="{{ route('home') }}" class="btn btn-primary px-3">
                    <svg class="me-1" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left"><path d="m15 18-6-6 6-6"/></svg>
                    Back to Home
                </a>
            </div>
        </div>
    </div>
@endsection

@push('script')
@endpush
