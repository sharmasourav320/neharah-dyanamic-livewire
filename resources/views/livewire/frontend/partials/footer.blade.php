 <div>
 <footer class="footer-section p-4">
                <div class="container custom-container">
                    <div class="footer-wrapper">
                        <div class="footer-wrapper-items">
                            <div class="footer-social-contact wow fadeInUp" data-wow-delay=".3s">
                                <ul class="contact-list">
                                    <li>
                                        <p>{{ $setting?->address }}</p>
                                    </li>
                                    <li>
                                        <a href="mailto:{{ $setting?->email }}">{{ $setting?->email }}</a>
                                    </li>
                                    <li>
                                        <a href="tel:{{ $setting?->phone }}">{{ $setting?->phone }}</a>
                                    </li>
                                </ul>
                                <div class="social-icon d-flex align-items-center">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-vimeo-v"></i></a>
                                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                </div>
                            </div>
                            <div class="footer-author wow fadeInUp" data-wow-delay=".5s">
                                <span>Designer by</span>
                                <h4><a href="{{url('/')}}">{{ $setting?->website_name }}</a></h4>
                            </div>
                            <p class="wow fadeInUp" data-wow-delay=".7s">
                                ©2026 <br> {{ $setting?->website_name }} design <br> all rights reserved
                            </p>
                        </div>
                        <a href="{{url('/')}}" class="NEHARAH-texts">
                            <img src="{{ asset('storage/'.$setting->footer_logo) }}" alt="img" class="wow img-custom-anim-bottom ">
                        </a>
                    </div>
                </div>
            </footer>
            </div>