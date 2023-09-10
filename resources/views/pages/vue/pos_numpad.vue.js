var PosNumPad = {
  name: "PosNumPad",
  props: {
    initnum: {
      typeof: Number,
      required: true,
    },
    options: {
      typeof: Object,
      required: true
    },
    onclose: Function,
    index: {
      default: 0,
      type: Number
    },
  },
  data() {
    return {
      initWorking: true,
      equation: '',
    };
  },
  methods: {
    keypress(buttonText) {

      if (buttonText == "c") {
        this.equation = '0';
      } else if (buttonText == "delete") {
        this.equation = this.equation.toString().substring(0, this.equation.length - 1);
        if (this.equation == "") {
          this.equation = '0';
        }
      } else if (buttonText == "✓") {
        console.log('close');
      } else if (buttonText == ".") {
        if (parseFloat(this.equation) == 0) {
          this.equation = this.equation + buttonText;
        } else {
          if (!this.equation.includes(".")) this.equation = this.equation + buttonText;
        }
      } else {
        if (this.initWorking) {
          this.equation = buttonText
        }
        else if (parseFloat(this.equation) == 0 && !this.equation.includes(".")) {
          this.equation = buttonText
        }
        else {
          this.equation = this.equation + buttonText;
        }
      }
      this.initWorking = false;
    },
    close() {
      this.onclose(this.index, this.equation, this.options);
    },
  },
  mounted() {
    this.equation = this.initnum.toString();
  },
  template: `
    
  <div class="modal-mask">
  <div class="modal-wrapper">
      <div class="modal-container">

          <div class="numpad-container">
          <!-- close button -->
          <!-- <div @click="$emit('close')" class="modal-close-button">
              <fas icon="times"></fas>
          </div> -->

          <!-- content -->
          <div
            style="font-size:22px; font-weight: bold; text-align:right; color: lightslategray"
          >
            {{ equation }}
          </div>
          <div class="modal-bar">
            <div style="display:flex"></div>
            <div class="row-key">
              <div class="button-key" style="background-color:red" @click="keypress('c')">
                <div class="key-container">
                    C
                </div>
              </div>

              <div
                class="button-key"
                style="background-color: lightslategray"
                @click="keypress('delete')"
              >
                <div class="key-container">⌫</div>
              </div>

              <div
                class="button-key"
                style="background-color: lightslategray"
                @click="close"
              >
                <div class="key-container">✓</div>
              </div>

             
              
            </div>

            <div class="row-key">
              <div class="button-key" style="background-color: grey" @click="keypress('1')">
                <div class="key-container">1</div>
              </div>

              <div class="button-key" style="background-color: grey" @click="keypress('2')">
                <div class="key-container">2</div>
              </div>

              <div class="button-key" style="background-color: grey" @click="keypress('3')">
                <div class="key-container">3</div>
              </div>
            </div>

            <div class="row-key">
              <div class="button-key" style="background-color: grey" @click="keypress('4')">
                <div class="key-container">4</div>
              </div>

              <div class="button-key" style="background-color: grey" @click="keypress('5')">
                <div class="key-container">5</div>
              </div>

              <div class="button-key" style="background-color: grey" @click="keypress('6')">
                <div class="key-container">6</div>
              </div>
            </div>

            <div class="row-key">
              <div class="button-key" style="background-color: grey" @click="keypress('7')">
                <div class="key-container">7</div>
              </div>

              <div class="button-key" style="background-color: grey" @click="keypress('8')">
                <div class="key-container">8</div>
              </div>

              <div class="button-key" style="background-color: grey" @click="keypress('9')">
                <div class="key-container">9</div>
              </div>
            </div>

            <div class="row-key">
              <div class="button-key" style="background-color: grey" @click="keypress('0')">
                <div class="key-container">0</div>
              </div>

              <div class="button-key" style="background-color: grey" @click="keypress('00')">
                <div class="key-container">00</div>
              </div>

              <div class="button-key" style="background-color: grey" @click="keypress('.')">
                <div class="key-container">.</div>
              </div>
            </div>
          </div>


          <!--end container--></div>
        </div>
      </div>
    </div>
  
    `
};