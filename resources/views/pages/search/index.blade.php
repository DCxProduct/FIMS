@php
    $current_lang = current_lang();
    $listing_article = $apidata['listing_article'];
    $listing_article = $listing_article['data']??[];
    $category_list = $apidata['category_list']??[];
    $cat_tree = $apidata['cat_tree']??[];
    // dd($category_list);

    $categories = request()->get('categories');
    $select = isset($categories) ? $categories : [];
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

                            <div class="mb-3">
                                {{--  --}}
                                <div class="accordion" id="accordionExample">
                                    <div class="accordion-item">
                                      <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                          Category
                                        </button>
                                      </h2>
                                      <div id="collapseOne" class="accordion-collapse collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            {{-- @foreach ($category_list as $id => $label)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="{{$id}}" name="categories[]">
                                                <label class="form-check-label" for="flexCheckDefault">
                                                  {!!$label!!}
                                                </label>
                                              </div>
                                            @endforeach --}}
                                            {!! CategoryCheckboxTree($cat_tree, '', 'categories[]', $select) !!}
                                        </div>
                                      </div>
                                    </div>
                                    {{-- <div class="accordion-item">
                                      <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                          Accordion Item #2
                                        </button>
                                      </h2>
                                      <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                          <strong>This is the second item's accordion body.</strong> It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
                                        </div>
                                      </div>
                                    </div>
                                    <div class="accordion-item">
                                      <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                          Accordion Item #3
                                        </button>
                                      </h2>
                                      <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                          <strong>This is the third item's accordion body.</strong> It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
                                        </div>
                                      </div>
                                    </div> --}}
                                  </div>
                                {{--  --}}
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