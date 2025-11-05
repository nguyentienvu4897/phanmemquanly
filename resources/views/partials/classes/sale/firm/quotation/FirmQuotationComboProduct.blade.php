<script>
  class FirmQuotationComboProduct {
      constructor(object, parent) {
        this.no_set = ['remaining_quantity', 'combo_unit_qty'];
          this.parent = parent;
          if (object) {
              for (let key in object) {
                  if (!this.no_set.includes(key)) this[key] = object[key];
              }
          }
      }

      get remaining_quantity() {
        return this.max_qty - this.used_qty
      }

      get quotation_product() {
          return this.parent.products.find(val => val.product_id == this.product_id);
      }
      get qty() {
          return this._qty || 0;
      }
      set qty(value) {
          value = Number(value);
          if (value < 0) value = 0;
          this._qty = value;
          this.parent.setCombo();
      }
      get base_unit_qty() {
          return this.qty * Number(this.quotation_product.unit_coefficient || 1);
      }
      get combo_qty() {
          return Math.floor(this.base_unit_qty / (this.unit_coefficient || 1));
      }

      get combo_unit_qty() {
          return Math.floor(this.combo_qty / this.buy_qty);
      }
      get submit_data() {
          return {
              product_id: this.product_id,
              qty: this.qty
          }
      }
  }
</script>