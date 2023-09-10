@php
  
@endphp

@extends('layouts.app')

@section('blade_css')
    
   
@endsection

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
                  <span>Login</span>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Breadcrumb-area-end -->

   <!-- Register area start  -->
   <div class="bd-login__area pt-110 pb-130">
      <div class="container small-container">
         <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
               <div class="Login-form-wrapper">
                  <div class="bd-postbox__contact">
                     
                     @if (Session::has('loginfalse'))
                     <span class="text-danger" style="font-size: 14px">
                        Invalid username or password!
                     </span>
                     @endif
                     <form method="post" action="{{ url_builder('route.front', ['signin', 0, 'attemp']) }}">
                        @csrf
                        <div class="row">
                           <div class="col-xxl-12">
                              <div class="bd-postbox__singel-input">
                                 <input type="text" placeholder="Phone or UserName" name="username">
                              </div>
                           </div>
                           <div class="col-xxl-12">
                              <div class="bd-postbox__singel-input">
                                 <input type="text" placeholder="Password" name="password">
                              </div>
                           </div>
                           {{-- <div class="signup-action">
                              <div class="signup-action-check">
                                 <input class="e-check-input" type="checkbox" id="sing-up">
                                 <label class="sign-check" for="sing-up"><span>Remember me</span></label>
                              </div>
                           </div> --}}
                           <div class="bd-sigin__action-button mb-20">
                              <button class="bd-fill__btn w-100">Login now</button>
                           </div>
                           <div class="bd-registered__wrapper">
                              <div class="not-register">
                                 <span>Not registered?</span><span><a href="{{$link_path = url_builder('route.front', ['signup'])}}"> Sign up</a></span>
                              </div>
                              {{-- <div class="forget-password">
                                 <a href="#">Forgot password?</a>
                              </div> --}}
                           </div>
                           
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Register area end  -->
</main>
<!-- Body main wrapper start -->
@endsection