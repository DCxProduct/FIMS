@php
    $current_lang = current_lang();
    $listing_article = $apidata['listing_article'];
    $listing_article = $listing_article['data']??[];
    $category_list = $apidata['category_list']??[];
    $cat_tree = $apidata['cat_tree']??[];
    // dd($apidata);
    

    $categories = request()->get('categories');
    $select = isset($categories) ? $categories : [];

    $years = $apidata['year']??[];
    $select_years = null!==request()->get('years') ? request()->get('years') : [];

    $series = $apidata['series']??[];
    $select_series = null!==request()->get('series') ? request()->get('series') : [];

    $publisher = $apidata['publisher']??[];
    $select_publisher = null!==request()->get('publisher') ? request()->get('publisher') : [];

    $type = $apidata['type']??[];
    $select_type = null!==request()->get('type') ? request()->get('type') : [];

    $keyword = $apidata['keyword']??[];
    $select_keyword = null!==request()->get('keyword') ? request()->get('keyword') : [];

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
                                <label for="txt">@lang('dev.search')</label>
                                <input type="text" class="form-control input-sm" name="text" id="text"
                                    value="{{ request()->get('text') ?? '' }}">
                            </div>

                            {{-- <label for="txt">Year</label>
                            <div class="input-group mb-3">
                                
                                <input type="text" class="form-control" placeholder="From" aria-label="From">
                                <span class="input-group-text">-</span>
                                <input type="text" class="form-control" placeholder="To" aria-label="To">
                            </div> --}}

                            <div class="mb-3">
                              {{--  --}}
                              <div class="accordion" id="accordionExample">
                                  <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                      <button class="accordion-button {{null!==request()->get('years')?'':'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseYear" aria-expanded="{{null!==request()->get('years')?'true':'false'}}" aria-controls="collapseOne">
                                        @lang('dev.year')
                                      </button>
                                    </h2>
                                    <div id="collapseYear" class="accordion-collapse collapse collapse {{null!==request()->get('years')?'show':''}}" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          {!!check_list('years[]', $years, $select_years, '')!!}
                                      </div>
                                    </div>
                                  </div>
                                  
                                </div>
                              {{--  --}}
                          </div>

                            <div class="mb-3">
                                {{--  --}}
                                <div class="accordion" id="accordionExample">
                                    <div class="accordion-item">
                                      <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button {{null!==request()->get('categories')?'':'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="{{null!==request()->get('categories')?'true':'false'}}" aria-controls="collapseOne">
                                          @lang('dev.category')
                                        </button>
                                      </h2>
                                      <div id="collapseOne" class="accordion-collapse collapse collapse {{null!==request()->get('categories')?'show':''}}" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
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

                            <div class="mb-3">
                              {{--  --}}
                              <div class="accordion" id="accordionExample">
                                  <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                      <button class="accordion-button {{null!==request()->get('series')?'':'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne1" aria-expanded="{{null!==request()->get('series')?'true':'false'}}" aria-controls="collapseOne">
                                        @lang('dev.series')
                                      </button>
                                    </h2>
                                    <div id="collapseOne1" class="accordion-collapse collapse collapse {{null!==request()->get('series')?'show':''}}" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          {{-- {!! CategoryCheckboxTree($series, '', 'series[]', $select_series) !!} --}}
                                          {!!check_list('series[]', $series, $select_series, '')!!}
                                      </div>
                                    </div>
                                  </div>
                                  
                                </div>
                              {{--  --}}
                          </div>

                          <div class="mb-3">
                            {{--  --}}
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button {{null!==request()->get('publisher')?'':'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne2" aria-expanded="{{null!==request()->get('publisher')?'true':'false'}}" aria-controls="collapseOne">
                                      @lang('dev.publisher')
                                    </button>
                                  </h2>
                                  <div id="collapseOne2" class="accordion-collapse collapse collapse {{null!==request()->get('publisher')?'show':''}}" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        {!!check_list('publisher[]', $publisher, $select_publisher, '')!!}
                                    </div>
                                  </div>
                                </div>
                                
                              </div>
                            {{--  --}}
                        </div>

                        <div class="mb-3">
                          {{--  --}}
                          <div class="accordion" id="accordionExample">
                              <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                  <button class="accordion-button {{null!==request()->get('type')?'':'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne3" aria-expanded="{{null!==request()->get('type')?'true':'false'}}" aria-controls="collapseOne">
                                    @lang('dev.type')
                                  </button>
                                </h2>
                                <div id="collapseOne3" class="accordion-collapse collapse collapse {{null!==request()->get('type')?'show':''}}" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                  <div class="accordion-body">
                                      {!!check_list('type[]', $type, $select_type, '')!!}
                                  </div>
                                </div>
                              </div>
                              
                            </div>
                          {{--  --}}
                      </div>

                    <div class="mb-3">
                      {{--  --}}
                      <div class="accordion" id="accordionExample">
                          <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                              <button class="accordion-button {{null!==request()->get('keyword')?'':'collapsed'}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne4" aria-expanded="{{null!==request()->get('keyword')?'true':'false'}}" aria-controls="collapseOne">
                                @lang('dev.keyword')
                              </button>
                            </h2>
                            <div id="collapseOne4" class="accordion-collapse collapse collapse {{null!==request()->get('keyword')?'show':''}}" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                                  {!!check_list('keyword[]', $keyword, $select_keyword, '')!!}
                              </div>
                            </div>
                          </div>
                          
                        </div>
                      {{--  --}}
                  </div>
                  <div class="d-flex justify-content-evenly">
                    <button type="submit" class="btn btn-primary">@lang('dev.search')</button>
                              <a class="btn btn-light" href="{{url_builder('route.front', ['search'])}}">@lang('dev.reset')</a>
                  </div>
                              
                        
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
                                // if(!empty($item['subtitle'])){
                                //     $title = $item['subtitle'];
                                // }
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