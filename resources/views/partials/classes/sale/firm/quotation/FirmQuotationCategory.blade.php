<script>
  class FirmQuotationCategory {
      constructor(object, parent) {
        this.no_set = ['calculated_combo', 'products'];
          this.parent = parent;
          if (object) {
              for (let key in object) {
                  if (!this.no_set.includes(key)) this[key] = object[key];
              }
          }
      }

      get search_product_name() {
          return this._search_product_name || ''
      }

      set search_product_name(value) {
          this._search_product_name = value
      }

      get search_product_code() {
          return this._search_product_code || ''
      }

      set search_product_code(value) {
          this._search_product_code = value
      }

      get search_product_model() {
          return this._search_product_model || ''
      }

      set search_product_model(value) {
          this._search_product_model = value
      }

      search_data() {
          for(let i = 0; i < this.combo_campaigns.length; i++) {
              let combo_campaign = this.combo_campaigns[i];
              let hidden = true;
              for(let j = 0; j < combo_campaign.products.length; j++) {
                  let product = combo_campaign.products[j];
                  if(this.stringToSlug(product.product_name).indexOf(this.search_product_name.toLowerCase()) > -1 && this.stringToSlug(product.code).indexOf(this.search_product_code.toLowerCase()) > -1 && this.stringToSlug(product.model_name).indexOf(this.search_product_model.toLowerCase()) > -1) {
                    hidden = false;
                  }
              }
              this.combo_campaigns[i].hidden = hidden
          }
      }

      stringToSlug(str) {
        // remove accents
        if(!str) return ''
        return str.toLowerCase();
        var from = "àáãảạăằắẳẵặâầấẩẫậèéẻẽẹêềếểễệđùúủũụưừứửữựòóỏõọôồốổỗộơờớởỡợìíỉĩịäëïîöüûñçýỳỹỵỷ",
            to   = "aaaaaaaaaaaaaaaaaeeeeeeeeeeeduuuuuuuuuuuoooooooooooooooooiiiiiaeiiouuncyyyyy";
        for (var i=0, l=from.length ; i < l ; i++) {
            str = str.replace(RegExp(from[i], "gi"), to[i]);
        }

        str = str.toLowerCase()
                .trim()
                .replace(/[^a-z0-9\-]/g, '-')
                .replace(/-+/g, '-');

        return str;
        }

      get combo_campaigns() {
          return this._combo_campaigns || [];
      }
      set combo_campaigns(value) {
          this._combo_campaigns = (value || []).map(val => new FirmQuotationCombo(val, this));
      }

      get gifts() {
          return this._gifts || [];
      }
      set gifts(value) {
          this._gifts = (value || []).map(val => new FirmQuotationCombo(val, this));
      }

      calcTabCombo(parent) {
          const combos = this.combo_campaigns
          for(let i = 0; i < combos.length; i++) {
              let check = false;
              let combo = combos[i];
              let products = [];
              for(let j = 0; j < combo.products.length; j++) {
                  if(combo.products[j].qty > 0) {
                      check = true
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
