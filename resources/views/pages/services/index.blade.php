@php
    
    $listing_article = $apidata['listing_article'];
    // dd($listing_article);
@endphp
@extends('layouts.app')
@section('content')
{{-- <div class="page-banner-wrap text-center bg-cover" style="background-image: url('assets/img/page-banner.jpg')">
    <div class="container">
        <div class="page-heading text-white">
            <h1>Our Services</h1>
        </div>
        <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">services</li>
            </ol>
        </nav>
    </div>
</div> --}}


<section class="best-services-wrapper section-padding bg-cover" style="background-image: url('assets/img/services-bg.jpg')">
    <div class="container">
        <div class="col-12 col-xl-6 offset-xl-3 col-md-8 offset-md-2 text-center">
            <div class="section-title">
                <span>Our Services</span>
                <h2>We Offer a Wide Variety of IT Services</h2>
            </div>
        </div>
        <div class="row">

            @foreach ($listing_article as $item)
                        @php
                            $title = $item['title'];
                            $post_date = timestamp_to_onlydate($item['post_date'] ?? date('d-m-Y H:i'));
                            $author = $item['fullname'];
                            $categorytitle = $item['categorytitle'];
                            $item_newevent_translate = json_decode($item['translate']) ;
                            $item_description = $item_newevent_translate->description??'';
                            $link_path = url_builder('route.front', ['article',$item['id']]);
                            $imginfo = json_decode($item['imginfo']);
                            $img = asset('public/template/img/icons/desktop.png');
                            if(!empty($imginfo[0]->filepath)){
                                $img = $imginfo[0]->filepath;
                            }
                            
                        @endphp

                        <div class="col-xl-4 col-md-6 col-12">
                            <div class="single-service-top-icon wow fadeInUp">
                                <div class="icon">
                                    <img src="{{$img}}" alt="">
                                </div>
                                <div class="content">
                                    <h4><a href="services-details.html">{!! html_entity_decode($title)!!}</a></h4>
                                    <p>{!! html_entity_decode($item_description)!!}</p>
                                </div>
                            </div>
                        </div>
            @endforeach
            {{-- <div class="col-xl-4 col-md-6 col-12">
                <div class="single-service-top-icon wow fadeInUp" data-wow-delay=".2s">
                    <div class="icon">
                        <img src="assets/img/icons/mobile.png" alt="">
                    </div>
                    <div class="content">
                        <h4><a href="services-details.html">App Development</a></h4>
                        <p>We carry more than just good coding skills. Our experience makes us stand out from other web development.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 col-12">
                <div class="single-service-top-icon wow fadeInUp" data-wow-delay=".4s">
                    <div class="icon">
                        <img src="assets/img/icons/ux.png" alt="">
                    </div>
                    <div class="content">
                        <h4><a href="services-details.html">UI/UX Design</a></h4>
                        <p>Build the product you need on time with an experienced team that uses a clear and effective design process.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 col-12">
                <div class="single-service-top-icon wow fadeInUp">
                    <div class="icon">
                        <img src="assets/img/icons/qa.png" alt="">
                    </div>
                    <div class="content">
                        <h4><a href="services-details.html">QA & Testing</a></h4>
                        <p>Turn to our experts to perform compr ehensive, multi-stage testing and au
                            dicing of your software.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 col-12">
                <div class="single-service-top-icon wow fadeInUp" data-wow-delay=".2s">
                    <div class="icon">
                        <img src="assets/img/icons/stock.png" alt="">
                    </div>
                    <div class="content">
                        <h4><a href="services-details.html">IT Consultancy</a></h4>
                        <p>We carry more than just good coding skills. Our experience makes us stand out from other web development.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 col-12">
                <div class="single-service-top-icon wow fadeInUp" data-wow-delay=".4s">
                    <div class="icon">
                        <img src="assets/img/icons/web.png" alt="">
                    </div>
                    <div class="content">
                        <h4><a href="services-details.html">Dedicated Team</a></h4>
                        <p>Over the past decade, our customers succeeded by leveraging Intellect soft’s process of building, motivating.</p>
                    </div>
                </div>
            </div> --}}


        </div>
    </div>
</section>



@endsection