@extends('layouts.app')

@section('content')

    <!-- Video Modal Start -->
    <div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <!-- 16:9 aspect ratio -->
                    <div class="embed-responsive embed-responsive-16by9">
                        <iframe class="embed-responsive-item" src="" id="video" allowscriptaccess="always"
                            allow="autoplay"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Video Modal End -->

    <!-- Navbar Start -->
    <nav dir="rtl" class="navbar  shadow-sm navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-lg-5">
        <a href="/" class="navbar-brand ml-lg-3">
            <img src="/import/assets/logo.svg" alt="" width="200">
        </a>
        <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse px-lg-3" id="navbarCollapse">
            <div class="navbar-nav m-auto py-0">
                <a href="#home" class="nav-item nav-link active">الرئيسية</a>
                <a href="#about" class="nav-item nav-link">من نحن</a>
                <a href="#qualification" class="nav-item nav-link">الجودة</a>
                <a href="#skill" class="nav-item nav-link">المهارات</a>
                <a href="#service" class="nav-item nav-link">خدماتنا</a>
                <a href="#portfolio" class="nav-item nav-link">معرض الأعمال</a>
                <a href="#testimonial" class="nav-item nav-link">آراء العملاء</a>
                <a href="#contact" class="nav-item nav-link">تواصل معنا</a>
            </div>
            <a href="#contact" class="btn btn-outline-primary d-none d-lg-block">تواصل معنا Us</a>
        </div>
    </nav>
    <!-- Navbar End -->
    <div class="container" dir="rtl"-fluid d-flex align-items-center mb-5 py-5" id="home"
        style="min-height: 100vh;
            background: url('{{ asset('/import/assets/header.jpg') }}') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;">
        <div class="container" dir="rtl"">
            <div class="row align-items-center">
                <div class="col-lg-5 px-5 pl-lg-0 pb-5 pb-lg-0">
                    <img class="img-fluid w-100 rounded-circle shadow-sm" src="{{ asset("storage/{$user?->profile_pic}") }}"
                        alt="">
                </div>
                <div class="col-lg-7 text-center text-lg-left">
                    <h1 class="display-3 text-uppercase text-primary mb-2" style="-webkit-text-stroke: 2px #ffffff;">
                        {{ $user?->name }}
                    </h1>
                    <h1 class="typed-text-output d-inline font-weight-lighter text-white"></h1>
                    <div class="typed-text d-none">{{ $user?->job }}</div>
                    <div class="d-flex align-items-center justify-content-center justify-content-lg-start pt-5">
                        <a href="{{ $setting->cv_url }}" class="btn btn-outline-light mr-5" target="_blank">Our معرض
                            الأعمال</a>
                        <button type="button" class="btn-play" data-toggle="modal" data-src="{{ $setting->video_url }}"
                            data-target="#videoModal">
                            <span></span>
                        </button>
                        <h5 class="font-weight-normal text-white m-0 ml-4 d-none d-sm-block">تشغيل الفيديو</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- من نحن Start -->
    <div class="container" dir="rtl"-fluid py-5" id="about">
        <div class="container" dir="rtl"">
            <div class="position-relative d-flex align-items-center justify-content-center">
                <h1 class="display-1 text-uppercase text-white" style="-webkit-text-stroke: 1px #dee2e6;">من نحن</h1>
                <h1 class="position-absolute text-uppercase text-primary">من نحن Company</h1>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-5 pb-4 pb-lg-0">
                    <img class="img-fluid rounded w-100" src="{{ $setting->about_photo }}" alt="">
                </div>
                <div class="col-lg-7">
                    <h3 class="mb-4">{{ $setting->about_title }}</h3>
                    <p>{!! $setting->about_description !!}</p>

                </div>
            </div>
        </div>
    </div>
    <!-- من نحن End -->


    <!-- Qualification Start -->
    <div class="container" dir="rtl"-fluid py-5" id="qualification">
        <div class="container" dir="rtl"">
            <div class="position-relative d-flex align-items-center justify-content-center">
                <h1 class="display-1 text-uppercase text-white" style="-webkit-text-stroke: 1px #dee2e6;">الجودة</h1>
                <h1 class="position-absolute text-uppercase text-primary">المؤهلات والخبرة</h1>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="border-left border-primary pt-2 pl-4 ml-2">
                        @foreach ($educations as $education)
                            <div class="position-relative mb-4">
                                <i class="far fa-dot-circle text-primary position-absolute"
                                    style="top: 2px; left: -32px;"></i>
                                <h5 class="font-weight-bold mb-1">{{ $education->title }}</h5>
                                <p class="mb-2"><strong>{{ $education->association }}</strong> |
                                    <small>{{ $education->from }} - {{ $education->to }}</small>
                                </p>
                                <p>{{ $education->description }} </p>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="border-left border-primary pt-2 pl-4 ml-2">
                        @foreach ($experiences as $experience)
                            <div class="position-relative mb-4">
                                <i class="far fa-dot-circle text-primary position-absolute"
                                    style="top: 2px; left: -32px;"></i>
                                <h5 class="font-weight-bold mb-1">{{ $experience->title }}</h5>
                                <p class="mb-2"><strong>{{ $experience->association }}</strong> |
                                    <small>{{ $experience->from }} - {{ $experience->to }}</small>
                                </p>
                                <p>{{ $experience->description }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Qualification End -->


    <!-- المهارات Start -->
    <div class="container" dir="rtl"-fluid py-5" id="skill">
        <div class="container" dir="rtl"">
            <div class="position-relative d-flex align-items-center justify-content-center">
                <h1 class="display-1 text-uppercase text-white" style="-webkit-text-stroke: 1px #dee2e6;">المهاراتs</h1>
                <h1 class="position-absolute text-uppercase text-primary">Company المهاراتs</h1>
            </div>
            <div class="row align-items-center">
                @foreach ($skills->split($skills->count() / 1) as $row)
                    <div class="col-md-6">
                        @foreach ($row as $skill)
                            <div class="skill mb-4">
                                <div class="d-flex justify-content-between">
                                    <h6 class="font-weight-bold">{{ $skill->name }}</h6>
                                    <h6 class="font-weight-bold">{{ $skill->percent }}%</h6>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" aria-valuenow="{{ $skill->percent }}"
                                        aria-valuemin="0" aria-valuemax="100"
                                        style="background-color: {{ $skill->color }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- المهارات End -->


    <!-- خدماتناs Start -->
    <div class="container" dir="rtl"-fluid py-5" id="service">
        <div class="container" dir="rtl"">
            <!-- Section Heading -->
            <div class="text-center mb-5">
                <h1 class="display-1 text-uppercase text-white position-relative"
                    style="-webkit-text-stroke: 1px #dee2e6;">
                    خدماتناs
                </h1>

            </div>

            <!-- خدماتناs Grid -->
            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-lg border-0 text-center service-card p-4 transition-all"
                            style="transition: 0.3s;">
                            <div class="mb-4">
                                <i class="{{ $service->icon }} fa-3x text-primary mb-3"></i>
                                <h5 class="fw-bold">{{ $service->name }}</h5>
                            </div>
                            <p class="text-muted">{{ $service->description }}</p>
                            <div class="mt-auto">
                                <a href="#contact" class="btn btn-outline-primary btn-sm rounded-pill mt-3 px-4">اعرف
                                    المزيد</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- خدماتناs End -->

    <!-- معرض الأعمال Start -->
    <div class="container" dir="rtl"-fluid pt-5 pb-3" id="portfolio">
        <div class="container" dir="rtl"">
            <div class="position-relative d-flex align-items-center justify-content-center mb-5">
                <h1 class="display-1 text-uppercase text-white" style="-webkit-text-stroke: 1px #dee2e6;">معرض الصور</h1>
                <h1 class="position-absolute text-uppercase text-primary">My معرض الأعمال</h1>
            </div>
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <ul class="list-inline" id="portfolio-flters">
                        <li class="btn btn-sm btn-outline-primary m-1 active" data-filter="*">All</li>
                        @foreach ($categories as $category)
                            <li class="btn btn-sm btn-outline-primary m-1" data-filter=".{{ $category->name }}">
                                {{ $category->name }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="row portfolio-container">
                @foreach ($portfolios as $portfolio)
                    <div class="col-lg-4 col-md-6 mb-4 portfolio-item {{ $portfolio->category->name }}">
                        <div class="portfolio-card position-relative overflow-hidden rounded shadow">
                            <img class="img-fluid w-100 rounded" src="{{ asset('storage/' . $portfolio->image) }}"
                                alt="">
                            <div
                                class="portfolio-overlay d-flex flex-column justify-content-center align-items-center text-center">
                                <a href="{{ asset('storage/' . $portfolio->image) }}" data-lightbox="portfolio"
                                    class="btn btn-outline-light btn-lg mb-2">
                                    <i class="fa fa-search-plus"></i>
                                </a>
                                <a href="{{ $portfolio->project_url }}" target="_blank"
                                    class="btn btn-outline-light btn-lg">
                                    <i class="fa fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- معرض الأعمال End -->


    <!-- Testimonial Start -->
    <div class="container" dir="rtl"-fluid py-5" id="testimonial">
        <div class="container" dir="rtl"">
            <div class="position-relative d-flex align-items-center justify-content-center">
                <h1 class="display-1 text-uppercase text-white" style="-webkit-text-stroke: 1px #dee2e6;">آراء العملاء
                </h1>
                <h1 class="position-absolute text-uppercase text-primary">آراء العملاء</h1>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="owl-carousel testimonial-carousel">
                        @foreach ($reviewers as $review)
                            <div class="text-center">
                                <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                                <h4 class="font-weight-light mb-4">{{ $review->description }}</h4>
                                <img class="img-fluid rounded-circle mx-auto mb-3"
                                    src="{{ asset("storage/$review->image") }}" style="width: 80px; height: 80px;">
                                <h5 class="font-weight-bold m-0">{{ $review->name }} </h5>
                                <span>{{ $review->job }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->

    <!-- تواصل معنا Start -->
    <div class="container" dir="rtl"-fluid py-5" id="contact">
        <div class="container" dir="rtl"">
            <div class="position-relative d-flex align-items-center justify-content-center">
                <h1 class="display-1 text-uppercase text-white" style="-webkit-text-stroke: 1px #dee2e6;">تواصل معنا</h1>
                <h1 class="position-absolute text-uppercase text-primary">تواصل معنا Me</h1>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-form text-center">
                        @if (Session::has('message'))
                            <div class="alert alert-primary" role="alert">
                                {{ Session::get('message') }}
                            </div>
                            <br>
                        @endif
                        <form id="contactForm" method="POST" action="{{ route('contact') }}">
                            @csrf
                            <div class="form-row">
                                <div class="control-group col-sm-6">
                                    <input type="text" class="form-control p-4" id="name" placeholder="اسمك"
                                        required name="name" value="{{ old('name') }}" />
                                    <p class="help-block text-danger"></p>
                                </div>
                                <div class="control-group col-sm-6">
                                    <input type="email" class="form-control p-4" id="email"
                                        placeholder="بريدك الإلكتروني" value="{{ old('email') }}" required
                                        name="email" />
                                    <p class="help-block text-danger"></p>
                                </div>
                            </div>
                            <div class="control-group">
                                <input type="text" class="form-control p-4" id="subject" placeholder="الموضوع"
                                    value="{{ old('subject_mail') }}" required name="subject_mail" />
                                <p class="help-block text-danger"></p>
                            </div>
                            <div class="control-group">
                                <textarea class="form-control py-3 px-4" rows="5" id="message" placeholder="الرسالة" name="content"
                                    required>{{ old('content') }}</textarea>
                                <p class="help-block text-danger"></p>
                            </div>
                            <div>
                                <button class="btn btn-outline-primary" type="submit" id="sendالرسالةButton">Send
                                    الرسالة</button>
                            </div>
                            @if ($errors->any())
                                <br>
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- تواصل معنا End -->


    <!-- Footer Start -->
    <div class="container" dir="rtl"-fluid bg-primary text-white mt-5 py-5 px-sm-3 px-md-5">
        <div class="container" dir="rtl" text-center py-5">
            <div class="d-flex justify-content-center mb-4">
                <a class="btn btn-light btn-social mr-2" href="{{ $setting->github_url }}"><i
                        class="fab fa-github"></i></a>
                <a class="btn btn-light btn-social mr-2" href="{{ $setting->fb_url }}"><i
                        class="fab fa-facebook-f"></i></a>
                <a class="btn btn-light btn-social mr-2" href="{{ $setting->linkedin_url }}"><i
                        class="fab fa-linkedin-in"></i></a>
            </div>
            <div class="d-flex justify-content-center mb-3">
                <a class="text-white" href="#">سياسة الخصوصية</a>
                <span class="px-3">|</span>
                <a class="text-white" href="#">الشروط والأحكام</a>
                <span class="px-3">|</span>
                <a class="text-white" href="#">الأسئلة الشائعة</a>
                <span class="px-3">|</span>
                <a class="text-white" href="#">مساعدة</a>
            </div>
         <p class="m-0">
            &copy; ٢٠٢٥. جميع الحقوق محفوظة. تصميم بواسطة
            <a class="text-white font-weight-bold" href="https://starplus.agency">ستار بلس</a>
        </p>

        </div>
    </div>
    <!-- Footer End -->

    <!-- Scroll to Bottom -->
    <i class="fa fa-2x fa-angle-down text-white scroll-to-bottom"></i>

    <!-- Back to Top -->
    <a href="#" class="btn btn-outline-dark px-0 back-to-top"><i class="fa fa-angle-double-up"></i></a>

@endsection
