@extends('frontend.layouts2.master')

@section('title')
{{ $title ?? 'Taponlink' }}
@endsection

@section('meta')
    <meta property="og:title" content="{{$row->meta_title ?? $og_title}}" />
    <meta property="og:description" content="{{$row->meta_description ?? $og_description}}" />
    <meta property="og:image" content="{{asset($og_image)}}" />
    <meta name="description" content="{{$row->meta_description ?? $og_description}}">
    <meta name="keywords" content="{{$row->meta_keywords ?? $meta_keywords}}">
@endsection

@push('style')
<style>
    .section-custom{
        min-height: 400px;
    }
</style>
@endpush

@section('content')
    <!-- ======================= breadcrumb start  ============================ -->
    @section('breadcrumb')
        <li class="breadcrumb-item">{{$row->title}}</li>
    @endsection
    <!-- ======================= breadcrumb end  ============================ -->

    <!-- ======================= content start  ============================ -->
<div class="section-custom">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 section_heading text-center">
                <h2 class="display-4 title font-weight-bold">{{$row->title}}</h2>
                <p class="lead subtitle">Your trust is our priority. We strive to provide the highest standards of security and transparency for all our users.</p>
            </div>
        </div>
        <div class="row justify-content-center mt-5">
            <div class="col-lg-10">
                <div class="card border-0 p-4 mb-3 rounded">
                    {!! $row->body !!}
                    {{-- <h4 class="font-weight-bold mb-3">Our Commitment to Security</h4>
                    <p class="text-muted fs-6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolore quae ea error deserunt officia officiis nulla alias neque, consequuntur vero ratione magnam provident repudiandae laboriosam maiores recusandae? Recusandae, ut incidunt. Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam, et nihil ullam fugit rem facere! Eaque nesciunt, suscipit asperiores a optio aut nulla! Blanditiis quod, eos possimus cum temporibus voluptas.</p>

                    <h4 class="font-weight-bold mt-4 mb-3">Data Protection</h4>
                    <p class="text-muted fs-6">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ipsum dignissimos fugiat sequi quidem rerum non quasi eos cupiditate, in incidunt, modi mollitia consequuntur doloremque expedita voluptatum odit laudantium earum reprehenderit! Lorem ipsum dolor sit amet consectetur adipisicing elit. Aut pariatur explicabo labore corrupti excepturi quis similique ratione quibusdam, vitae dignissimos quo eveniet, sint optio soluta nostrum cupiditate, vel quisquam rerum.</p>

                    <h4 class="font-weight-bold mt-4 mb-3">Transparency in Operations</h4>
                    <p class="text-muted fs-6">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Adipisci obcaecati ipsum recusandae fugit? Quia quae sequi architecto excepturi molestias doloremque similique quos accusantium quis a! Animi qui nesciunt corporis obcaecati. Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi voluptate error repellat architecto facere eligendi modi quam, repellendus voluptatum. Nulla obcaecati consequuntur asperiores quis, dignissimos quas recusandae culpa delectus. Culpa.</p>

                    <h4 class="font-weight-bold mt-4 mb-3">Continuous Monitoring</h4>
                    <p class="text-muted fs-6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Asperiores ut voluptas ab eaque est accusantium amet voluptatum in harum temporibus tempora assumenda inventore minima adipisci molestiae laborum numquam, odio hic. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Odio excepturi eius nisi incidunt atque aperiam pariatur consectetur voluptas veniam maxime asperiores nemo, velit quod optio porro itaque suscipit saepe officia?</p> --}}
                </div>
            </div>
        </div>
    </div>
</div>







    {{-- <div class="custom-section pt-5 pb-5">
        <div class="container">
            <div class="custom-page">
                {!! $row->body !!}
            </div>
        </div>
    </div> --}}
    <!-- ======================= content end  ============================ -->
@endsection

@push('script')
@endpush
