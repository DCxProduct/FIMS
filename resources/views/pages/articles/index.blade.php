@php
    $main_category = $apidata['main'];
    $listing_article = $apidata['listing_article'];
    // dd($listing_article);
@endphp
@extends('layouts.app')
@section('content')

<section class="blog-wrapper news-wrapper section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-12">
               

                {{--  --}}
                <div class="container-cards">
                    <div style="display: flex; flex-wrap: wrap; justify-content:center">
            
                        @foreach ($listing_article as $item)
                        @php
                            $title = $item['title'];
                            if(!empty($item['subtitle'])){
                                $title = $item['subtitle'];
                            }
                            $post_date = timestamp_to_onlydate($item['post_date'] ?? date('d-m-Y H:i'));
                            $author = $item['fullname'];
                            $categorytitle = $item['categorytitle'];
                            $item_newevent_translate = json_decode($item['translate']) ;
                            $item_description = $item_newevent_translate->shortdescription??'';
                            $link_path = url_builder('route.front', ['article',$item['id']]);
                            $imginfo = json_decode($item['imginfo']);
                            $img = asset('public/template/img/blog/p1.jpg');
                            if(!empty($imginfo[0]->filepath)){
                                $img = $imginfo[0]->filepath;
                            }
                            
                        @endphp
          
                        <div class="fims-wrapper">
                          <div class="fims-card">
                            <a href="{{$link_path}}">
                              <img src="{{ $img }}" alt="" />
                              <h5>{!! html_entity_decode($title)!!}</h5>
                            </a>
                          </div>
                        </div>
          
                      @endforeach
            
            
            
                  </div>
                {{--  --}}
                
            </div>
            
        </div>
    </div>
</section>
@endsection