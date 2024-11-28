@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Venmeo.de' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $seo->title ?? $og_title }}" />
    <meta property="og:description" content="{{ $seo->description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($seo->image ?? $og_image) }}" />
    <meta name="description" content="{{ $seo->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $seo->keywords ?? $meta_keywords }}">
@endsection

@push('style')

@endpush
@php
    $lang = checkFrontLanguageSession() ?? geDefaultLanguage()->iso_code;
@endphp
@section('content')

    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{ __('main.pricing') }}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

{{-- <div class="blog_section">
    <div class="container">
        <div class="py-5 text-center">
            <h1 class="fw-bold">{{ __('main.our_blog') }}</h1>
            <p class="fs-6">{{ __('main.read_the_Taponlink_blog_to_learn_more_about') }}</p>
            <div class="mt-4">
                <form action="#" method="post">
                    @csrf
                    <div class="row d-flex justify-content-center">
                        <div class="mb-3 mb-md-0 col-md-8 col-lg-4">
                            <input type="text" class="form-control custom-input" name="search"
                                placeholder="{{ __('What are you Looking for') }}" required>
                        </div>
                        <div class="col-md-2 col-lg-2">
                            <button class="btn btn-primary w-100" type="submit">{{ __('main.Submit') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> --}}

<div class="blog_section position-relative overflow-hidden pt-5 pb-5">
    @if (isset($catagories) && $catagories->count() > 0)
        <div class="category_filter d-block d-lg-none">
            <button type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas" type="button"
                aria-controls="filterOffcanvas">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-sliders-horizontal">
                    <line x1="21" x2="14" y1="4" y2="4" />
                    <line x1="10" x2="3" y1="4" y2="4" />
                    <line x1="21" x2="12" y1="12" y2="12" />
                    <line x1="8" x2="3" y1="12" y2="12" />
                    <line x1="21" x2="16" y1="20" y2="20" />
                    <line x1="12" x2="3" y1="20" y2="20" />
                    <line x1="14" x2="14" y1="2" y2="6" />
                    <line x1="8" x2="8" y1="10" y2="14" />
                    <line x1="16" x2="16" y1="18" y2="22" />
                </svg>
            </button>
        </div>
    @endif
    <div class="container pb-4">
        <div class="row gy-4">
            <div class="col-lg-9">
                <div class="single_blogs">
                    <div class="">
                        <div class="single_img mb-3">
                            <img src="{{ getBlogPhoto($blog->image) }}" style="max-height: 600px; object-fit: cover; width: 100%;" class="w-100 rounded" alt="">
                        </div>
                        <div class="post_info mb-4">
                            <div class="d-flex align-items-center">
                                <div class="date me-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-calendar-days">
                                        <path d="M8 2v4" />
                                        <path d="M16 2v4" />
                                        <rect width="18" height="18" x="3" y="4" rx="2" />
                                        <path d="M3 10h18" />
                                        <path d="M8 14h.01" />
                                        <path d="M12 14h.01" />
                                        <path d="M16 14h.01" />
                                        <path d="M8 18h.01" />
                                        <path d="M12 18h.01" />
                                        <path d="M16 18h.01" />
                                    </svg>
                                    <span>{{ date('F d, Y', strtotime($blog->created_at)) }}</span>
                                </div>
                                <div class="category">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-tag">
                                        <path
                                            d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z" />
                                        <circle cx="7.5" cy="7.5" r=".5" fill="currentColor" />
                                    </svg>
                                    @php
                                        $tags = json_decode($blog->tags, true);
                                    @endphp
                                    @if (!empty($tags) && is_array($tags))
                                        <span>
                                            {{ implode(', ', $tags) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="post_content mb-4">
                            <h2 class="fs-5">{{ $blog->title }}</h2>
                        </div>
                        <div class="post_desc">
                            <p>
                                {{ $blog->short_description }}
                            </p>
                            <p>
                                {!! $blog->description !!}
                            </p>
                            {{-- <p>
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Culpa ex numquam ut! Mollitia dicta ut rerum velit odit voluptas voluptate placeat dolore. Voluptatibus quidem repudiandae corporis asperiores possimus, quo suscipit iste harum, libero fugit earum quibusdam explicabo ab ipsum. Quibusdam dignissimos distinctio facilis dolore modi, quod id eaque omnis obcaecati dolor explicabo placeat. Distinctio maiores consequuntur quos dolorem optio corporis sint laboriosam ratione totam autem eos exercitationem non molestias cum officia reprehenderit, neque ullam quod fugit quam. Eos iusto repellat veritatis rem, odio accusamus neque distinctio error officia a laboriosam maiores provident delectus, expedita molestiae et magnam itaque doloribus cupiditate autem reprehenderit eligendi fugit pariatur voluptatibus! Nisi error consequatur ratione consectetur corrupti accusantium ullam, quod nostrum est tenetur aspernatur repellat dicta cumque perspiciatis et, id quia illum. Recusandae et fugiat qui consequatur, voluptatem quo incidunt at! Delectus corrupti eos fugiat optio quisquam in magnam velit! Esse quas id nisi ipsum perferendis consequatur quae eos, pariatur at temporibus voluptate officiis, illo est ipsam quo et sapiente hic eveniet dolores. Labore laudantium corrupti asperiores quae similique fuga! Tempore corporis sint ducimus cum labore explicabo doloribus illo, sapiente dicta nesciunt modi atque ea dolore voluptates iusto excepturi quasi voluptatibus necessitatibus ratione unde exercitationem ut! Iure ex maxime quos fugit quisquam, cupiditate ad voluptas sint consequatur officia animi eligendi dolores architecto exercitationem sed, numquam earum voluptatibus doloremque eaque neque harum dolor. Rem, quos minima temporibus voluptatibus deleniti tenetur excepturi corrupti quis, itaque quod non sint perferendis necessitatibus quidem inventore? Rerum nemo perspiciatis eligendi culpa eius odit, sunt quae explicabo esse nobis earum autem corporis rem iusto voluptatibus reprehenderit similique itaque deleniti suscipit eum! Eveniet impedit aspernatur nisi nulla unde reprehenderit ea voluptatum itaque ullam libero, distinctio sunt consectetur adipisci ipsam vel molestias cumque numquam veniam! A exercitationem est quos nam, consectetur facere nesciunt quam.
                            </p> --}}
                        </div>
                    </div>

                </div>
            </div>
            @if (isset($catagories) && $catagories->count() > 0)
                <div class="col-lg-3">
                    <div class="blog_sidebar">
                        <div class="offcanvas offcanvas-start" id="filterOffcanvas"
                            aria-labelledby="filterOffcanvasLabel" tabindex="-1">
                            <div class="d-block d-lg-none">
                                <div class="offcanvas-header bg-light bg-light-subtle">
                                    <div class="offcanvas-title fs-6" id="filterOffcanvasLabel">Blog Categories</div>
                                    <button class="btn-close border-0 bg-transparent" data-bs-dismiss="offcanvas"
                                        type="button" aria-label="Close"></button>
                                </div>
                            </div>
                            <div class="offcanvas-body p-2">
                                <div class="car">
                                    <div class="header d-none d-lg-block mb-3">
                                        <h4>Blog Categories</h4>
                                    </div>
                                    <div class="categorie_list">
                                        <ul>
                                            @foreach ($catagories as $item)
                                                <li>
                                                    <a href="{{ route('frontend.blogs', ['category' => $item->slug]) }}"
                                                        class="cat_name {{ request('category') === $item->slug ? 'active' : '' }}">
                                                        {{ $item->name }}
                                                        <span
                                                            class="cat_count float-end">{{ $item->posts_count }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('script')
@endpush
