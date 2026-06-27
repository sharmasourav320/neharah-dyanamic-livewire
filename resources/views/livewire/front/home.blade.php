<div>
            <!-- Hero Section Start -->
            <section class="hero-section hero-1 bg-cover" style="background-image: url('{{ asset('storage/'.$home->banner_image ?? "") }}');">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-7">
                            <div class="hero-content">
                                <p class="text-1 wow fadeInUp">{{$home->banner_heading ?? ""}}</p>
                                <!-- <p class="text-2 wow fadeInUp">NEHARAH <br> DIGITAL 360 PVT. LTD.</p> -->
                                <h2 class="wow fadeInUp text-white" data-wow-delay=".3s">
                                    {{$home->banner_text ?? ""}}<br>
                                    <strong id="typing-text"></strong><span>.</span>
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="icon-text wow">
                    <a href="{{route($home->banner_arrow_link ?? "")}}" class="icon">
                        <img src="{{ asset('UI/assets') }}/img/icon/01.svg" alt="img">
                    </a>
                    <p>{{$home->banner_arrow_content ?? ""}}</p>
                </div>
                <ul class="hero-list text-white">
                    <li>
                      {{$home->banner_design_one ?? ""}}
                    </li>
                    <li>
                       {{$home->banner_design_two ?? "" }}
                    </li>
                    <li>
                        {{$home->banner_design_three?? "" }}
                    </li>
                </ul>
                <div class="client-info">
                    <h4>{{$home->banner_button_content}}</h4>
                    <img src="{{ asset('storage/'.$home->button_inside_image) }}" alt="img">
                </div>
            </section>

            <!-- Brand Section Start -->
            <section class="brand-section fix section-padding">
                <div class="container">
                    <div class="brand-wrapper">
                        <h4>We worked worldwide with <span class="count">200</span><span>+</span> companies </h4>
                        <div class="swiper brand-slider">
                            <div class="swiper-wrapper">
                               
                                @foreach( $company  as $key=>$cmp)
                                <div class="swiper-slide">
                                    <div class="brand-image">
                                        <img src="{{ asset('storage/'.$cmp->logo) }}" alt="img">
                                    </div>
                                </div>
                                @endforeach 
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- About Section Start -->
            <section class="about-section fix section-padding bg-cover" style="background-image: url('{{ asset('storage/'.$home->about_background_image) }}');">
                <div class="container">
                    <div class="about-wrapper">
                        <div class="section-title-area">
                            <div class="section-title">
                                <h6>about us</h6>
                                <h2 class="text-white tp-char-animation">
                                    {{$home->about_us_heading}}
                                </h2>
                            </div>
                            <a href="{{route('about')}}" class="theme-btn border-white wow fadeInUp" data-wow-delay=".5s">
                                <span class="icon-1">
                                        <img src="{{ asset('UI/assets') }}/img/icon/10.svg" alt="img">
                                    </span> know more
                                <span class="icon-2">
                                        <img src="{{ asset('UI/assets') }}/img/icon/11.svg" alt="img">
                                    </span>
                            </a>
                        </div>
                        <div class="row justify-content-between">
                            <div class="col-lg-6">
                                <div class="about-content wow fadeInUp" data-wow-delay=".5s">
                                    <ul>
                                        <li class="about-list">
                                            <div class="icon">
                                                <img src="{{ asset('UI/assets') }}/img/icon/02.svg" alt="img">
                                            </div>
                                            <div class="content">
                                                <h3>our mission</h3>
                                                <p>{{$home->about_us_our_mission}}</p>
                                            </div>
                                        </li>
                                        <li class="about-list">
                                            <div class="icon">
                                                <img src="{{ asset('UI/assets') }}/img/icon/03.svg" alt="img">
                                            </div>
                                            <div class="content">
                                                <h3>our vission</h3>
                                                <p>{{$home->about_us_our_vision}} </p>
                                            </div>
                                        </li>
                                        <!-- <li class="about-list">
                                            <div class="icon">
                                                <img src="{{ asset('UI/assets') }}/img/icon/04.svg" alt="img">
                                            </div>
                                            <div class="content">
                                                <h3>our awards</h3>
                                                <p>Our mission is to redefine boundaries, captivate audiences, & drive advancement through</p>
                                            </div>
                                        </li> -->
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="about-image-items">
                                    <div class="row g-4 align-items-center">
                                        <div class="col-lg-6">
                                            <div class="about-items">
                                                <div class="thumb wow fix img-custom-anim-left">
                                                    <img src="{{ asset('storage/'.$home->about_image_1) }}" alt="img">
                                                </div>
                                                <p class="wow fadeInUp" data-wow-delay=".3s">
                                                   {{$home->about_bottom_content}} </p>

                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="about-thumb fix wow img-custom-anim-right" data-wow-duration="1.5s" data-wow-delay="0.3s">
                                                <img src="{{ asset('storage/'.$home->about_image_2) }}" alt="img">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Service Section Start -->
            <section class="service-section fix section-padding">
                <div class="container">
                    <div class="section-title-area bor-bottom">
                        <div class="section-title">
                            <h6 class="wow">our services</h6>
                            <h2 class="tp-char-animation">What we're <img src="{{ asset('UI/assets') }}/img/asterisk.svg" alt="img"><span>good at</span></h2>
                        </div>
                        <a href="{{ route('services') }}" class="theme-btn wow fadeInUp" data-wow-delay=".5s">
                            <span class="icon-1">
                                    <img src="{{ asset('UI/assets') }}/img/icon/10.svg" alt="img">
                                </span> view all services
                            <span class="icon-2">
                                    <img src="{{ asset('UI/assets') }}/img/icon/11.svg" alt="img">
                                </span>
                        </a>
                    </div>
                    <div class="service-wrapper">
                        <ul>
                             @php $v=0; @endphp
                            @foreach($service as $Keys=>$s)
                            @php $v=$v+1; @endphp
                        @if($v % 2 == 0 )
                            <li class="service-list">
                                <p class="wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.3s">
                                   {{$s->short_description ?? ""}}
                                </p>
                                <div class="content">
                                    <h4 class="wow fadeInUp">00{{$v}}</h4>
                                    <h3 class="wow tp_reveal_anim" data-wow-duration="1.5s" data-wow-delay="0.4s">
                                        <a href="{{url('service/'.$s->slug)}}">{{ $s->title ?? ""}} </a></h3>
                                </div>
                            </li>
                        @else
                            <li class="service-list">
                                <div class="content">
                                    <h4 class="wow fadeInUp">00{{$v}}</h4>
                                    <h3 class="wow tp_reveal_anim">
                                        <a href="{{url('service/'.$s->slug)}}">
                                            <Source> {{ $s->title ?? ""}} </Source>
                                        </a>
                                    </h3>
                                </div>
                                <p class="wow img-custom-anim-right" data-wow-duration="1.5s" data-wow-delay="0.4s">
                                     {{$s->short_description ?? ""}}
                                </p>
                            </li>
                            @endif
                            @endforeach
                            
                           
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Case Study Section Start -->
            <!-- <section class="case-study-section fix section-padding bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/case-study/bg.jpg');">
                <div class="container">
                    <div class="case-study-wrapper">
                        <div class="section-title-area mb-0 section-padding pt-0">
                            <div class="section-title">
                                <h6 class="wow fadeInUp">our success case study</h6>
                                <h2 class="text-white fix tp-char-animation">
                                    design FOR Tomorrow's <br> success case study
                                </h2>
                            </div>
                            <p class="max-310 text-white wow fadeInUp" data-wow-delay=".3s">
                                Our mission is to redefine boundaries, captivate audiences, & drive advancement through
                            </p>
                        </div>
                        <div class="video-image section-padding bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/case-study/video-bg.jpg');">
                            <div class="video-button">
                                <a href="../../../www.youtube.com/watcha076.html?v=Cn4G2lZ_g2I" class="video-icon video-popup">
                                    <i class="fa-solid fa-play"></i>
                                </a>
                                <div class="text-cirle">
                                    <img src="{{ asset('UI/assets') }}/img/about/text-circle.png" alt="img">
                                </div>
                            </div>
                        </div>
                        <div class="row gx-40 gy-40">
                            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                                <div class="project-box-items">
                                    <div class="thumb fix">
                                        <img src="{{ asset('UI/assets') }}/img/case-study/01.jpg" alt="img">
                                    </div>
                                    <div class="content">
                                        <h3><a href="project-details.html">Vibrant Vision Agency</a></h3>
                                        <p>WEB DEVELOPMENT</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                                <div class="project-box-items">
                                    <div class="thumb">
                                        <img src="{{ asset('UI/assets') }}/img/case-study/02.jpg" alt="img">
                                    </div>
                                    <div class="content">
                                        <h3><a href="project-details.html">Ad Strategy Revolution</a></h3>
                                        <p>WEB DEVELOPMENT</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-12 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                                <div class="project-box-items">
                                    <div class="thumb">
                                        <img src="{{ asset('UI/assets') }}/img/case-study/03.jpg" alt="img">
                                    </div>
                                    <div class="content">
                                        <h3><a href="project-details.html">Prime Flow Network</a></h3>
                                        <p>WEB DEVELOPMENT</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->

            <!-- Testimonial Section Start -->
            <section class="testimonial-section fix section-padding bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/testimonial/bg.jpg');">
                <div class="container">
                    <div class="testimonial-wrapper">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-6">
                                <div class="testimonial-content">
                                    <div class="section-title">
                                        <h6 class="wow fadeInUp">testimonials</h6>
                                        <h2 class="text-white tp-char-animation">
                                            Our clients awesome Testimonials
                                        </h2>
                                    </div>
                                    <div class="ratting-box wow fadeInUp" data-wow-delay=".5s">
                                        <h3><span class="count">48</span></h3>
                                        <div class="content">
                                            <div class="star">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </div>
                                            <p>1200+ Clients Rating.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
                            <div class="col-lg-6">
                                <div class="swiper testimonial-slider">

                                    <div class="swiper-wrapper">
                                     
                                  @foreach($testimonial as $key=>$test)
                                        <div class="swiper-slide">
                                            <div class="testimonial-box-items">
                                                <div class="client-info">
                                                    <img src="{{ asset('storage/'.$test->image ?? "") }}" alt="img">
                                                    <div class="client-content">
                                                        <h5>{{$test->name ?? ""}}</h5>
                                                        <p>{{ $test->designation ?? ""}} </p>
                                                    </div>
                                                </div>
                                                <div class="testi-content">
                                                    <div class="icon">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="27" height="20" viewBox="0 0 27 20" fill="none">
                                                                <g clip-path="url(#clip0_205_1662)">
                                                                <path d="M26.666 -0.222168V19.7778L16.666 9.77783V-0.222168H26.666Z" fill="#59D2F3"/>
                                                                <path d="M10 -0.222168V19.7778L0 9.77783V-0.222168H10Z" fill="#59D2F3"/>
                                                                </g>
                                                                <defs>
                                                                <clipPath id="clip0_205_166211">
                                                                    <rect width="26.6667" height="20" fill="white" transform="matrix(-1 0 0 1 26.666 0)"/>
                                                                </clipPath>
                                                                </defs>
                                                            </svg>
                                                    </div>
                                                    <span>
                                                            {{$test->description ?? ""}}
                                                        </span>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                         @endforeach
                                    </div>
                                    <div class="swiper-dot">
                                        <div class="dot"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="awards-area section-padding pb-0 wow fadeInUp" data-wow-delay=".3s">
                        <h3>OUR HISTORY</h3>
                        <ul class="awars-list">
                        @foreach($histories as $key=>$his )
                            <li>
                                <span class="title-text">
                                    {{$his->year}}
                                     
                                    </span>
                                <!-- <span class="year-text">
                                    2021
                                    </span> -->
                                <span class="text">
                                         {{$his->description}}
                                    </span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Team Section Start -->
            <section class="team-sectopn fix section-padding">
                <div class="container">
                    <div class="section-title text-center">
                        <h6 class="wow fadeInUp">our team</h6>
                        <h2 class="tp-char-animation">Our Special Team</h2>
                    </div>
                    <div class="row">
                        @foreach($team as $key=>$t)
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                            <div class="team-card-items">
                                <div class="thumb">
                                    <img src="{{ asset('storage/'.$t->image ?? "") }}" alt="img">
                                </div>
                                <div class="content">
                                    <h3><a href="#">{{$t->name ?? ""}}</a></h3>
                                    <p>{{$t->designation ?? ""}}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                        <div class="col-xl-6 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                            <div class="team-card-items">
                                <!-- <div class="thumb">
                                    <img src="{{ asset('UI/assets') }}/img/team/03.jpg" alt="img">
                                </div> -->
                                <div class="content text-start">
                                     @foreach($team as $key=>$ts)
                                    <h5>{{$ts->name ?? ""}} ({{$ts->designation ?? ""}})</h5>
                                    <p>{{$ts->description ?? ""}}
                                    </p>
                                    <br>
                                    @endforeach
                                   </div>
                            </div>
                        </div>
                        <!--
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                            <div class="team-card-items">
                                <div class="thumb">
                                    <img src="{{ asset('UI/assets') }}/img/team/04.jpg" alt="img">
                                </div>
                                <div class="content">
                                    <h3><a href="team-details.html">Landon Legend</a></h3>
                                    <p>Digital Product</p>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </section>

            <!-- News Section Start -->
            <section class="news-section fix section-padding section-bg">
                <div class="container">
                    <div class="section-title-area">
                        <div class="section-title">
                            <h6 class="wow fadeInUp">our special news</h6>
                            <h2 class="tp-char-animation">digital news & blog</h2>
                        </div>
                        <a href="news.html" class="theme-btn wow fadeInUp" data-wow-delay=".5s">
                            <span class="icon-1">
                                    <img src="{{ asset('UI/assets') }}/img/icon/10.svg" alt="img">
                                </span> view all blogs
                            <span class="icon-2">
                                    <img src="{{ asset('UI/assets') }}/img/icon/11.svg" alt="img">
                                </span>
                        </a>
                    </div>
                    <div class="row">
                         @foreach($blog as $key=>$b)
                        <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                            <div class="news-box-items">
                                <div class="thumb">
                                    <img src="{{ asset('storage/'.$b->featured_image) }}" alt="img">
                                </div>
                                <div class="content">
                                    <ul class="cat-list">
                                        <li>
                                            <a href="{{url('blog/'.$b->title)}}">{{$b->category ?? ""}}</a>
                                        </li>
                                        <li>
                                            <span> {{ $b->created_at->format('d M Y') }}</span>
                                        </li>
                                    </ul>
                                    <h4><a href="{{url('blog/'.$b->title)}}">{{$b->title ?? ""}}</a></h4>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                    </div>
                </div>
            </section>

            <!-- Cta Section Start -->
            <section class="cta-section fix section-padding section-bg margin-top-10 pt-0">
                <div class="container">
                    <div class="cta-wrapper bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/cta/cta-bg.jpg');">
                        <h2 class="wow fadeInUp" data-wow-delay=".3s">{{$home->get_in_touch_content}}</h2>
                        <a href="{{route('contact')}}" class="theme-btn border-white wow fadeInUp" data-wow-delay=".5s">
                            <span class="icon-1">
                                    <img src="{{ asset('UI/assets') }}/img/icon/10.svg" alt="img">
                                </span> get in touch
                            <span class="icon-2">
                                    <img src="{{ asset('UI/assets') }}/img/icon/11.svg" alt="img">
                                </span>
                        </a>
                    </div>
                </div>
            </section>

</div>
            

