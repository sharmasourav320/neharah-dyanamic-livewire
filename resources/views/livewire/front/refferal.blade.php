<div>
     <!-- Breadcrumb-wrapper Start -->
            <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('UI/assets') }}/img/breadcrumb.png');">
                <div class="container">
                    <div class="page-heading">
                        <div class="breadcrumb-sub-title">
                            <h1 class="wow fadeInUp" data-wow-delay=".3s">Refferal Program</h1>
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
                                Refferal Program
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Referral Section -->
    <section class="referral-section section-padding">
        <div class="container">

            <div class="section-title text-center">
                <h2 class="wow fadeInUp">Earn Rewards with Our Referral Program</h2>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                    Invite your friends and earn exciting rewards when they join NEHARAH.
                </p>
            </div>

            <div class="row mt-5">

                <!-- Step 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="referral-box text-center">
                        <div class="icon">
                            <img src="{{ asset('UI/assets') }}/img/icon/1.svg" alt="">
                        </div>
                        <h4>Share Your Link</h4>
                        <p>Invite your friends using your unique referral link.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="referral-box text-center">
                        <div class="icon">
                            <img src="{{ asset('UI/assets') }}/img/icon/2.svg" alt="">
                        </div>
                        <h4>Friend Joins</h4>
                        <p>Your friend signs up using your referral link.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="referral-box text-center">
                        <div class="icon">
                            <img src="{{ asset('UI/assets') }}/img/icon/3.svg" alt="">
                        </div>
                        <h4>Earn Rewards</h4>
                        <p>You earn rewards when your friend completes signup.</p>
                    </div>
                </div>

            </div>

            <!-- Referral Form -->
            <div class="referral-form mt-5">
                <div class="row justify-content-center">
                    <div class="col-lg-8">

                        <div class="form-box">
                            <h3 class="text-center mb-4">Invite Your Friends</h3>

                            <form action="#" method="POST">
                                <div class="row">

                                    <div class="col-md-6 mb-3">
                                        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <input type="text" name="friend_email" class="form-control" placeholder="Friend Email" required>
                                    </div>

                                    <div class="col-md-12 text-center">
                                        <button type="submit" class="theme-btn">
                                            Send Referral
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>


            <!-- Cta Section Start -->
            <section class="cta-section fix section-padding pt-0 dark-bg-style black-bg">
                <div class="container">
                    <div class="cta-wrapper bg-cover" style="background-image: url('assets/img/cta/cta-bg.jpg');">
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
