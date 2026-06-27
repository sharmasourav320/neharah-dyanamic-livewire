<div>
   <!-- Breadcrumb -->
    <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/breadcrumb.png');">
        <div class="container">
            <div class="page-heading">
                <h1 class="wow fadeInUp">Careers</h1>
                <ul class="breadcrumb-items">
                    <li>
                        <a href="{{url('/')}}"><i class="fa-regular fa-house"></i> Home</a>
                    </li>
                    <li><i class="fa-solid fa-slash-forward"></i></li>
                    <li>Careers</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- About Careers -->
    <section class="career-intro section-padding">
        <div class="container text-center">
            <h2 class="wow fadeInUp">Join Our Team</h2>
            <p class="wow fadeInUp" data-wow-delay=".3s">
                We are always looking for talented and passionate people to grow with us.
                Explore opportunities and build your future with NEHARAH.
            </p>
        </div>
    </section>

    <!-- Job Listings -->
    <section class="job-section section-padding pt-0">
        <div class="container">

            <div class="section-title text-center">
                <h2 class="wow fadeInUp">Current Openings</h2>
            </div>

            <div class="row mt-4">
@foreach ($jobsdetail as $job) 
                <!-- Job 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="job-box">
                        <h4>{{$job->title ?? ""}}</h4>
                        <p>Experience: {{$job->experience ?? ""}}</p>
                        <p>Location: {{$job->location ?? ""}}</p>
                        <p>Vacancy: {{$job->vacancy ?? ""}}</p>
                        <a href="#apply" class="theme-btn small-btn">Apply Now</a>
                    </div>
                </div>
@endforeach
                <!-- Job 2 -->
                <!-- <div class="col-lg-4 col-md-6">
                    <div class="job-box">
                        <h4>Laravel Developer</h4>
                        <p>Experience: 1-2 Years</p>
                        <p>Location: Remote</p>
                        <a href="#apply" class="theme-btn small-btn">Apply Now</a>
                    </div>
                </div> -->

                <!-- Job 3 -->
                <!-- <div class="col-lg-4 col-md-6">
                    <div class="job-box">
                        <h4>Digital Marketing Executive</h4>
                        <p>Experience: 0-2 Years</p>
                        <p>Location: Office</p>
                        <a href="#apply" class="theme-btn small-btn">Apply Now</a>
                    </div>
                </div> -->

            </div>
        </div>
    </section>

    <!-- Apply Form -->
    <section id="apply" class="apply-section section-padding pt-0">
        <div class="container">
            <div class="section-title text-center">
                <h2>Apply for a Job</h2>
            </div>

            <div class="row justify-content-center mt-4">
                 

                    
                      <livewire:front.career-apply />
                     

                
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section fix section-padding pt-0 dark-bg-style black-bg">
        <div class="container">
            <div class="cta-wrapper bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/cta/cta-bg.jpg');">
                <h2>Have an idea in your mind? Let’s make something great together</h2>
                <a href="contact.php" class="theme-btn border-white">
                    Get in Touch
                </a>
            </div>
        </div>
    </section>
</div>
