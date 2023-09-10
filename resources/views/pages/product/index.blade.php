@php
   //  dd($apidata);
    $id = $apidata['main']['id'];
    $title = $apidata['main']['title'];
    $priceformat = $apidata['main']['priceformat'];
    $categorytitle = $apidata['main']['categorytitle'];
    $unittitle = $apidata['main']['unittitle'];
    $post_date = timestamp_to_onlydate($apidata['post_date'] ?? date('d-m-Y H:i'));
    $author = $apidata['main']['fullname'];
    $categorytitle = $apidata['main']['categorytitle'];
    $translate_field = json_decode($apidata['main']['translate']);
    $imginfo = json_decode($apidata['main']['imginfo']);
    $img = asset('public/template/img/product/details/1.png');
   
    if (!empty((array)$imginfo) && !empty($imginfo[0]->file_name)) {
        // $img = $imginfo[0]->filepath;
        $img = $globaldata['filepath'] . $imginfo[0]->file_name; //$imginfo[0]->filepath;
    }
    
    $relatedarticles = $apidata['related'];
   //  dd($relatedarticles);
    $index_subarticle = 0;

    $metadata = [
      "title" => $title,
      "image" => $img,
      "url" => $pageurl,
      "description" => $translate_field->description??''
    ]
    
@endphp

@extends('layouts.app', ['metadata'=>$metadata])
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
                     <span><i class="fa-regular fa-angle-right"></i></span>
                     <span>Product Deatils</span>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Breadcrumb-area-end -->

      <!-- Shop-details-area-start -->
      <div class="bd__shop-details-area pt-110 pb-75">
         <div class="container small-container">
            <div class="row">
               <div class="col-lg-12 col-md-12">
                  <div class="bd__shop-details-inner mb-55">
                     <div class="row">
                        <div class="col-md-6">
                           <div class="product-details__thumb-inner small-device p-relative">
                              <div class="bd__shop-details-img-gallery mb-30">
                                 <div class="product-details-active swiper-container">
                                    <div class="swiper-wrapper">
                                       <div class="swiper-slide">
                                          <div class="bd-product__details-large-img w-img">
                                             <img src="{{ $img }}" alt="product-details-img">
                                          </div>
                                       </div>
                                       <div class="swiper-slide">
                                          <div class="bd-product__details-large-img w-img">
                                             <img src="{{ asset('public/template/img/product/details/2.png')}}" alt="product-details-img">
                                          </div>
                                       </div>
                                       <div class="swiper-slide">
                                          <div class="bd-product__details-large-img w-img">
                                             <img src="{{ asset('public/template/img/product/details/3.png')}}" alt="product-details-img">
                                          </div>
                                       </div>
                                       <div class="swiper-slide">
                                          <div class="bd-product__details-large-img w-img">
                                             <img src="{{ asset('public/template/img/product/details/4.png')}}" alt="product-details-img">
                                          </div>
                                       </div>
                                       <div class="swiper-slide">
                                          <div class="bd-product__details-large-img w-img">
                                             <img src="{{ asset('public/template/img/product/details/5.png')}}" alt="product-details-img">
                                          </div>
                                       </div>
                                       <div class="swiper-slide">
                                          <div class="bd-product__details-large-img w-img">
                                             <img src="{{ asset('public/template/img/product/details/6.png')}}" alt="product-details-img">
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                              <!-- If we need navigation buttons -->
                              <div class="bd-product__details-nav">
                                 <button class="product-details__button-prev"><i
                                       class="fa-regular fa-angle-left"></i></button>
                                 <button class="product-details__button-next"><i
                                       class="fa-regular fa-angle-right"></i></button>
                              </div>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="modal-product-info shop-details-info">
                             
                              <h3>{!! $title !!}</h3>
                              <div class="product-price">
                                 <span>{!! $priceformat !!}/ {!! $unittitle !!}</span>
                                 {{-- <del>$59.00</del> --}}
                              </div>
                              <div class="modal-product-meta bd__product-details-menu-1">
                                 <ul>
                                    <li>
                                       <strong>Category:</strong>
                                       <span>
                                          <a href="#">{!!$categorytitle!!}</a>
                                       </span>
                                    </li>
                                 </ul>
                              </div>
                              <div class="product-quantity-cart mb-25">
                                 <div class="product-quantity-form">
                                    
                                       <button class="cart-minus" @@click="decrease_detail"><i class="far fa-minus"></i></button>
                                       <input class="cart-input" style="margin: 0" type="text" v-model="qty_detail">
                                       <button class="cart-plus" @@click="increase_detail"><i class="far fa-plus"></i></button>
                                    
                                 </div>
                                 <a class="cart-btn bd-fill__btn" href="javascript:void(0)" data-toggle="tooltip"
                                    data-placement="top" title="Add to Cart" data-bs-toggle="modal"
                                    @@click="onSelectProduct({{$id}})">
                                    <i class="fal fa-cart-arrow-down"></i>Add to Cart
                                    </a>
                              </div>
                              <div class="bd__product-details-menu-3">
                                 <ul>
                                   
                                    <li>
                                       <a href="javascript:void(0)" class="wishlist-btn cart-btn" title="Compare"
                                          data-toggle="modal" data-target="#quick_view_modal">
                                          <i class="fas fa-exchange-alt"></i>
                                          <span>Compare</span>
                                       </a>
                                    </li>
                                 </ul>
                              </div>
                              <div class="bd__social-media">
                                 <ul>
                                    <li>Share:</li>
                                    <li><a href="https://www.facebook.com/sharer/sharer.php?u={{$pageurl}}" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                                    {{-- <li><a href="#" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#" title="Linkedin"><i class="fab fa-linkedin"></i></a></li>
                                    <li><a href="#" title="Instagram"><i class="fab fa-instagram"></i></a></li> --}}
                                 </ul>
                              </div>
                              <div class="bd__safe-checkout">
                                 <h5>Description</h5>
                                 
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  
               </div>
            </div>
         </div>
      </div>
      <!-- Shop-details-area-end -->

      <!-- Related-Product start -->
      <div class="bd-related-Product__area mb-95">
         <div class="small-container container">
            <div class="col-xxl-12 col-xl-12 col-lg-12">
               <div class="row align-items-center">
                  <div class="col-xxl-12 col-xl-12 col-lg-12">
                     <div class="bd-section__title-wrapper mb-40">
                        <div class="bd-sm__section-title">
                           <h3>Related Product</h3>
                        </div>
                     </div>
                  </div>
                  {{-- <div class="col-xxl-8 col-xl-7 col-lg-8">
                     <div class="bd-trending__tab-wrapper mb-40 p-relative">
                        <div class="bd-tending-nav">
                           <nav>
                              <div class="nav nav-tabs" id="nav-tab-item" role="tablist">
                                 <button class="nav-link active" id="nav-tab-1-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-tab-1" type="button" role="tab" aria-controls="nav-tab-1"
                                    aria-selected="true">View All</button>
                                 <button class="nav-link" id="nav-tab-2-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-tab-2" type="button" role="tab" aria-controls="nav-tab-2"
                                    aria-selected="false">New Arrival</button>
                                 <button class="nav-link" id="nav-tab-3-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-tab-3" type="button" role="tab" aria-controls="nav-tab-3"
                                    aria-selected="false">Best Sale</button>
                                 <button class="nav-link" id="nav-tab-4-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-tab-4" type="button" role="tab" aria-controls="nav-tab-4"
                                    aria-selected="false">Featured</button>
                              </div>
                           </nav>
                        </div>
                        <!-- If we need navigation buttons -->
                        <div class="bd-trending__navigation">
                           <button class="trending-button-prev"><i class="fa-regular fa-angle-left"></i></button>
                           <button class="trending-button-next"><i class="fa-regular fa-angle-right"></i></button>
                        </div>
                     </div>
                  </div> --}}
               </div>
               {{-- aa --}}
               <div class="row">
                  <div class="col-12">
                     <div class="tab-content" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="nav-trending-tab-1" role="tabpanel"
                           aria-labelledby="nav-trending-tab-1-tab">
                           <div class="bd-trending__item-wrapper mb-20">
                              <div class="row">

                                 {{--  --}}
                                 @foreach($relatedarticles as $item)
                                 @php
                                    // dd($item);
                                    $item_link = url_builder('route.front', ['product',$item['id']]);
                                    $item_unit = $item['unittitle'];
                                    $imginfo = json_decode($item['imginfo']);
                                    $img = asset('public/template/img/trending/product/product-01.png');
                                    if (!empty((array)$imginfo) && !empty($imginfo[0]->file_name)) {
                                          $img = $globaldata['filepath'] . $imginfo[0]->file_name; //$imginfo[0]->filepath;
                                    }
         
                                    // dd($imginfo);
                                 @endphp
                                 <div class="col-xxl-3 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                    <div class="bd-trending__item text-center mb-30">
                                       <div class="bd-trending__product-thumb">
                                          <a href="javascript:void(0)"  style="text-align: center" @@click="onSelectProductRelated({{$item['id']}})">
                                             {{-- <img
                                                src="{{ asset('public/template/img/trending/product/product-01.png')}}"
                                                alt="product-img"> --}}
                                                <div style="width: 100% ; height:200px">
                                                <img style="height: 100%; width: 100%; object-fit: contain;" src="{{ $img }}" alt="product-img" />
                                                </div>
                                          </a>
                                          
                                          <div class="bd-product__action">
                                             
                                             <a href="javascript:void(0)" @@click="onSelectProductRelated({{$item['id']}})"><i
                                                   class="fal fa-cart-arrow-down"></i>
                                             </a>
                                             <a href="" data-toggle="tooltip" data-placement="top"
                                                title="Quick Shop"><i class="fal fa-eye"></i></a>
                                             
                                          </div>
                                       </div>
                                       <div class="bd-teanding__content">
                                          <h4 class="bd-product__title">
                                             <a href="{{$item_link}}">
                                                <span>{!! $item['title'] !!}</span>
                                             </a>
                                          </h4>
                                          <div class="bd-product__price">
                                             
                                             <span class="bd-product__new-price">{{ formatmoney($item['price'], 'main', 'main', true) }}</span>
                                             <span class="bd-product__old-price">/{!!$item_unit!!}</span>
                                             
                                          </div>
                                          
                                       </div>
                                    </div>
                                 </div>
                                 @endforeach
                                 {{--  --}}
                              </div>
                           </div>
                        </div>
                        
                        
                        
                     </div>
                  </div>
               </div>
               {{-- aa --}}
               
            </div>
         </div>
      </div>
      <!-- Related-Product end -->
   </main>
   <!-- Body main wrapper end -->
@endsection
