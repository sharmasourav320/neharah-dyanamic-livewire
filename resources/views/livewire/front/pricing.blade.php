<div>
   <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/breadcrumb.png');">
                <div class="container">
                    <div class="page-heading">
                        <div class="breadcrumb-sub-title">
                            <h1 class="wow fadeInUp" data-wow-delay=".3s">Our Pricing</h1>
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
                                Our Pricing
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Pricing Section Start -->
            <section class="pricing-section section-padding">
    <div class="container">
        <div class="row g-4">

            @forelse($price as $plan)

                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="pricing-box-items {{ $plan->is_featured ? 'active' : '' }}">

                        <div class="pricing-header">
                            <h3>{{ $plan->title }}</h3>

                            <h2>
                                ₹{{ number_format($plan->price) }}
                                <sub>/{{ $plan->duration }}</sub>
                            </h2>

                            <p>{{ $plan->description }}</p>
                        </div>

                        <ul class="pricing-list">
@php
    $features = preg_split('/\r\n|\r|\n/', $plan->features);
@endphp
                            @if(!empty($features))
                                @foreach($features as $feature)

                                    <li>
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="22"
                                             height="22"
                                             viewBox="0 0 22 22"
                                             fill="none">
                                            <path d="M9.54562 18.35L1.89074 10.213L9.08714 12.752L19.5402 1.97026"
                                                  stroke="currentColor"
                                                  stroke-width="2"
                                                  fill="none"/>
                                        </svg>

                                        {{ $feature }}

                                    </li>

                                @endforeach
                            @endif

                        </ul>

                        <div class="pricing-button">
                            <a href="{{ route('contact') }}" class="pricing-btn">
                                Choose This Plan
                            </a>
                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-warning">
                        No Pricing Plans Available.
                    </div>
                </div>

            @endforelse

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
