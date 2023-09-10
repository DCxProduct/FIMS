var vueConfirmOrderForm = {
    name: "vueConfirmOrderForm",
    props: {
        proceedorder: {
            type: Function,
            required: true
        },
        btnproceedorder: {type: Boolean, default:true},
        ordersucessshow: {type: Boolean, default:false}
    },
    data(){
        return {
            initdata,
            dl_phonenumber: initdata.customer_phone,
            dl_realname: initdata.customer_name,
            dl_address: initdata.customer_address,
            dl_phonenumber_validate: true,
            dl_realname_validate: true,
            dl_address_validate: true,
            btnProceed : this.btnproceedorder,
        }
    },
    watch: {
        btnproceedorder(newVal, oldVal) { 
            this.btnProceed= newVal;
          }
      },
    methods: {
        confirmorder(){
            this.dl_phonenumber_validate = true;
            this.dl_realname_validate = true;
            this.dl_address_validate = true;
            let validation = true;

            if (this.dl_phonenumber == "" || this.dl_phonenumber == null) {
                this.dl_phonenumber_validate = false;
                validation = false;
            }

            if (this.dl_realname == "" || this.dl_realname == null) {
                this.dl_realname_validate = false;
                validation = false;
            }

            if (this.dl_address == "" || this.dl_address == null) {
                this.dl_address_validate = false;
                validation = false;
            }
            if (validation && this.btnproceedorder) {
                this.btnProceed = false;
                this.dl_phonenumber_validate= true;
                this.dl_realname_validate = true;
                this.dl_address_validate = true;
                this.proceedorder(this.dl_phonenumber, this.dl_realname, this.dl_address);
            }


            
        }
    },

    mounted() {
        const deliveryinfo = localStorage.getItem("deliveryinfo");
        if (deliveryinfo != null && deliveryinfo != "") {
            const delivery = JSON.parse(deliveryinfo);
            this.dl_phonenumber = delivery.phonenumber;
            this.dl_realname = delivery.realname;
            this.dl_address = delivery.address;
        }
    },
    
    template: `
    <div class="modal-mask">
    <div class="modal-wrapper">
        <div class="modal-container">

        
        
                    <div v-if="ordersucessshow" class="card border-success mb-3" style="width:400px; max-width:90%">
                        <div class="card-header bg-success position-relative">
                            <div class="icon-box">
                                <h1 class="text-white"><i class="fas fa-check-circle"></i></h1>
                            </div>

                            <div class="position-absolute" style="top:5px; right:10px">
                                <button type="button" class="close text-white" aria-hidden="true"  @click="$emit('close')">&times;</button>
                            </div>

                        </div>
                        <div class="card-body text-success">
                            <h5 class="card-title">Success card title</h5>
                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>

                            <div class="text-center">
                                <button class="btn btn-light" data-dismiss="modal" @click="$emit('close')"><span>Close</span></button>
                            </div>

                        </div>
                    </div>
                    <!------- -->
                    <div v-else class="card border-success mb-3" style="width:500px; max-width:90%">
                        <div class="card-header bg-success position-relative">
                            <div class="icon-box text-white">
                                Make Order
                            </div>

                            <div class="position-absolute" style="top:5px; right:10px">
                                <button type="button" class="close text-white" aria-hidden="true"  @click="$emit('close')">&times;</button>
                            </div>

                        </div>
                        <div class="card-body" style="text-align:left">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="bd-postbox__singel-input form-group">
                                        <label>Phone Number<span class="text-danger">*</span></label>
                                        <span class="text-danger" style="font-size: 12px" :class="dl_phonenumber_validate ? 'd-none' : 'd-inline'">
                                            Please enter your phone number.
                                        </span>
                                        <input type="text" placeholder="Your Phone" v-model="dl_phonenumber">
                                        
                                    </div>
                                </div>

                                <div class="col-xl-12">
                                    <div class="bd-postbox__singel-input form-group">
                                        <label>Real Name<span class="text-danger">*</span></label>
                                        <span class="text-danger" style="font-size: 12px" :class="dl_realname_validate ? 'd-none' : 'd-inline'">
                                            Please enter your real name.
                                        </span>
                                        <input type="text" placeholder="Your Rean Name" v-model="dl_realname">
                                        
                                    </div>
                                </div>


                                <div class="col-xl-12">
                                    <div class="bd-postbox__singel-input form-group">
                                        <label>Address<span class="text-danger">*</span></label>
                                        <span class="text-danger" style="font-size: 12px" :class="dl_address_validate ? 'd-none' : 'd-inline'">
                                            Please enter your address.
                                        </span>
                                        <input type="text" placeholder="Your Address"  v-model="dl_address">
                                        
                                    </div>
                                </div>

                                <div class="col-xl-12" style="text-align: center">
                                <button class="bd-unfill__btn w-100" @click="confirmorder">
                                    
                                    <span v-if="btnProceed">Confirm Order</span>
                                    <span v-else>
                                        <div class="spinner-border text-light" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </span>
                                 
                                 </button>
                                </div>

                            </div>

                        </div>
                    </div>


        </div>
    </div>
</div>
      `
  };


  