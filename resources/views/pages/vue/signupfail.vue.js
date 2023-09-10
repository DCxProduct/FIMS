var vueSignupFail = {
    name: "vueSignupFail",
    template: `
    <div class="modal-mask">
    <div class="modal-wrapper">
        <div class="modal-container">


                    <div class="card border-warning mb-3" style="width:400px; max-width:90%">
                        <div class="card-header bg-warning position-relative">
                            <div class="icon-box">
                                <h1 class="text-white"><i class="fas fa-info"></i></h1>
                            </div>

                            <div class="position-absolute" style="top:5px; right:10px">
                                <button type="button" class="close text-white" aria-hidden="true"  @click="$emit('close')">&times;</button>
                            </div>

                        </div>
                        <div class="card-body text-success">
                            <h5 class="card-title">Phone Number is used</h5>
                        </div>
                    </div>


        </div>
    </div>
</div>
      `
  };