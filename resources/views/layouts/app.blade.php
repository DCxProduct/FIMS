@php
    
    $bankend_lang = config('dev.app.multilang');
    $current_lang = current_lang();
    // $contactus = $globaldata['contactus'];
    // $extra_fields_contact = json_decode($contactus['extra_fields'] ?? '', true);
    
    // $footernote = $globaldata['footernote'];
    // $footernote_translate = json_decode($footernote['translate']);
    // $footernote_description = $footernote_translate->shortdescription ?? '';

@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>FIMS</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{ asset('public/template/img/favicon.ico') }}" rel="icon">

    <style>
        @font-face {
        font-family: "Siemreap";
        src: url("{{ asset('public/fonts/Siemreap-Regular.ttf') }}") format("truetype");
        }

        @font-face {
        font-family: "oscontent";
        src: url("{{ asset('public/fonts/khmer_os_content_regular.ttf') }}") format("truetype");
        }

        @font-face {
        font-family: "muol";
        src: url("{{ asset('public/fonts/khmer_os_muol_light_regular.ttf') }}") format("truetype");
        }

        .km {
        font-family: 'oscontent', cursive;
        }

        .muol {
        font-family: 'muol', cursive;
        }

        .en {
        font-family: Arial, Helvetica, sans-serif;
        }

        .muol_sizetitle{font-size:18px !important}
    </style>

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('public/template/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/template/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('public/template/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('public/template/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('public/template/css/style_custom.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    @php
        $logo = asset('public/template/img/icon-1.png');
        if (!empty($globaldata['profile']['logo'])) {
            $logo = $globaldata['profile']['logo'];
        }
    @endphp

    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0 px-4 px-lg-5">
        <a href="{{ url_builder('route.front', ['']) }}" class="navbar-brand d-flex align-items-center">
            <h2 class="m-0 text-primary"><img class="img-fluid me-2" src="{{ $logo }}" alt=""
                    style="height: 60px; margin-left:30px"></h2>
        </a>
        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-4 py-lg-0">
                {{-- <a href="{{ url_builder('route.front', ['']) }}" class="nav-item nav-link active">Home</a>
                <a href="about.html" class="nav-item nav-link">About</a>
                <a href="service.html" class="nav-item nav-link">Service</a>
                <a href="roadmap.html" class="nav-item nav-link">Roadmap</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu shadow-sm m-0">
                        <a href="feature.html" class="dropdown-item">Feature</a>
                        <a href="token.html" class="dropdown-item">Token Sale</a>
                        <a href="faq.html" class="dropdown-item">FAQs</a>
                        <a href="404.html" class="dropdown-item">404 Page</a>
                    </div>
                </div>
                <a href="contact.html" class="nav-item nav-link">Contact</a> --}}
                @foreach ($globaldata['mainmenu'] as $item)
                    @php
                        $link_path = url_builder('route.front', explode('/', $item['link_path']));
                        // preg_match('/(http|https|ftp|mailto)/', $item['link_path'], $matches);
                        // if ($matches) {
                            
                        //     $link_path = $item['link_path'];
                        // }
                    @endphp

                    @if (isset($item['children']) && !empty($item['children']))
                       
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">{!! $item['titles'][$current_lang[0]] ?? '' !!}</a>
                            <div class="dropdown-menu shadow-sm m-0">
                                @foreach ($item['children'] as $itemsub)
                                    @php
                                        
                                        $linksub_path = url_builder('route.front', explode('/', $itemsub['link_path']));
                                        // preg_match('/(http|https|ftp|mailto)/', $itemsub['link_path'], $matchessub);
                                        // if ($matchessub) {
                                            
                                        //     $linksub_path = $itemsub['link_path'];
                                        // }
        
                                    @endphp
                                    <a class="dropdown-item" href="{{ $linksub_path }}">{!! $itemsub['titles'][$current_lang[0]] ?? '' !!}</a>
                                @endforeach

                            </div>
                        </div>
                    @else
                        <a class="nav-item nav-link" href="{{ $link_path }}">{!! $item['titles'][$current_lang[0]] ?? '' !!}</a>
                    @endif
                @endforeach
            </div>
            
        </div>

        <div class="h-100 d-lg-inline-flex align-items-center">
            <div class="dropdown">
                <a style="border:none !important;color:#fff; background-color: #6E6E6E" class="btn dropdown-toggle"
                    href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <div class="rounded" style="float: left; width: 20px ; height:20px; margin:-2px 5px 0 0">
                        <img alt="" src="{{ asset('public/assets/img/lang/' . $current_lang[3]) }}"
                            style="width:100%">
                    </div>
                </a>
    
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                    @foreach ($bankend_lang as $lang)
                        <li>
                            <a class="dropdown-item" href="{{ url_language($lang[0]) }}">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div class="rounded" style="float: left; width: 20px ; height:20px;">
                                            <img alt=""
                                                src="{{ asset('public/assets/img/lang/' . $lang[3]) }}"
                                                style="width:100%">
                                        </div>
                                    </div>
                                    <div class="px-2">
                                        {!! $lang[2] !!}
                                    </div>
                                </div>
                            </a>
                        </li>
                    @endforeach
    
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Navbar End -->


    @yield('content')


    <!-- Footer Start -->
    <div class="container-fluid bg-light footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">

        <div class="container-fluid copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a href="#">FIMS</a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end" style="display: none">
                        <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                        Designed By <a href="https://htmlcodex.com">AI POS</a> Distributed By <a
                            href="https://themewagon.com">dcX</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('public/template/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('public/template/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('public/template/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('public/template/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('public/template/lib/counterup/counterup.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('public/template/js/main.js') }}"></script>
</body>

</html>
