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

@push('style')
 <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<style>
    .profile-card {
        max-width: 550px;
        margin: auto;
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        font-family: 'Segoe UI', sans-serif;
    }

    .profile-header {
        background: url('https://images.unsplash.com/photo-1573497491208-6b1acb260507') center/cover no-repeat;
        height: 200px;
        position: relative;
    }

    .profile-header::after {
        content: '';
        position: absolute;
        bottom: -40px;
        left: 0;
        width: 100%;
        height: 80px;
        background: #e63946;
        transform: skewY(-8deg);
        z-index: 1;
    }

    .profile-picture {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 5px solid #fff;
        object-fit: cover;
        position: absolute;
        top: 244px;
        left: 43%;
        transform: translateX(-50%);
        z-index: 2;
        background: #fff;
    }

    .profile-body {
        padding-top: 80px;
        text-align: center;
        padding-bottom: 20px;
    }

    .profile-name {
        font-weight: 700;
        color: #e63946;
        font-size: 1.4rem;
    }

    .profile-role {
        color: #555;
        font-size: 0.95rem;
        margin-bottom: 20px;
    }

    .social-icons {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 26px;
        margin-bottom: 20px;
    }

    .social-icons a {
        background: #f3f3f3;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #000;
        font-size: 16px;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-icons a.active,
    .social-icons a:hover {
        background: #e63946;
        color: #fff;
    }

    .about-section {
        padding: 0 20px 30px;
        text-align: left;
    }

    .about-section h5 {
        font-weight: 700;
        margin-bottom: 10px;
        border-bottom: 2px solid #000;
        display: inline-block;
        padding-bottom: 5px;
    }

    .about-section p {
        margin-top: 13px;
        font-size: 17px;
        line-height: 1.6;
        color: #555;
    }

    @media (max-width: 576px) {
        .profile-card {
            margin: 1rem;
        }
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        /* spacing between text and line */
    }

    .section-title h3 {
        font-weight: bold;
        white-space: nowrap;
        margin: 0;
        text-transform: uppercase;
    }

    .section-title::after {
        content: '';
        flex: 1;
        height: 2px;
        background-color: #000;
    }

    .details {
        font-size: 17px;

    }

        {
            {
            -- Service section --
        }
    }

    .section {
        padding: 0 20px 30px;
        text-align: left;
    }

    .section h5 {
        font-weight: 700;
        margin-bottom: 10px;
        display: inline-block;
        padding-bottom: 5px;
    }

    .section p {
        font-size: 17px;
        line-height: 1.6;
        color: #555;
    }

    .section img {
        height: 200px;
        width: 100%;
        object-fit: cover;
    }

    .image-card {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
    }

    .image-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .image-card:hover .overlay {
        opacity: 1;
    }

    .card-wrapper {
        max-width: 900px;
        margin: auto;
        padding: 15px 0;
    }

    {{--  our product   --}}

    .cardProductImg img{
        border-radius: 15px; 
    }

    

    

</style>


@endpush

@section('content')
<div class="profile-card mb-5">
    <div class="profile-section">
        <div class="profile-header"></div>
        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Profile" class="profile-picture">
        <div class="profile-body">
            <div class="profile-name">Jordan Smith</div>
            <div class="profile-role">CEO</div>
            <div class="social-icons">
                <a href="#"><i class="fas fa-globe"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-dribbble"></i></a>
            </div>
            <div class="about-section pb-0">
                <div class="section-title">
                    <h3>About me</h3>
                </div>
                <p>
                    Ridiculus morbi id sed sed nunc enim nisi. Vel blandit lacus risus fringilla laoreet. At rhoncus cum netus feugiat. Ut sit mi varius enim. Elit auctor consequat pellentesque urna tortor quis mi. Tempus lectus non elementum lectus nec. Varius senectus in facilisi molestie lobortis purus purus sagittis dolor. Ornare ut malesuada augue leo in condimentum auctor.
                </p>
            </div>
        </div>

        <div class="section">
            <div class="section-title">
                <h3>Our services</h3>
            </div>
            <div class="card border-1 shadow-sm rounded-4 overflow-hidden  mt-3">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQdCXq6Zj76qZOMfMYM7lQvjyUojnEA6Iaomg&s" class="card-img-top" alt="Web Design & Development">
                <div class="card-body">
                    <h5 class=" fw-bold">Web Design & Development</h5>
                    <p class="card-text text-muted">
                        Laoreet sit leo vitae eget convallis. Sodales id in sit maecenas vitae congue semper ullamcorper.
                        Mi sollicitudin sed hac vulputate feugiat viverra sed sagittis in adipiscing tincidunt elementum.
                    </p>
                </div>
            </div>
            <div class="card border-1 shadow-sm rounded-4 overflow-hidden  mt-3">
                <img src="https://st2.depositphotos.com/1594308/8889/i/950/depositphotos_88892990-stock-photo-office-worker-using-computer.jpg" class="card-img-top" alt="Web Design & Development">
                <div class="card-body">
                    <h5 class=" fw-bold">Web Design & Development</h5>
                    <p class="card-text text-muted">
                        Laoreet sit leo vitae eget convallis. Sodales id in sit maecenas vitae congue semper ullamcorper.
                        Mi sollicitudin sed hac vulputate feugiat viverra sed sagittis in adipiscing tincidunt elementum.
                    </p>
                </div>
            </div>
            <div class="card border-1 shadow-sm rounded-4 overflow-hidden  mt-3">
                <img src="https://i.insider.com/65d839bc90413ab8e1d647f5?width=700" class="card-img-top" alt="Web Design & Development">
                <div class="card-body">
                    <h5 class=" fw-bold">Web Design & Development</h5>
                    <p class="card-text text-muted">
                        Laoreet sit leo vitae eget convallis. Sodales id in sit maecenas vitae congue semper ullamcorper.
                        Mi sollicitudin sed hac vulputate feugiat viverra sed sagittis in adipiscing tincidunt elementum.
                    </p>
                </div>
            </div>
            <div class="card border-1 shadow-sm rounded-4 overflow-hidden  mt-3">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjK0EpBgfpOHKn9VDX2TxVGnmsLo5dHUL3aj7wLUizGqelQoe4wQ2wJH5woTZCePE2lNw&usqp=CAU" class="card-img-top" alt="Web Design & Development">
                <div class="card-body">
                    <h5 class=" fw-bold">Web Design & Development</h5>
                    <p class="card-text text-muted">
                        Laoreet sit leo vitae eget convallis. Sodales id in sit maecenas vitae congue semper ullamcorper.
                        Mi sollicitudin sed hac vulputate feugiat viverra sed sagittis in adipiscing tincidunt elementum.
                    </p>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">
                <h3>Make and Appoinment</h3>
            </div>
            <div class="row g-3 mt-2">
                <!-- Date Input -->
                <div class="col-md-6">
                    <label class="form-label text-muted">Date</label>
                    <div class="input-group shadow-sm rounded border p-2">
                        <span class="input-group-text bg-white border-0 text-danger">
                            <i class="fas fa-calendar-alt"></i>
                        </span>
                        <input type="date" class="form-control border-0 text-muted" placeholder="Pick A Date" id="datePicker">
                    </div>
                </div>

                <!-- Time Input -->
                <div class="col-md-6">
                    <label class="form-label text-muted">Time</label>
                    <div class="input-group shadow-sm rounded border p-2">
                        <span class="input-group-text bg-white border-0 text-danger">
                            <i class="fa-regular fa-clock"></i>
                        </span>
                        <input type="time" class="form-control border-0 text-muted" placeholder="09:00 am" id="timePicker">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="col-12">
                    <button class="btn btn-danger w-100 rounded py-3 fw-semibold" style="font-family: 'Segoe UI', sans-serif;">
                        Make an Appointment
                    </button>
                </div>

            </div>
        </div>

        <div class="section">
            <div class="section-title">
                <h3>Our Gallery</h3>
            </div>
            <div class=" card-wrapper">
                <div class="row  justify-content-center">
                    <div class="col-6">
                        <div class="image-card">
                            <img src="https://images.pexels.com/photos/3184339/pexels-photo-3184339.jpeg" alt="Team" class="img-fluid">
                            <div class="overlay">+</div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="image-card">
                            <img src="https://www.openaccessgovernment.org/wp-content/uploads/2019/08/dreamstime_s_139611634.jpg" alt="Team" class="img-fluid">
                            <div class="overlay">+</div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <div class="section">
            <div class="section-title">
                <h3>Our Products</h3>
            </div>
             {{--  <div class="owl-carousel owl-theme mt-3">
                <!-- Slide 1 -->
                <div class="item">
                    <div class="card shadow-sm h-100 mx-2" style="max-width: 350px; border-radius:15px;">
                        <div class="cardProductImg bg-light d-flex align-items-center justify-content-center position-relative" style="height: 200px;">
                            <img src="https://img.freepik.com/free-photo/side-view-cropped-unrecognizable-business-people-working-common-desk_1098-20474.jpg" alt="Logo Design"
                             class="img-fluid p-2">
                            <div class="position-absolute top-0 end-0 bg-danger rounded text-white shadow-sm m-2 px-3 py-1">$30</div>
                        </div>
                        <div class="card-body d-flex flex-column">
                             <h5 class="fw-bold">Web Design </h5>
                            <p class="card-text text-muted">Id aliquam turpis donec vulputate etiam. Justo tortor fauci
                                bus encean habitant. Aliquet dui nibh varius velit tincidunt faucibus sem.
                            </p>
                            
                           
                            
                           
                        </div>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="item">
                    <div class="card shadow-sm h-100 mx-2" style="max-width: 350px; border-radius:15px;">
                        <div class="cardProductImg bg-light d-flex align-items-center justify-content-center position-relative" style="height: 200px;">
                            <img src="https://img.freepik.com/free-photo/side-view-cropped-unrecognizable-business-people-working-common-desk_1098-20474.jpg" alt="Logo Design"
                             class="img-fluid p-2">
                            <div class="position-absolute top-0 end-0 bg-danger rounded text-white shadow-sm m-2 px-3 py-1">$30</div>
                        </div>
                        <div class="card-body d-flex flex-column">
                             <h5 class="fw-bold">Web Design </h5>
                            <p class="card-text text-muted">Id aliquam turpis donec vulputate etiam. Justo tortor fauci
                                bus encean habitant. Aliquet dui nibh varius velit tincidunt faucibus sem.
                            </p>
                            
                           
                            
                           
                        </div>
                    </div>
                </div>
            </div>  --}}

            <div class="owl-carousel owl-theme mt-3">
            <!-- Slide 1 -->
            <div class="item">
                <div class="card shadow-sm h-100 mx-2" style="max-width: 350px; border-radius:15px;">
                    <div class="cardProductImg bg-light d-flex align-items-center justify-content-center position-relative" style="height: 200px;">
                        <img src="https://img.freepik.com/free-photo/side-view-cropped-unrecognizable-business-people-working-common-desk_1098-20474.jpg" alt="Web Design" class="img-fluid p-2">
                        <div class="position-absolute top-0 end-0 bg-danger rounded text-white shadow-sm m-2 px-3 py-1">$30</div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold">Web Design</h5>
                        <p class="card-text text-muted">Another example card to demonstrate the carousel functionality with different content</p>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2 -->
            <div class="item">
                <div class="card shadow-sm h-100 mx-2" style="max-width: 350px; border-radius:15px;">
                    <div class="cardProductImg bg-light d-flex align-items-center justify-content-center position-relative" style="height: 200px;">
                        <img src="https://img.freepik.com/free-photo/side-view-cropped-unrecognizable-business-people-working-common-desk_1098-20474.jpg" alt="Web Design" class="img-fluid p-2">
                        <div class="position-absolute top-0 end-0 bg-danger rounded text-white shadow-sm m-2 px-3 py-1">$30</div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold">Facebook</h5>
                        <p class="card-text text-muted">Another example card to demonstrate the carousel functionality with different content</p>
                    </div>
                </div>
            </div>
            
            <div class="item">
                <div class="card shadow-sm h-100 mx-2" style="max-width: 350px; border-radius:15px;">
                    <div class="cardProductImg bg-light d-flex align-items-center justify-content-center position-relative" style="height: 200px;">
                        <img src="https://img.freepik.com/free-photo/side-view-cropped-unrecognizable-business-people-working-common-desk_1098-20474.jpg" alt="Web Design" class="img-fluid p-2">
                        <div class="position-absolute top-0 end-0 bg-danger rounded text-white shadow-sm m-2 px-3 py-1">$35</div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold">Instragram</h5>
                        <p class="card-text text-muted">Another example card to demonstrate the carousel functionality with different content.</p>
                    </div>
                </div>
            </div>
           
        </div>
        </div>
   

        

        </div>
        @endsection

        @push('script')
           <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
        $(document).ready(function(){
            $('.owl-carousel').owlCarousel({
                margin: 20,
                dots: false,
                responsive: {
                    0: {
                        items: 1
                    },
                    768: {
                        items: 2
                    }
                }
            });
        });
    </script>
            
        @endpush
