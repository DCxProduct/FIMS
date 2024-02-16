@php
    // dd($apidata);
    $current_lang = current_lang();
    $title = $apidata['main']['title'];
    $post_date = timestamp_to_onlydate($apidata['post_date'] ?? date('d-m-Y H:i'));
    $author = $apidata['main']['fullname'];
    $categorytitle = $apidata['main']['categorytitle'];
    $translate_field = json_decode($apidata['main']['translate']);

    $extra = json_decode($apidata['main']['extra']);
   

    $extra_fields = json_decode($apidata['main']['extra_fields']??'', true);
    usort($extra_fields, function ($item1, $item2) {
        return $item1['extraordering'] <=> $item2['extraordering'];
    });

    $imginfo = json_decode($apidata['main']['imginfo']);
    
    $img = asset('public/template/img/blog/p4.jpg');
    if (!empty($imginfo[0]->file_name)) {
        // $img = $imginfo[0]->filepath;
        $img = $globaldata['filepath'] . $imginfo[0]->file_name; //$imginfo[0]->filepath;
    }
    
    $article_medias = $apidata['$article_medias'];
    if(!empty($article_medias)){
        $media_0 = $article_medias[0];
        $img = $globaldata['filepath'] . $media_0['file_name']; //$imginfo[0]->filepath;
    }
    $index_subarticle = 0;

    $sub_articles = $apidata['sub_articles'];

    $font_title = 'display-6 ';
    if($current_lang[0]=='km') $font_title='muol muol_sizetitle';
@endphp

@extends('layouts.app')
@section('content')
<!-- About Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <img class="img-fluid" src="{{ $img }}" alt="">

                {{-- Section --}}
                <div class="container-cards">
                    <div style="display: flex; flex-wrap: wrap; justify-content:center">
                        @foreach ($extra_fields as $subitem)
                            @php
                                
                                $sub_title = $subitem['extratitle'][$current_lang[0]];
                                $sub_value = $subitem['extravalue'][$current_lang[0]];
                                $sub_extratype = $subitem['extratype']??'';
                                $sub_image = '';
                                if (!empty($subitem['extrafile'][$current_lang[0]])) {
                                    $filename = $subitem['extrafile'][$current_lang[0]];
                                    $fileextension = fileextension ($filename);
                                    if($fileextension=='pdf' || $fileextension='docx' || $fileextension='xlsx'){
                                        $sub_image = $globaldata['filepath'] . $filename;
                                    }
                                    
                                }
                            @endphp
                        @if(($sub_extratype=='section' || $sub_extratype=='blog') && !empty($sub_value))
                        <div class="fims-wrapper">
                            <div class="fims-card">
                              <a href="{{$sub_value}}" target="_blank">
                                <img src="{{ $sub_image }}" alt="" />
                                <h5>{!! html_entity_decode($sub_title)!!}</h5>
                              </a>
                            </div>
                          </div>
                        @endif
                        @endforeach
                    </div>
                </div>
                {{-- end section --}}
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="h-100">
                    <h1 class="{{$font_title}}">{!! $title !!}</h1>
                    <p>{!! html_entity_decode($translate_field->description ?? '') !!}</p>
                    @if(!empty($extra->externalurl))
                    <a class="btn btn-primary py-3 px-4" href="{{$extra->externalurl??'#'}}" target="_blank">@lang('dev.readmore')</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="row g-5" style="margin-top: 10px">
            @foreach ($extra_fields as $subitem)
                @php
                    
                    $sub_title = $subitem['extratitle'][$current_lang[0]];
                    $sub_value = $subitem['extravalue'][$current_lang[0]];
                    $sub_extratype = $subitem['extratype']??'';
                    $sub_file = '';
                    $is_download= false;
                    $sub_image = '';
                    $fileextension = '';
                    if (!empty($subitem['extrafile'][$current_lang[0]])) {
                        $filename = $subitem['extrafile'][$current_lang[0]];
                        $fileextension = fileextension ($filename);
                        
                        if($fileextension=='pdf' || $fileextension=='docx' || $fileextension=='xlsx'){
                            $is_download = true;
                            $sub_file = $globaldata['filepath'] . $filename;
                        }
                        else{
                            $sub_file =  $filename;
                        }
                        
                    }
                @endphp
            @if($sub_extratype=='extra' || $sub_extratype=='download')
               <div class="col-md-12 col-sm-12">
                   <div class="info-icon-item">
                       <h3>{!!html_entity_decode(html_entity_decode($sub_title))!!}</h3>
                       <p>{!! $sub_value !!}</p>
                       
                        <p>
                            
                                <div style="display: flex; flex-direction:row; justify-content:flex-end">
                                
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-download" viewBox="0 0 16 16">
                                            <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                            <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                        </svg>
                                    </div>
                                    <div>&nbsp;&nbsp;</div>
                                    <div>
                                        @if($is_download)
                                        <a href="{{$sub_file}}" download>
                                            @lang('dev.download')
                                        </a>
                                        @else
                                        <a href="{{$sub_file}}">
                                            @lang('dev.download')
                                        </a>
                                        @endif
                                    </div>
                                </div>  
                        </p>
                       
                   </div>
               </div>
            @endif
            @endforeach

            {{-- sub article --}}
            @foreach ($sub_articles as $item)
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
                            $link_path = url_builder('route.front', ['article',$item['id']]);
                            $imginfo = json_decode($item['imginfo']);
                            $doc = '';
                            if(!empty($imginfo[0]->filepath)){
                                $doc = $imginfo[0]->filepath;
                            }

                            $att_ele = json_decode($item['att_ele'], true);
                            $subform = json_decode($item['subform']??'[]', true);

                            $subextra_fields = json_decode($item['extra_fields']??'[]', true);
                            

                @endphp
                <div class="col-md-12 col-sm-12">
                    <div class="info-icon-item">
                        <h3>{!!$title!!}</h3>
                        <p>{!! html_entity_decode(html_entity_decode($item_description)) !!}</p>
                        <p>
                            <ul class="list-inline">
                                @foreach ($subform as $subitem)
                                    @php
                                
                                        $sub_title = $subitem['extratitle'][$current_lang[0]];
                                        $sub_uuid = $subitem['extrauuid']??'';
                                        $sub_value = $att_ele[$sub_uuid]??'';
                                    @endphp
                                    <li class="list-inline-item">
                                    {!!$sub_title!!}: <span class="text-primary">{!!$sub_value!!}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </p>
                        <p>
                            
                                <div style="display: flex; flex-direction:row; justify-content:flex-end">
                                    @foreach ($subextra_fields as $subitem)
                                        @php
                                            
                                            $sub_title = $subitem['extratitle'][$current_lang[0]];
                                            $sub_value = $subitem['extravalue'][$current_lang[0]];
                                            $sub_extratype = $subitem['extratype']??'';
                                            $sub_file = '';
                                            $is_download= false;
                                            $sub_image = '';
                                            $fileextension = '';
                                            if (!empty($subitem['extrafile'][$current_lang[0]])) {
                                                $filename = $subitem['extrafile'][$current_lang[0]];
                                                $fileextension = fileextension ($filename);
                                                
                                                if($fileextension=='pdf' || $fileextension=='docx' || $fileextension=='xlsx'){
                                                    $is_download = true;
                                                    $sub_file = $globaldata['filepath'] . $filename;
                                                }
                                                else{
                                                    $sub_file =  $filename;
                                                }
                                                
                                            }
                                        @endphp
                                        <div class="ps-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-download" viewBox="0 0 16 16">
                                                <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                                <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                            </svg>
                                        </div>
                                        <div>&nbsp;&nbsp;</div>
                                        <div>
                                            @if($is_download)
                                            <a href="{{$sub_file}}" download>
                                                @lang('dev.download') - {!!$sub_title!!}
                                            </a>
                                            @else
                                            <a href="{{$sub_file}}">
                                                @lang('dev.download') - {!!$sub_title!!}
                                            </a>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>  
                        </p>
                        
                    </div>
                </div>
            @endforeach

               {{-- <div class="col-md-6 col-sm-6">
                   <div class="info-icon-item">
                       <img src="{{ asset('public/template/img/icons/settings.svg')}}" alt="">
                       <h3>Quick Support</h3>
                       <p>Our great team of more than 1400 software experts.</p>
                   </div>
               </div> --}}
           </div>

    </div>
</div>
<!-- About End -->
@endsection
