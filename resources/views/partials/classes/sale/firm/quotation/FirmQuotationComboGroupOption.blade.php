<script>
  class FirmQuotationComboGroupOption {
      constructor(object, parent) {
        this.no_set = ['rowspan'];
          this.parent = parent;
          if (object) {
              for (let key in object) {
                  if (!this.no_set.includes(key)) this[key] = object[key];
              }
          }
      }

      get select_qty() {
          return this._select_qty || 0;
      }

      set select_qty(value) {
          if(value < 0) value = 0;
          for(let i = 0; i < this.products.length; i++) {
              if(this.products[i].qty * value > this.products[i].remaining_quantity) {
                  value = Math.floor( this.products[i].remaining_quantity/this.products[i].qty)
              }
          }
          for(let i = 0; i < this.products.length; i++) {
              if(this.products[i].qty * value > this.products[i].total_can_take) {
                  value = Math.floor( this.products[i].total_can_take/this.products[i].qty)
              }
          }
          for(let i = 0; i < this.products.length; i++) {
              this.products[i].take_qty = this.products[i].qty * value;
          }
          this._select_qty = value;

          this.parent.parent.reCalculateCombo()
          if(this.parent.parent.type == '2') {
              this.parent.parent.parent.calcTabGiftCombo(this.parent.parent.parent.parent)
          }
      }

      get rowspan() {
          return this.products.length*2;
      }

      get take_qty() {
        return this._take_qty || 0;
      }

      set take_qty(value) {
        this._take_qty = value;
      }

      get max_take_qty() {
          return this._max_take_qty
      }

      set max_take_qty(value) {
          this._max_take_qty = value
      }

      get need_export() {
          return this.combo_option_id == this.parent.selected_option;
      }
      get products() {
          return this._products || [];
      }
      set products(value) {
          this._products = (value || []).map(val => new FirmQuotationComboGroupOptionProduct(val, this));
      }
      get submit_data() {
          return {
              combo_option_id: this.combo_option_id,
              select_qty: this.select_qty,
              products: this.products.map(val => val.submit_data)
          }
      }
  }
</script>