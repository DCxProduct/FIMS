@php
    $translate_field = json_decode($apidata['main']['translate']) ;
    $subarticles = $apidata['subarticles'];
    $index_subarticle = 0;
@endphp
@extends('layouts.app')
@section('content')
<!--====== PAGE BANNER PART START ======-->
    
<section id="page-banner" class="pt-105 pb-110 bg_cover" data-overlay="8" style="background-image: url({{ asset('public/template/images/page-banner-1.jpg')}})">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-cont">
                    <h2>About Us</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About Us</li>
                        </ol>
                    </nav>
                </div>  <!-- page banner cont -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
</section>

<!--====== PAGE BANNER PART ENDS ======-->

<!--====== ABOUT PART START ======-->

<section id="about-page" class="pt-70 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="section-title mt-50">
                    <h5>About us</h5>
                    <h2>{{$apidata['main']['title']??''}}</h2>
                </div> <!-- section title -->
                <div class="about-cont">
                    <p>
                        {!! html_entity_decode($translate_field->description?? '')!!}
                    </p>
                </div>
            </div> <!-- about cont -->
            <div class="col-lg-7">
                <div class="about-image mt-50">
                    <img src="{{ asset('public/template/images/about/about-2.jpg')}}" alt="About">
                </div>  <!-- about image -->
            </div> 
        </div> <!-- row -->
        <div class="about-items pt-60">
            <div class="row justify-content-center">
                @foreach ($subarticles as $subarticle)
                    @php
                        $subarticle_translate = json_decode($subarticle['translate']) ;
                        $subarticle_description = $subarticle_translate->description??'';
                        $index_subarticle++;
                    @endphp
                    <div class="col-lg-4 col-md-6 col-sm-10">
                        <div class="about-single-items mt-30">
                            <span>0{{$index_subarticle}}</span>
                            <h4>{{$subarticle['title']}}</h4>
                            <p>
                                {!!html_entity_decode($subarticle_description??'')!!}
                            </p>
                        </div> <!-- about single -->
                    </div>
                @endforeach
                
            </div> <!-- row -->
        </div> <!-- about items -->
    </div> <!-- container -->
</section>

<!--====== ABOUT PART ENDS ======-->


@endsection