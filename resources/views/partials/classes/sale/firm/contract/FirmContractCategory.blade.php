<script>
  class FirmContractCategory {
      constructor(object, parent) {
        this.no_set = ['calculated_combo', 'products'];
          this.parent = parent;
          if (object) {
              for (let key in object) {
                  if (!this.no_set.includes(key)) this[key] = object[key];
              }
          }
      }
      get combo_campaigns() {
          return this._combo_campaigns || [];
      }
      set combo_campaigns(value) {
          this._combo_campaigns = (value || []).map(val => new FirmContractCombo(val, this));
      }
      get gifts() {
          return this._gifts || [];
      }
      set gifts(value) {
          this._gifts = (value || []).map(val => new FirmContractCombo(val, this));
      }
      calcTabCombo(parent) {
          const combos = this.combo_campaigns
          let tab_products = this.parent.tab_products;
          for(let i = 0; i < combos.length; i++) {
              let check = false;
              let combo = combos[i];
              let products = [];
              for(let j = 0; j < combo.products.length; j++) {
                  if(combo.products[j].qty > 0) {
                      check = true
                      // nếu là đơn hàng nguyên tắc thì lấy giá theo giá của hàng hóa trên đơn hàng
                      if (this.parent.isPrincipleOrder) {
                          for (let p of tab_products) {
                              if (p.isSameWith(combo.products[j])) {
                                  combo.products[j].price = p._price;
                                  combo.products[j].allocated_price = p._allocated_price;
                                  combo.products[j].sale_max_percent = p.sale_max_percent
                                  combo.products[j].vat_percent = p.vat_percent
                              }
                          }
                      }
                      products.push({...combo.products[j], quantity: combo.products[j].qty})
                  }
              }
              if(check) {
                  this.parent.addTabCombo(combo, products, parent);
              } else {
                  this.parent.removeTabCombo(combo, parent)
              }
          }
      }
      calcTabGiftCombo(parent) {
          const combos = this.gifts
          for(let i = 0; i < combos.length; i++) {
              let check = false;
              let combo = combos[i];
              let products = [];
              for(let j = 0; j < combo.calculated_combo.length; j++) {
                  if(combo.calculated_combo[j].list_products.length > 0) {
                      check = true
                  }
              }
              if(check) {
                  this.parent.addGiftTabCombo(combo, parent);
              } else {
                  this.parent.removeTabCombo(combo, parent)
              }
          }
      }
      get submit_data() {
          return {
              combo_category_id: this.combo_category_id || this.id,
              combo_category_name: this.name || this.combo_category_name,
              combo_campaigns: this.combo_campaigns.map(val => val.submit_data),
              gifts: this.gifts.map(val => val.submit_data),
          }
      }
  }
</script>
