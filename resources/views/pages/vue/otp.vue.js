var vueOtpForm = {
    name: "vueOtpForm",
    props: {
        on_completed_otp: {
            type: Function,
            required: true
        },
        wrongotp: {type: Boolean, default:false}
    },
    data() {
      return {
         otp1 : '',
         otp2 : '',
         otp3 : '',
         otp4 : '',
         otp5 : '',
         otp6 : '',
      };
    },
    methods: {
        isNum(val){
            if (typeof val === "string") {
                  return !isNaN(val);
            }
        },

        verify(){
            const code = this.otp1
                  + this.otp2
                  + this.otp3
                  + this.otp4
                  + this.otp5
                  + this.otp6
              if(code.length==6){
                this.on_completed_otp(code);
              }
              else{
                this.otp1 = '';
                this.otp2 = '';
                this.otp3 = '';
                this.otp4 = '';
                this.otp5 = '';
                this.otp6 = '';
                $('#1').focus();
              }
             
        },

        next (event){
            event.preventDefault();
            const targetId = event.currentTarget.id;
            const targetVal = event.key;
            var keycode = event.keyCode ? event.keyCode : event.charCode;
            if (keycode!=8 && this.isNum(targetVal)) {
              window.$('#' + targetId).val('').val(targetVal);
              let next = parseInt(targetId) + 1;
              if (next <= 6) {
                window.$('#' + next).val('').focus();
              }
              if (next == 7) {
                  this.verify();
              }
            }
            else if(keycode!=8 && !this.isNum(targetVal)){
              window.$('#' + targetId).val('');
              let next = parseInt(targetId) + 1;
             
             if (next <= 6) {
              window.$('#' + next).val('');
             }
            }
            else {
              if (keycode == 8){
                window.$('#' + targetId).val('');
                let pre = parseInt(targetId) - 1;
                if (pre >=1) {
                  window.$('#' + pre).select();
                //   window.$('#' + pre).val('').focus();
                }
              }
              else{
                window.$('#' + targetId).val('').focus();
                
              }
          
            }
            //const targetId = event.currentTarget.id;
            // returns 'foo'
        },


    },
    mounted() {
      $('#1').focus();
    },
    template: `
    <div class="modal-mask">
        <div class="modal-wrapper">
            <div class="modal-container">
                    
                    


                <div class="container height-100 d-flex justify-content-center align-items-center">
                    
                        <div class="card p-2 text-center" style="width:400px; max-width:90%">
                            <h6>Please enter the one time password <br> to verify your account</h6>
                            <div> <span>A code has been sent to</span> <small>*******9897</small> </div>
                            <div id="otp" class="inputs d-flex flex-row justify-content-center mt-2"> 
                                <input class="m-2 text-center form-control rounded" type="text" v-model="otp1" id="1" @keyup="next($event)" maxlength="1" /> 
                                <input class="m-2 text-center form-control rounded" type="text" v-model="otp2" id="2" @keyup="next($event)" maxlength="1" /> 
                                <input class="m-2 text-center form-control rounded" type="text" v-model="otp3" id="3" @keyup="next($event)" maxlength="1" /> 
                                <input class="m-2 text-center form-control rounded" type="text" v-model="otp4" id="4" @keyup="next($event)" maxlength="1" />
                                <input class="m-2 text-center form-control rounded" type="text" v-model="otp5" id="5" @keyup="next($event)" maxlength="1" /> 
                                <input class="m-2 text-center form-control rounded" type="text" v-model="otp6" id="6" @keyup="next($event)" maxlength="1" /> 
                            </div>
                            <div v-if="wrongotp">
                              <span class="text-danger" style="font-size: 12px">
                                Wrong OTP!
                              </span>
                            </div>
                            <div class="mt-4"> <button class="btn btn-danger px-4 validate" @click="$emit('close')">Close</button> </div>
                        </div>
                    
                </div>





            </div>
        </div>
    </div>
      `
  };