@php
   // dd($globaldata);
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
                  <span>Register</span>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Breadcrumb-area-end -->

   <!-- Register area start  -->
   <div class="bd-register__area pt-110 pb-130">
      <div class="container small-container">
         <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
               <div class="signup-form-wrapper">
                  <div class="bd-postbox__contact">
                     {{-- <form autocomplete="off"> --}}
                        <div class="row">
                           <div class="col-xl-12">
                              <div class="bd-postbox__singel-input form-group">
                                 <label>@lang('dev.phonenumber')<span class="text-danger">*</span></label>
                                 <span class="text-danger" style="font-size: 12px" :class="phonenumber_validate ? 'd-none' : 'd-inline'">
                                    Please enter your phone number or valid format.
                                 </span>
                                 <input type="text" autocomplete="false" v-model="phonenumber">
                                 
                              </div>
                           </div>

                           <div class="col-xl-12">
                              <div class="bd-postbox__singel-input">
                                 <label>@lang('dev.realname')<span class="text-danger">*</span></label>
                                 <span class="text-danger" style="font-size: 12px" :class="realname_validate ? 'd-none' : 'd-inline'">
                                    Please enter your Real Name.
                                 </span>
                                 <input type="text" autocomplete="false" v-model="realname">
                              </div>
                           </div>

                           <div class="col-xl-6 col-xl-6 col-md-6">
                              <div class="bd-postbox__singel-input">
                                 <label>@lang('dev.password')<span class="text-danger">*</span></label>
                                 <span class="text-danger" style="font-size: 12px" :class="password_validate ? 'd-none' : 'd-inline'">
                                    Please enter your password or at least 06 characters.
                                 </span>
                                 <div class="position-relative">
                                    <input type="password" role="presentation" autocomplete="new-password" v-model="password">
                                    <span class="form-control-feedback togglepassword"><i
                                       class="fas fa-eye"></i></span>
                                 </div>
                              </div>
                           </div>
                           <div class="col-xl-6 col-xl-6 col-md-6">
                              <div class="bd-postbox__singel-input">
                                 <label>@lang('dev.repassword')<span class="text-danger">*</span></label>
                                 <span class="text-danger" style="font-size: 12px" :class="repassword_validate ? 'd-none' : 'd-inline'">
                                    Please enter re-password.
                                 </span>
                                 <div class="position-relative">
                                    <input type="password" v-model="repassword">
                                    <span class="form-control-feedback togglepassword"><i
                                       class="fas fa-eye"></i></span>
                                 </div>

                                 <p class="text-danger" style="font-size: 12px" :class="notmatch_validate ? 'd-none' : 'd-block'">
                                    Password and Re-Password is not the same.
                                 </p>

                              </div>
                           </div>

                           <div class="col-xl-12">
                              <div class="bd-postbox__singel-input">
                                 <label>@lang('dev.refferer')<span class="text-danger">*</span> (@lang('dev.enterno'))</label>
                                 <span class="text-danger" style="font-size: 12px" :class="refferer_validate ? 'd-none' : 'd-inline'">
                                    Please enter.
                                 </span>
                                 <input type="text" v-model="refferer">
                              </div>
                              
                           </div>
                           
                           <div class="col-xl-6 col-xl-6 col-md-6">
                              <div class="bd-postbox__singel-input">
                                 <label>@lang('dev.houseno')</label>
                                 <input type="text" v-model="houseno">
                              </div>
                           </div>
                           <div class="col-xl-6 col-xl-6 col-md-6">
                              <div class="bd-postbox__singel-input">
                                 <label>@lang('dev.street')</label>
                                 <input type="text" v-model="street">
                              </div>
                           </div>

                           <div class="col-xl-4 col-xl-4 col-md-4">
                              <div class="bd-postbox__singel-input">
                                 <label>@lang('dev.cityprovince')</label>
                                 <br>
                                 <select name="province" id="province" class="selectbox">
                                    <option value=""></option>
                                    {!! cmb_listing($globaldata['provinces'], [''], '', '') !!}
                                 </select>
                              </div>
                           </div>

                           <div class="col-xl-4 col-xl-4 col-md-4">
                              <div class="bd-postbox__singel-input">
                                 <label>@lang('dev.district')</label>
                                 <br>
                                 <select name="district" id="district" class="selectbox">
                                    <option value=""></option>
                                    
                                 </select>
                              </div>
                           </div>

                           <div class="col-xl-4 col-xl-4 col-md-4">
                              <div class="bd-postbox__singel-input">
                                 <label>@lang('dev.commune')</label>
                                 <br>
                                 <select name="commune" id="commune" class="selectbox">
                                    <option value=""></option>
                                    
                                 </select>
                              </div>
                           </div>


                           <div class="col-xl-12">
                              <div class="bd-postbox__singel-input">
                                 <label>@lang('dev.email')</label>
                                 <input type="email" v-model="email">
                              </div>
                           </div>



                           
                           {{-- <div class="signup-action">
                              <div class="signup-action-check">
                                 <input class="e-check-input" type="checkbox" id="sing-up">
                                 <label class="sign-check" for="sing-up"><span>Accept the terms and <a
                                          href="#">Privacy
                                          Policy</a></span></label>
                              </div>
                           </div> --}}
                           <div class="bd-sigin__action-button mb-20">
                              <button class="bd-fill__btn w-100" id="sign-in-button" @@click="signup">
                                 <span v-if="signup_btn">@lang('dev.registernow')</span>
                                 <span v-else>
                                    <div class="spinner-border text-light" role="status">
                                       <span class="visually-hidden">Loading...</span>
                                    </div>
                                 </span>
                                 
                              </button>
                           </div>

                           <div class="bd-resister__bottom-text text-center">
                              <div class="bd-acount__login-text">
                                 <span>Already have an account? <a href="{{$link_path = url_builder('route.front', ['signin'])}}">Sign in</a></span>
                              </div>
                              
                           </div>
                           
                        </div>
                     {{-- </form> --}}
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Register area end  -->
   <otp-form v-if="otpShow" @@close="otpShow=false" :on_completed_otp="completeOtp" :wrongotp="wrongotp"></otp-form>
   <signup-suc v-if="signupSucShow" @@close="signupSucShow=false" :signin_url="'{{ url_builder('route.front', ['signin']) }}'"></signup-suc>
   <signup-fail v-if="signupFailShow" @@close="signupFailShow=false"></signup-fail>
   

</main>
<!-- Body main wrapper end -->
@endsection