@php
//    dd($apidata);
   $current_lang = current_lang();
  
@endphp

@extends('layouts.app')

@section('blade_css')
    
    
@endsection

@section('content')
{{--  --}}
<div class="container-xxl py-5 my-5" style="background-color: #06688f; border-radius: 25px;">
    <div class="container py-5">
        <h2 class="muol" style="color: #ffffff">ប្រព័ន្ធគ្រប់គ្រងព័ត៌មានជលផល</h2>
        <h1 style="color: #ffffff">Fisheries Information Management System (FIMS)</h1>
        <!-- bn -->
        <form method="GET" action="{{url_builder('route.front', ['search'])}}">
        <div class="container-cards" style="margin-top: 20px;">
          <div class="search">
            <input type="text" name="text" class="searchTerm" placeholder="Search...">
            <button type="submit" class="searchButton">
              <i class="fa fa-search"></i>
           </button>
         </div>
        </div>
        </form>
       
        
        <!-- bn -->
         <div class="container-cards">
          <div style="display: flex; flex-wrap: wrap; justify-content:center">
  
            @foreach ($apidata['services'] as $itemofrecord)
              @php
                  $service_title = $itemofrecord['title'];
                  
                  if(!empty($itemofrecord['subtitle'])){
                    $service_title = $itemofrecord['subtitle'];
                  }
                  $service_translate = json_decode($itemofrecord['translate']) ;
                  $service_sd = $service_translate->shortdescription??'';

                  $service_imginfo = json_decode($itemofrecord['imginfo']);
                  $service_img = asset('public/template/images/OfficialStatistics.png');
                  if (!empty($service_imginfo[0]->file_name)) {
                      $service_img = $globaldata['filepath'] . $service_imginfo[0]->file_name;
                  }
              
              @endphp  
                        
              {{-- <div class="fims-wrapper">
                <div class="fims-card">
                  <img src="{{ $service_img }}" alt="" />
                  <h3>Fishery Official Statistics</h3>
                  <button> <a href="{{url_builder('route.front', ['article',$itemofrecord['id']])}}">Read more</a></button>
                </div>
              </div> --}}

              <div class="fims-wrapper">
                <div class="fims-card">
                  <a href="{{url_builder('route.front', ['article',$itemofrecord['id']])}}">
                    <img src="{{ $service_img }}" alt="" />
                    <h5>{!! $service_title !!}</h5>
                  </a>
                </div>
              </div>

            @endforeach
  
  
  
        </div>
  
           <div class="for-h2">
            <h3 class="muol" style="color: #ffffff">ទិន្នន័យជលផល - Fisheries Data Portal</h3>
  
           </div>
             
      </div>
    </div>
</div>
{{--  --}}

@endsection
