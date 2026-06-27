<div>
   <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/breadcrumb.png');">
                <div class="container">
                    <div class="page-heading">
                        <div class="breadcrumb-sub-title">
                            <h1 class="wow fadeInUp" data-wow-delay=".3s">Services</h1>
                        </div>
                        <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                            <li>
                                <a href="{{url('/')}}">
                                    <i class="fa-regular fa-house"></i> Home
                                </a>
                            </li>
                            <li>
                                <i class="fa-solid fa-slash-forward"></i>
                            </li>
                            <li>
                                Services
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Service Section Start -->
            <section class="service-section fix section-padding">
                <div class="container">
                    <div class="section-title-area bor-bottom margin-top-40">
                    </div>
                    <div class="service-wrapper">
                        <ul class="style-border">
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

            <!-- Cta Section Start -->
            <section class="cta-section fix section-padding pt-0 dark-bg-style black-bg">
                <div class="container">
                    <div class="cta-wrapper bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/cta/cta-bg.jpg');">
                        <h2 class="wow fadeInUp" data-wow-delay=".3s">Have an idea in your mind?Let’s make something great together</h2>
                        <a href="contact.php" class="theme-btn border-white wow fadeInUp" data-wow-delay=".5s">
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
