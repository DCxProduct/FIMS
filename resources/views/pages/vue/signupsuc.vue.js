var vueSignupSuc = {
    name: "vueSignupSuc",
    props: {
        signin_url: {type: String, default:''}
    },
    methods: {
        gotosignin(){
            if (this.signin_url != "") {
                  location.href = this.signin_url;
            }
        },
    },
    template: `
    <div class="modal-mask">
    <div class="modal-wrapper">
        <div class="modal-container">


                    <div class="card border-success mb-3" style="width:400px; max-width:90%">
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
                                <button class="btn btn-success" data-dismiss="modal" @click="gotosignin"><span>Sign In</span></button>
                            </div>

                        </div>
                    </div>


        </div>
    </div>
</div>
      `
  };


  