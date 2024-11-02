@extends('frontend.layouts2.master')

@section('title')
    {{ $title ?? 'Taponlink' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{ $row->meta_title ?? $og_title }}" />
    <meta property="og:description" content="{{ $row->meta_description ?? $og_description }}" />
    <meta property="og:image" content="{{ asset($og_image) }}" />
    <meta name="description" content="{{ $row->meta_description ?? $og_description }}">
    <meta name="keywords" content="{{ $row->meta_keywords ?? $meta_keywords }}">
@endsection

@push('style')
    <style>

    </style>
@endpush

@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
@section('breadcrumb')
    <li class="breadcrumb-item">{{__('main.aboutus')}}</li>
@endsection
<!-- ======================= breadcrumb end  ============================ -->

<!-- ======================= about start  ============================ -->

<div class="about-section position-relative">
    <div>
        <img src="{{ asset('assets/front/images/about-banner.jpg') }}" alt="About Banner"
            class="about-banner-image img-fluid w-100">
        <!-- Mission Text -->
        <div class="mission-text position-absolute">
            <h2 class="text-white text-center">{{__('main.our_mission')}}</h2>
            <p class="text-white text-center">{{__('main.we_aim_to_help_people_strengthen_relationships_and_amplify_the_power_of_their_network')}}</p>
        </div>
    </div>
</div>
<div class="pt-3 pb-3">
    <div class="container">
        {!! $row->body !!}
        {{-- <div class="heading text-center">
            <h3 class="fw-bold">The Story Behind Taponlink</h3>
        </div>
        <div class="row d-flex justify-content-center mt-3">
            <div class="col-xl-8 about-content">
                <p>Our Co-founder and CEO, Manu Kumar, has never been a fan of paper business cards. In 2009 Manu
                    co-founded
                    CardMunch, a service that converted paper business cards into digital contacts. After getting
                    acquired
                    by LinkedIn in 2011, CardMunch was quietly shut down.
                </p>
                <p>
                    Manu was still determined to create a product that solved the problem of contact exchange and
                    management; he just needed someone to build it. In 2017 Manu was introduced to Hari Ravi—a recent
                    graduate from Caltech’s Computer Science program—who wanted to start a company, but didn’t know
                    where to
                    begin. Manu and Hari teamed up, and officially launched HiHello in early 2018.
                </p>
                <p>
                    Today, HiHello helps people around the world connect and share information. HiHello gives people a
                    platform where they can create and share their own digital business cards, scan paper cards (much
                    like
                    its predecessor, CardMunch), and manage their contacts.
                </p>
                <p>
                    While HiHello is headquartered in Palo Alto, California, most of the team works remotely. Our team
                    is
                    passionate about the impact we’re making in the networking space, and we’re hiring! Visit our
                    careers
                    page if you’d like to be part of our journey.
                </p>
            </div>
        </div> --}}
    </div>
</div>


    {{-- <div class="pt-5 pb-8 mt-3">
        <div class="container">
            <div class="heading text-center">
                <h3 class="fw-bold">Taponlink Co-founders</h3>
            </div>
            <div class="row d-flex justify-content-center mt-3">
                <div class="col-xl-8 about-content">
                    <p>
                        Dr. Manu Kumar is an entrepreneur with a proven track record for starting and building
                        successful companies.
                    </p>
                    <p>
                        His passion for coding began at age 13, when he attended a summer camp. Four years later Manu
                        moved from India to Pittsburgh, PA to attend Carnegie Mellon University, where he received his
                        B.S. in Electrical and Computer Engineering and a M.S. in Software Engineering. While he was a
                        student there he started his first company, SneakerLabs, Inc., which was acquired in a deal
                        valued at over $100M in early 2000.
                    </p>
                    <p>
                        Later that year he became the CEO of iMeet, Inc., which later merged with Netspoke in 2002. Manu
                        stayed on the Board of Directors, but decided to move to Palo Alto, California to pursue a M.S.
                        and a PhD in Computer Science at Stanford University.
                    </p>
                    <p>
                        In 2005 Netspoke was sold to Premiere Conferencing. Shortly after Manu began helping the founder
                        of Lytro (formerly known as Refocus Imaging) and became an accidental investor after writing his
                        first check to encourage the founder to get the company going.
                    </p>
                    <p>
                        In 2005 Netspoke was sold to Premiere Conferencing. Shortly after Manu began helping the founder
                        of Lytro (formerly known as Refocus Imaging) and became an accidental investor after writing his
                        first check to encourage the founder to get the company going.
                    </p>
                </div>
            </div>
        </div>
    </div> --}}
    {{-- <div class="about-section pt-5 pb-5">
            <div class="container">
                <div class="row gy-4 gy-lg-0 d-flex align-items-center">
                    <div class="col-lg-5 order-lg-2">
                        <div class="about-img">
                            @if (!empty($row->image_1))
                                <img src="{{asset($row->image_1)}}" class="img-fluid rounded" alt="Image">
                            @else
                                <img src="assets/images/about.jpg" class="img-fluid rounded" alt="Image">
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-7 order-lg-1">
                        <div class="about_content">
                            @if (!empty($row->content_1))
                                {!! $row->content_1 !!}
                            @else
                            <h1 class="mb-4">Who Are We?</h1>
                            <div class="desc">
                                <p>
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ex architecto aut eligendi fuga perferendis porro voluptatem vero placeat dolores. Nobis?
                                </p>
                                <p>
                                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Suscipit architecto voluptates sequi porro magnam aliquid modi, cum dignissimos quidem dolore culpa asperiores! Aut distinctio dolor ea quas laborum quis, praesentium veritatis saepe ullam iusto, ipsam nemo quae? Ea totam est voluptate amet dicta beatae consequuntur, quae unde tempora non rem quia deleniti natus inventore laborum fuga minus ducimus commodi nobis fugit. Iure magnam accusamus similique inventore quae quisquam nesciunt saepe, expedita dignissimos. Quo mollitia exercitationem ratione perferendis dolorem magnam provident, maxime, accusamus fuga deserunt ad quas nam beatae. Officia enim incidunt voluptas magni itaque magnam odio placeat hic nostrum maiores?
                                </p>
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Cupiditate illum blanditiis ipsa possimus perferendis molestiae consectetur aliquam laudantium deserunt ipsam id, minus sit repellendus dolorum officia nostrum illo eligendi iste?
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
    <!-- ======================= about end  ============================ -->
@endsection

@push('script')
@endpush
