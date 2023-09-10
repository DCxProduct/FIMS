@extends('layouts.app')



@section('content')
<!-- Body main wrapper start -->
<main>
    <!-- Breadcrumb-area-start -->
    <div class="breadcrumb-area pt-10 pb-10">
       <div class="container">
          <div class="row">
             <div class="col-12">
                <div class="breadcrumb__list">
                   <span><a href="index.html">Home</a></span>
                   <span class="dvdr"><i class="fa-regular fa-angle-right"></i></span>
                   <span>Search</span>
                   <span class="dvdr"><i class="fa-regular fa-angle-right"></i></span>
                   <span>Results found for "not found"</span>
                </div>
             </div>
          </div>
       </div>
    </div>
    <!-- Breadcrumb-area-end -->

    <!-- Error-poage-area-start -->
    <section class="bd-error__area pt-90 pb-130">
       <div class="container">
          <div class="row align-items-center">
             <div class="col-12">
                <div class="bd-error__page-content text-center">
                   <div class="bd-error__number">
                      <h2>404</h2>
                   </div>
                   <div class="bd-error__text">
                      <h3>Opps! No search result found</h3>
                      <p>Sorry mate … no items found</p>
                   </div>
                   <a class="bd-error__btn" href="index.html">Back to Home</a>
                </div>
             </div>
          </div>
       </div>
    </section>
    <!-- Error-poage-area-end -->

    <!-- Body main wrapper start -->
 </main>

@endsection