<div>
   <!-- Breadcrumb-wrapper Start -->
            <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/breadcrumb.png');">
                <div class="container">
                    <div class="page-heading">
                        <div class="breadcrumb-sub-title">
                            <h1 class="wow fadeInUp" data-wow-delay=".3s">Blog Details </h1>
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
                                Blog Details
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- News Details Section Start -->
            <section class="news-details-section section-padding">
                <div class="container">
                    <div class="row g-4">
                        <div class="col-12 col-lg-8">
                            <div class="news-details-wrapper">
                                <div class="news-post-details">
                                    <div class="single-news-post">
                                        <div class="post-featured-thumb">
                                            <img src="{{ asset('UI/assets') }}/img/news/post-4.jpg" alt="img">
                                        </div>
                                        <div class="post-content">
                                            <ul class="cat-list">
                                                <li>
                                                   {{$blogDetail->category ?? ""}}
                                                </li>
                                                <li>
                                                    <span> {{ $blogDetail->created_at->format('d M Y') }}</span>
                                                </li>
                                            </ul>
                                            <h3>{{$blogDetail->title ?? ""}}</h3>
                                             {!! $blogDetail->content ?? "" !!}
                                        </div>
                                    </div>
                                    <div class="row tag-share-wrap mt-4 mb-5">
                                        <div class="col-lg-8 col-12">
                                            <div class="tagcloud">
                                                <span>Tags:</span>
                                                <a href="#">{{$blogDetail->tags ?? ""}}</a>
                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-12 mt-3 mt-lg-0 text-lg-end">
                                            <div class="social-share">
                                                <span class="me-3">Share:</span>
                                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                                <a href="#"><i class="fab fa-twitter"></i></a>
                                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                                <a href="#"><i class="fab fa-youtube"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                      <div class="col-12 col-lg-4">
                            <div class="main-sidebar sticky-style">
                                 
                                <div class="single-sidebar-widget">
                                    <div class="wid-title">
                                        <h4>Categories</h4>
                                    </div>
                                    <div class="news-widget-categories">
                                        <ul>
                                            @foreach($categories as $category)
                                            <li><a href="{{ route('blog.details', $category->slug) }}">{{ $category->category }} <span> <span>({{ $category->total }})</span></span></a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <div class="single-sidebar-widget">
                                    <div class="wid-title">
                                        <h3>Recent Post</h3>
                                    </div>
                                    <div class="recent-post-area">
                                        @forelse($blog as $blogs)
                                        <div class="recent-items">
                                            <div class="recent-thumb">
                                                <img src="{{ asset('storage/'.$blogs->featured_image) }}" style="height:100px;width:100px" alt="img">
                                            </div>
                                            <div class="recent-content">
                                                <h6>
                                                    <a href="{{ route('blog.details', $blogs->slug) }}">
                                                           {{ $blogs->title }}
                                                    </a>
                                                </h6>
                                                <ul>
                                                    <li>
                                                       {{ $blogs->created_at->format('d M Y') }}
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                         @empty

                    <p>No Blogs Found.</p>

                    @endforelse
                                         
                                    </div>
                                </div>
                                <div class="single-sidebar-widget">
                                    <div class="wid-title">
                                        <h4>Tag Cloud</h4>
                                    </div>
                                    <div class="news-widget-categories">
                                        <div class="tagcloud">
                                             @forelse($blog as $blogs)
                                            <a href="{{ route('blog.details', $blogs->slug) }}">{{$blogs->tags ?? ""}}</a>
                                             @empty
  <a href="#">No Data Found.</a>
                                          
                    

                    @endforelse
                                             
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
