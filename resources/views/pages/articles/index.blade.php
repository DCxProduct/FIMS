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
                <div class="blog-posts">
                    @foreach ($listing_article as $item)
                        @php
                            $title = $item['title'];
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
                        <div class="single-blog-post">
                            <div class="post-featured-thumb bg-cover" style="background-image: url('{{ $img}}')"></div>
                            <div class="post-content">
                                <div class="post-cat">
                                    <a href="#">{!!$categorytitle!!}</a>
                                </div>
                                <h2><a href="{{$link_path}}">{!! html_entity_decode($title)!!}</a></h2>
                                <div class="post-meta">
                                    {{-- <span><i class="fal fa-comments"></i>{{$categorytitle}}</span> --}}
                                    <span><i class="fal fa-calendar-alt"></i>{{$post_date}}</span>
                                </div>
                                <p>{!! html_entity_decode($item_description)!!}</p>
                                <div class="d-flex justify-content-between align-items-center mt-30">
                                    <div class="author-info">
                                        <div class="author-img" style="background-image: url('assets/img/blog/author_img.jpg')"></div>
                                        <h5><a href="#">{{$author}}</a></h5>
                                    </div>
                                    <div class="post-link">
                                        <a href="{{$link_path}}"><i class="fal fa-arrow-right"></i> Read More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                </div>
                
            </div>
            
        </div>
    </div>
</section>
@endsection