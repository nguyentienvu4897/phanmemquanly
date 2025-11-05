<script>
  class FirmContractComboProduct {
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

      get combo_unit_qty() {
          return Math.floor(this.combo_qty / this.buy_qty);
      }

      get canInput() {
          if (this.parent.parent.parent.isPrincipleOrder) {
              return this.parent.parent.parent.tab_products.find(val => val.product_id == this.product_id)
          } else {
              return true
          }
      }

      get contract_product() {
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
          this.parent.parent.calcTabCombo(this.parent.parent)
      }
      get base_unit_qty() {
          return this.qty * Number(this.contract_product.unit_coefficient || 1);
      }
      get combo_qty() {
          return Math.floor(this.base_unit_qty / (this.unit_coefficient || 1));
      }
      get submit_data() {
          return {
              product_id: this.product_id,
              qty: this.qty
          }
      }
  }
</script>
