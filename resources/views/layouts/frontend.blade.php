<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>
    {{ $seo->meta_title ?? $setting->site_name ?? config('app.name') }}
</title>

<meta name="description"
      content="{{ $seo->meta_description ?? '' }}">

<meta name="keywords"
      content="{{ $seo->meta_keywords ?? '' }}">

<meta name="author"
      content="{{ $seo->meta_author ?? '' }}">

<meta name="robots"
      content="{{ $seo->robots ?? 'index,follow' }}">

<link rel="canonical"
      href="{{ $seo->canonical_url ?? url()->current() }}">

<meta property="og:title"
      content="{{ $seo->og_title ?? $seo->meta_title ?? '' }}">

<meta property="og:description"
      content="{{ $seo->og_description ?? $seo->meta_description ?? '' }}">

<meta property="og:image"
      content="{{ $seo->og_image ?? asset('default-og.jpg') }}">

<meta property="og:type"
      content="website">

<meta name="twitter:card"
      content="summary_large_image">

<meta name="twitter:title"
      content="{{ $seo->twitter_title ?? $seo->meta_title ?? '' }}">

<meta name="twitter:description"
      content="{{ $seo->twitter_description ?? $seo->meta_description ?? '' }}">

<meta name="twitter:image"
      content="{{ $seo->twitter_image ?? asset('default-og.jpg') }}">
    <livewire:frontend.partials.styles />
    <style>

@foreach($sectionStyles as $style)

.{{ $style->section_name }} {

    @if($style->background_type == 'image' && $style->background_image)

        background-image:
        url('{{ asset('storage/'.$style->background_image) }}');

        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;

    @else

        background-color:
        {{ $style->background_color ?? '#ffffff' }};

    @endif

    color:
    {{ $style->text_color ?? '#000000' }};

}

 

@endforeach

</style>
 <style>
    
    .sticky {
    position: fixed !important;
    top: 0 !important;
    left: 0;
    width: 100%;
    z-index: 999;
    transition: all 0.9s;
    background-color: {{$setting?->header_color}};
    -webkit-animation: 500ms ease-in-out 0s normal none 1 running fadeInDown;
    animation: 500ms ease-in-out 0s normal none 1 running fadeInDown;
    box-shadow: var(--box-shadow);
}
.footer-section {
     background-color: {{$setting?->footer_color}};
}
   #enquiryModal .modal {
    display: block !important;
    z-index: 999999 !important;
     background-image:url('{{ asset("UI//assets/img/about/about-bg-1.jpg") }}');
    color:#fff !important;
}
#enquiryModal .modal-body{
background-image: url('{{ asset("UI//assets/img/about/about-bg-1.jpg") }}');
    color:#fff !important;
}

#enquiryModal .modal-title {
     color:#fff !important;
}

 
#enquiryModal .modal-header ,.modal-footer{
background-image: url('{{ asset("UI//assets/img/about/about-bg-1.jpg") }}');;
    color:#fff !important;
}
     
#enquiryModal .modal-dialog {
    z-index: 1000000 !important;
    position: relative;
    background-image: url('{{ asset("UI//assets/img/about/about-bg-1.jpg") }}');
    color:#fff;
}
.enquiry-modal{
   background-image: url('{{ asset("UI//assets/img/about/about-bg-1.jpg") }}');
    color:#fff;
    border-radius:20px;
    overflow:hidden;
}

.modal-lg{
    max-width:900px;
}

.modal-header{
    background:linear-gradient(135deg,#022e68,#00132d);
    padding:25px;
}

.modal-title{
    color:#fff;
    font-weight:700;
    margin-bottom:5px;
}

.contact-box{
    background:rgba(255,255,255,.08);
    border-radius:15px;
    padding:20px;
    height:100%;
}

.info-item{
    display:flex;
    gap:15px;
    margin-bottom:25px;
    align-items:flex-start;
}

.info-item i{
    width:50px;
    height:50px;
    background:#00c2ff;
    color:#fff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    animation:floatIcon 2s infinite ease-in-out;
}

.info-item p{
    margin:0;
    font-size:14px;
    color:#ddd;
}

.form-control{
    height:50px;
    border-radius:10px;
}

textarea.form-control{
    height:auto;
}

.submit-btn{
    background:linear-gradient(45deg,#00c2ff,#005eff);
    color:#fff;
    border:none;
    padding:14px 35px;
    border-radius:50px;
    font-weight:600;
    transition:.4s;
    position:relative;
    overflow:hidden;
}

.submit-btn i{
    margin-left:10px;
    transition:.4s;
}

.submit-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 30px rgba(0,194,255,.4);
}

.submit-btn:hover i{
    transform:translateX(8px);
}

.pulse-icon{
    animation:pulse 1.5s infinite;
    color:#00c2ff;
}

@keyframes pulse{
    0%{
        transform:scale(1);
    }
    50%{
        transform:scale(1.2);
    }
    100%{
        transform:scale(1);
    }
}

@keyframes floatIcon{
    0%,100%{
        transform:translateY(0);
    }
    50%{
        transform:translateY(-8px);
    }
}

.preloader{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:#021d45;
    z-index:99999;
    display:flex;
    justify-content:center;
    align-items:center;
}

.logo-wrapper{
    position:relative;
    width:200px;
    height:200px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.logo-img{
    width:180px;
    height:auto;
    position:relative;
    z-index:2;
    animation:none !important; /* Logo fixed */
}

.spinner-ring{
    position:absolute;
    width:220px;
    height:220px;
    border:4px solid rgba(255,255,255,.15);
    border-top:4px solid #00c2ff;
    border-radius:50%;
    animation:spin 1.2s linear infinite;
}

.spinner-ring::before{
    content:"";
    position:absolute;
    top:10px;
    left:10px;
    right:10px;
    bottom:10px;
    border:3px dashed rgba(0,194,255,.5);
    border-radius:50%;
    animation:spinReverse 2s linear infinite;
}

@keyframes spin{
    from{
        transform:rotate(0deg);
    }
    to{
        transform:rotate(360deg);
    }
}

@keyframes spinReverse{
    from{
        transform:rotate(360deg);
    }
    to{
        transform:rotate(0deg);
    }
}
 </style>
    
</head>

<body>
    {!! $setting->google_tag !!}
    <livewire:frontend.partials.header />
    
    <div id="smooth-wrapper">
        <div id="smooth-content"> 
    
        {{ $slot }}
   
          
       <livewire:frontend.partials.footer />
   
        </div>
    </div>
    

    <script>
    window.assetUrl = "{{ asset('UI/assets') }}";
    </script>
    
    <livewire:frontend.partials.scripts/>
   
            <!-- Enquiry Modal -->
<div class="modal fade" id="enquiryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content enquiry-modal">

            <!-- Header -->
            <div class="modal-header border-0">
                <div>
                    <h3 class="modal-title">
                        <i class="fas fa-paper-plane pulse-icon"></i>
                        Quick Enquiry
                    </h3>
                    <p class="mb-0 text-light">
                        Let's discuss your project requirements
                    </p>
                </div>

                <button type="button" class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

             

                <div class="modal-body">

                    <div class="row">

                        <!-- Contact Info -->
                        <div class="col-lg-4">

                            <div class="contact-box">

                                <div class="info-item">
                                    <i class="fas fa-phone-alt"></i>
                                    <div>
                                        <strong>Call Us</strong>
                                        <p>+91 8917420914</p>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <i class="fas fa-envelope"></i>
                                    <div>
                                        <strong>Email</strong>
                                        <p>info@neharah.com</p>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div>
                                        <strong>Office</strong>
                                        <p>305A Kirti Sikhar Tower,<br> Janakpuri Delhi</p>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <!-- Form -->
                        <div class="col-lg-8">
    <livewire:front.enquiry-form />


                        </div>

                    </div>

                </div>

                <!-- <div class="modal-footer border-0">

                    <button type="submit" class="submit-btn">
                        <span>Submit Enquiry</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                </div> -->

           

        </div>
    </div>
</div>
 
<script>
document.addEventListener('livewire:navigated', () => {

    setTimeout(() => {

        let modalElement = document.getElementById('enquiryModal');

        if(modalElement){
            let modal = new bootstrap.Modal(modalElement);
            modal.show();
        }

    }, 1000);

});

</script>
   <script>
window.addEventListener('load', function () {
    setTimeout(function () {
        document.getElementById('preloader').style.display = 'none';
    }, 1500);
});
</script>
</body>

</html>