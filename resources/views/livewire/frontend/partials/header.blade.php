  <div>
  <!-- Preloader Start -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
             <div class="logo-wrapper">
                <img src="{{ asset('storage/'.$setting->footer_logo) }}"
     alt="{{ $setting?->website_name }}"
                    class="logo-img">
              <!-- <img src="{{asset('UI/assets/img/logo/logos.png')}}" alt="logo-img" class="spinner w-100 h-100"> -->
                   <div class="spinner-ring"></div>
            </div>
            <!-- <div class="spinner">
                
            </div> -->
            <div class="txt-loading">
               <!-- <span data-text-preloader="N" class="letters-loading">
                        N
                    </span>
                <span data-text-preloader="E" class="letters-loading">
                        E
                    </span>
                <span data-text-preloader="H" class="letters-loading">
                        H
                    </span>
                <span data-text-preloader="A" class="letters-loading">
                        A
                    </span>
                <span data-text-preloader="R" class="letters-loading">
                        R
                    </span>
                <span data-text-preloader="A" class="letters-loading">
                        A
                    </span>
                <span data-text-preloader="H" class="letters-loading">
                        H
                </span> -->
            </div>
            <!-- <p class="text-center">DIGITAL 360 PVT. LTD.</p> -->
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back To Top Start -->
    <button id="back-top" class="back-to-top">
            <i class="fa-regular fa-arrow-up"></i>
        </button>

    <!--<< Mouse Cursor Start >>-->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>

    <!-- Offcanvas Area Start -->
    <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="{{url('/')}}">
                                <img src="{{ asset('storage/'.$setting->website_logo) }}" alt="logo-img">
                            </a>
                        </div>
                        <div class="offcanvas__close">
                            <button>
                                <i class="fas fa-times"></i>
                                </button>
                        </div>
                    </div>
                    <h3 class="offcanvas-title">About Us</h3>
                    <p>
                        The argument in favor of using filler text goes something like this: If you use arey real content in the Consulting Process anytime you reachtent
                    </p>
                    <div class="social-icon d-flex align-items-center">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                    <div class="mobile-menu fix mb-3"></div>
                    <div class="offcanvas__contact">
                        <h3>Information</h3>
                        <ul class="contact-list">
                            <li>
                                <span>
                                        Address:
                                    </span> {{ $setting?->address }}
                            </li>
                            <li>
                                <span>
                                        Call Us:
                                    </span>
                                <a href="tel:{{ $setting?->phone }}">{{ $setting?->phone }}</a>
                            </li>
                            <li>
                                <span>
                                        Email:
                                    </span>
                                <a href="mailto: {{ $setting?->email }}"> {{ $setting?->email }}</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>

    <!-- Header Section Start -->
    <header id="header-sticky" class="header-1">
        <div class="container-fluid">
            <div class="mega-menu-wrapper">
                <div class="header-main">
                    <div class="logo">
                        <a href="{{url('/')}}" class="header-logo">
                            <img src="{{ asset('storage/'.$setting?->website_logo) }}" alt="logo-img">
                        </a>
                    </div>
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
                                <ul>
                                    <li class=" active menu-thumb">
                                        <a href="{{url('/')}}">
                                                    Home 
                                                </a>

                                    </li>
                                    <li class=" active d-xl-none">
                                        <a href="{{url('/')}}" class="border-none">
                                                Home
                                                </a>

                                    </li>
                                    <!-- <li>
                                        <a href="about">
                                               About Us
                                            </a>
                                    </li> -->
                                    <li>
                                        <a href="{{ route('services')}}">
                                              Our  Services
                                            </a>
                                        <ul class="submenu">
                                           @if(!empty($headerServices) && $headerServices->count())
    @foreach($headerServices as $service)
        @if(!empty($service->slug) && !empty($service->title))
            <li>
                <a href="{{ route('service.details', $service->slug) }}">
                    {{ $service->title }}
                </a>
            </li>
        @endif
    @endforeach
@endif
                                            <!-- <li><a href="{{ route('service.details', 'paidadvertising') }}">Paid Advertising</a></li>
                                            <li><a href="{{ route('service.details', 'influencer') }}">Influencer Marketing</a></li>
                                            <li><a href="{{ route('service.details', 'digitaldesign') }}">Digital Design</a></li>
                                            <li><a href="{{ route('service.details', 'socialmedia') }}">Social Media</a></li>
                                            <li><a href="{{ route('service.details', 'emailmarkeing') }}">Email Marketing</a></li>
                                            <li><a href="{{ route('service.details', 'cro') }}">CRO</a></li>
                                            <li><a href="{{ route('service.details', 'publicrelations') }}">Public Relations</a></li>
                                            <li><a href="{{ route('service.details', 'digitalmarketing') }}">Digital Marketing Strategy</a></li>
                                            <li><a href="{{ route('service.details', 'webanalytics') }}">Web Analytics</a></li>
                                            <li><a href="{{ route('service.details', 'aimarketing') }}">AI Marketing</a></li> -->
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="{{ route('pricing')}}">
                                                Pricing
                                            </a>

                                    </li>
                                    <!-- <li class="has-dropdown">
                                        <a href="blog-details')}}">
                                                Pages
                                            </a>
                                        <ul class="submenu">
                                            <li><a href="project">Portfolio</a></li>
                                            <li><a href="project-details">Portfolio Details</a></li>
                                            <li><a href="team">Our Team</a></li>
                                            <li><a href="team-details">Team Details</a></li>
                                            <li><a href="{{ route('pricing')}}">Pricing Plan</a></li>
                                            <li><a href="faq">Faqs</a></li>
                                            <li><a href="404">404 Error</a></li>
                                        </ul>
                                    </li> -->
                                    <li>
                                        <a href="{{ route('blog') }}">
                                                Blog
                                            </a>
                                        <!-- <ul class="submenu">
                                            <li><a href="news-grid">Blog Grid</a></li>
                                            <li><a href="news">Blog Standard</a></li>
                                            <li><a href="blog-details')}}">Blog Details</a></li>
                                        </ul> -->
                                    </li>
                                    <li>
                                        <a href="#">
                                                Company
                                            </a>
                                        <ul class="submenu">
                                            <li><a href="{{ route('about') }}">About us </a></li>
                                            <!-- <li><a href="{{ route('refferal') }}">Refferal Program</a></li>-->
                                            <li><a href="{{ route('career') }}">Careers</a></li> 
                                        </ul>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="header-right d-flex justify-content-end align-items-center">
                        <div class="header-button">
                            <a href="{{ route('contact') }}" class="theme-btn border-white">
                                <span class="icon-1">
                                        <img src="{{ asset('UI/assets') }}/img/icon/10.svg" alt="img">
                                    </span> get in touch
                                <span class="icon-2">
                                        <img src="{{ asset('UI/assets') }}/img/icon/11.svg" alt="img">
                                    </span>
                            </a>
                        </div>
                        <div class="header__hamburger d-xl-none my-auto">
                            <div class="sidebar__toggle">
                                <div class="header-bar">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</div>