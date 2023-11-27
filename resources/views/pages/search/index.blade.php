@php
    $current_lang = current_lang();
    $listing_article = $apidata['listing_article'];
    $listing_article = $listing_article['data']??[];
@endphp
@extends('layouts.app')
@section('content')

<section class="blog-wrapper news-wrapper section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-3">
                <div class="container-cards" style="margin-top: 10px;">

                    <form method="GET" action="{{url_builder('route.front', ['search'])}}">
                        
                            <div class="form-group mb-3">
                                <label for="txt">Search</label>
                                <input type="text" class="form-control input-sm" name="text" id="text"
                                    value="{{ request()->get('text') ?? '' }}">
                            </div>

                            <label for="txt">Year</label>
                            <div class="input-group mb-3">
                                
                                <input type="text" class="form-control" placeholder="From" aria-label="From">
                                <span class="input-group-text">-</span>
                                <input type="text" class="form-control" placeholder="To" aria-label="To">
                            </div>

                              <button type="submit" class="btn btn-primary">Search</button>
                        
                    </form>
                </div>
            </div>
            <div class="col-12 col-lg-9">
               

                {{--  --}}
                <div class="container-cards">
                    <div style="display: flex; flex-wrap: wrap; justify-content:center">
            
                    @foreach ($listing_article as $item)
                        
                    @php
                                // dd($item);
                                $title = $item['title'];
                                if(!empty($item['subtitle'])){
                                    $title = $item['subtitle'];
                                }
                                $post_date = timestamp_to_onlydate($item['post_date'] ?? date('d-m-Y H:i'));
                                $author = $item['fullname'];
                                $categorytitle = $item['categorytitle'];
                                $item_newevent_translate = json_decode($item['translate']) ;
                                $item_description = $item_newevent_translate->description??'';
                                $item_description = substr($item_newevent_translate->description??'', 0, 500);
                                $link_path = url_builder('route.front', ['article',$item['id']]);
                                $imginfo = json_decode($item['imginfo']);
                                
                                
                        // 
                        
                    @endphp
                    <div class="col-md-12 col-sm-12">
                        <div class="info-icon-item">
                            <h3>{!!$title!!}</h3>
                            <p>{!! html_entity_decode(html_entity_decode($item_description)) !!}</p>
                            <p style="text-align: right">
                                <a href="{{$link_path}}" >@lang('dev.readmore')</a>
                                
                            </p>
                           
                            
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