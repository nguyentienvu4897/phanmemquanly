<script>
  class FirmQuotationComboGroupOptionProduct {
      constructor(object, parent) {
        this.no_set = ['remaining_quantity', 'total_can_take'];
          this.parent = parent;
          if (object) {
              for (let key in object) {
                  if (!this.no_set.includes(key)) this[key] = object[key];
              }
          }
      }

      get remaining_quantity() {
        if(!this.max_qty || !this.used_qty) {
            const checkpoints = this.parent.parent.parent.checkpoints
            for(let i = 0; i < checkpoints.length; i++) {
                for(let j = 0; j < checkpoints[i].groups.length; j++) {
                    for(let m = 0; m < checkpoints[i].groups[j].options.length; m++) {
                        for(let n = 0; n < checkpoints[i].groups[j].options[m].products.length; n++) {
                            if(checkpoints[i].groups[j].options[m].products[n].combo_option_product_id == this.combo_option_product_id) {
                                return checkpoints[i].groups[j].options[m].products[n].max_qty - checkpoints[i].groups[j].options[m].products[n].used_qty
                            }
                        }
                    }
                }
            }
        }
        return this.max_qty - this.used_qty
      }

      get total_can_take() {
          return this.max_take_qty + this.take_qty
      }

      get submit_data() {
          return {
              combo_option_product_id: this.combo_option_product_id,
              qty: this.qty,
              max_take_qty: this.max_take_qty,
              take_qty: this.take_qty,
          }
      }
  }
</script>