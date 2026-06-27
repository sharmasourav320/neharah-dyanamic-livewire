<div>
    <!-- Breadcrumb-wrapper Start -->
            <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/breadcrumb.png');">
                <div class="container">
                    <div class="page-heading">
                        <div class="breadcrumb-sub-title">
                            <h1 class="wow fadeInUp" data-wow-delay=".3s">Service Details</h1>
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
                                Service Details
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Service Details Section Start -->
            <section class="service-details-section section-padding">
                <div class="container">
                    <div class="service-details-wrapper">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="details-image">
                                    <img src="{{ asset('storage/'.$serviceDetail->image ?? "") }}" alt="img">
                                </div>
                            </div>
                        </div>
                        <div class="row g-5">
                            <div class="col-12 col-lg-4">
                                <div class="main-sidebar sticky-style">
                                    <div class="single-sidebar-widget">
                                        <div class="wid-title">
                                            <h4>All Services</h4>
                                        </div>
                                        <div class="service-widget-categories">
                                            <ul>
                                                @if(!empty($service) && $service->count())
                                                @foreach($service as $services)
                                                <li><a href="{{ route('service.details',$services->slug) }}">{{$services->title}}</a> <span><i class="fa-regular fa-arrow-right-long"></i></span></li>
                                              
                                                @endforeach
                                                @endif
                                                <!-- <li><a href="service-details.php">Content Marketing</a> <span><i class="fa-regular fa-arrow-right-long"></i></span></li>
                                                <li class="active"><a href="service-details.php">Social Media Mesketing</a><span><i class="fa-regular fa-arrow-right-long"></i></span></li>
                                                <li><a href="service-details.php">Affiliate Marketing</a> <span><i class="fa-regular fa-arrow-right-long"></i></span></li>
                                                <li><a href="service-details.php">Search Engine Marketing (SEM)</a> <span><i class="fa-regular fa-arrow-right-long"></i></span></li> -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-8">
                                <div class="service-details-content">
                                    <h3>
                                        {{$serviceDetail->title ?? ""}}
                                    </h3>
                                    <p class="mb-4">
                                        {{$serviceDetail->short_description ?? ""}}</p>
                                    
                                    {!! $serviceDetail->description ?? "" !!} 
                                    
                                </div>
                                <div class="faq-wrapper mt-5">
                                    <div class="faq-accordion-items">
                                        <div class="faq-accordion">
                                            <div class="accordion" id="accordion">
                                                 @forelse($serviceDetail->faqs as $faq)

        <div class="accordion-item mb-3 wow fadeInUp" data-wow-delay=".3s">

            <h5 class="accordion-header">
                <button
                    class="accordion-button {{ !$loop->first ? 'collapsed' : '' }}"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#faq{{ $faq->id }}"
                    aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                    aria-controls="faq{{ $faq->id }}">

                    {{ $faq->question }}

                </button>
            </h5>

            <div
                id="faq{{ $faq->id }}"
                class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                data-bs-parent="#accordion">

                <div class="accordion-body">
                    {!! $faq->answer !!}
                </div>

            </div>

        </div>

    @empty

        <div class="alert alert-info">
            No FAQs Found.
        </div>

    @endforelse
                                                <!-- <div class="accordion-item mb-3 wow fadeInUp" data-wow-delay=".5s">
                                                    <h5 class="accordion-header">
                                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                                                How do I choose the best SEO Agency?
                                                            </button>
                                                    </h5>
                                                    <div id="faq2" class="accordion-collapse show" data-bs-parent="#accordion">
                                                        <div class="accordion-body">
                                                            Nullam faucibus eleifend mi eu varius. Integer vel tincidunt massa, quis semper odio.Mauris et mollis quam. Nullam fringilla erat id ante commodo maximus
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="accordion-item mb-3 wow fadeInUp" data-wow-delay=".7s">
                                                    <h5 class="accordion-header">
                                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                                                Better Security And Faster Server?
                                                            </button>
                                                    </h5>
                                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                                        <div class="accordion-body">
                                                            Nullam faucibus eleifend mi eu varius. Integer vel tincidunt massa, quis semper odio.Mauris et mollis quam. Nullam fringilla erat id ante commodo maximus
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="accordion-item mb-0 wow fadeInUp" data-wow-delay=".7s">
                                                    <h5 class="accordion-header">
                                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                                                Deployment Within Few Minutes
                                                            </button>
                                                    </h5>
                                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                                        <div class="accordion-body">
                                                            Nullam faucibus eleifend mi eu varius. Integer vel tincidunt massa, quis semper odio.Mauris et mollis quam. Nullam fringilla erat id ante commodo maximus
                                                        </div>
                                                    </div>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
