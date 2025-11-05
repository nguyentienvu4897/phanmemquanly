<script>
  class FirmQuotationCombo {
      constructor(object, parent) {
        this.no_set = ['calculated_combo', 'products', 'price_type'];
          this.parent = parent;
          if (object) {
              for (let key in object) {
                  if (!this.no_set.includes(key)) this[key] = object[key];
              }
              this.products = object.products;
              this.calculated_combo = object.calculated_combo;
              this.syncSetted();
          }
      }
        get rowspan() {
            return this.valid_products.length + 1;
        }
        get id() {
            return this._id
        }
        set id(value) {
            this._id = value
        }
        get type() {
            // '0' đơn lẻ, '1' combo, '2' hàng tặng
            return this._type || '0'
        }
        set type(value) {
            this._type = value
        }

        get hidden() {
            return this._hidden || false
        }

        set hidden(value) {
            this._hidden = value
        }
      get products() {
          return this._products || [];
      }
      set products(value) {
          this._products = (value || []).map(val => new FirmQuotationComboProduct(val, this));
      }

      get select_combo_qty() {
        if(this.type == '1') {
            if(!this._select_combo_qty) {
                const product = this.products.length > 0 ? this.products[0] : null
                if(!product) return 0
                return Math.round(product.qty/product.buy_qty)
            } else {
                return this._select_combo_qty
            }
        }
        return 0
      }

      set select_combo_qty(value) {
        this._select_combo_qty = value;
        if(value || value == 0) {
            for(let i = 0; i < this.products.length; i++) {
                this.products[i].qty = value * this.products[i].buy_qty
            }
        }
      }
      get valid_products() {
          // return this.products.filter(val => val.quotation_product);
          return this.products;
      }

      get price_type() {
          return this.parent.price_type;
      }

      get submit_data() {
          return {
              combo_campaign_id: this.combo_campaign_id,
              products: this.valid_products.map(val => val.submit_data),
              groups: this.calculated_combo.map(val => val.submit_data),
              type: this.type,
              group_ids: this.group_ids,
              group_texts: this.group_texts,
          }
      }
      get calculated_combo() {
          return this._calculated_combo || [];
      }
      set calculated_combo(value) {
          this._calculated_combo = (value || []).map(val => new FirmQuotationComboGroup(val, this));
          this.parent.parent.calculateCombo();
      }
      get combo_qty() {
          if(this.type == '0') {
            return this.valid_products.reduce((acc, cur) => {
                return acc + cur.combo_qty;
            }, 0)
          } else if (this.type == '1') {
              let result = [];
              for(let i = 0; i < this.valid_products.length; i++) {
                result.push(this.valid_products[i].combo_unit_qty)
              }
              return Math.min.apply(Math, result)
          } else {
              let result = 0;
              const listCombos = this.parent.combo_campaigns
              for(let i = 0; i < listCombos.length; i++) {
                  if(this.group_ids.includes(listCombos[i].id)) {
                    result += listCombos[i].combo_qty
                  }
              }
              return result;
          }
      }
      calculateCombo() {
          if (this.parent.mode == 'show') return;
          this.parent.calcTabCombo(this.parent.parent)
          let result = [];
          let qty = this.combo_qty;
          let checkpoints = this.checkpoints;
          checkpoints.sort((a, b) => b.qty - a.qty);
          checkpoints.forEach(checkpoint => {
              let coefficient = Math.floor(qty / checkpoint.qty);
              if (coefficient > 0) {
                  let clone_groups = clone(checkpoint.groups);
                  clone_groups.forEach(g => {
                      g.options.forEach(o => {
                          o.products.forEach(p => {
                              p.take_qty = 0;
                              p.max_take_qty = p.max_take_qty ? p.max_take_qty : p.qty;
                              p.max_take_qty *= coefficient;
                          })
                      })
                      g.combo_qty = checkpoint.qty;
                      g.qty = this.combo_qty;
                  })
                  let used = checkpoint.qty * coefficient;
                //   qty -= used;
                  let obj = {
                      combo_qty: checkpoint.qty,
                      qty: this.combo_qty,
                      groups: clone_groups,
                  }
                  result = [...result, obj];
              }
          })
          if(this.type != '2') {
            const listCombos = this.parent.gifts;
            for(let i = 0; i < listCombos.length; i++) {
                if(listCombos[i].type == '2' && listCombos[i].id != this.id) {
                    listCombos[i].setCombo()
                }
            }
          }
          return result;
      }
      setCombo() {
          if (this.parent.mode == 'show') return;
          let old = this.calculated_combo;
          let all = this.calculateCombo();
          this.calculated_combo = all.reduce((acc, cur) => {
              return [...acc, ...cur.groups];
          }, [])
        //   this.calculated_combo.forEach(group => {
        //       let exist = old.find(val => val.combo_group_id == group.combo_group_id);
        //       if (exist) group.selected_option = exist.selected_option;
        //   })
      }
      syncSetted() {
          if (this.setted_products) {
              this.products.forEach(p => {
                  let exist = this.setted_products.find(val => val.product_id == p.product_id);
                  if (exist) p._qty = Number(exist.qty);
              })
          }
      }

      reCalculateCombo() {
        if (this.parent.mode == 'show') return;
        let used = 0;
        for(let i = 0; i < this.calculated_combo.length; i++) {
            let combo_qty = Number(this.calculated_combo[i].combo_qty)
            for(let j = 0; j < this.calculated_combo[i].options.length; j++) {
                used += this.calculated_combo[i].options[j].select_qty * combo_qty
            }
        }
        for(let i = 0; i < this.calculated_combo.length; i++) {
            const remaining_quantity = this.calculated_combo[i].qty - used;
            let combo_qty = Number(this.calculated_combo[i].combo_qty)
            for(let j = 0; j < this.calculated_combo[i].options.length; j++) {
                this.calculated_combo[i].options[j].max_take_qty = Math.floor(remaining_quantity/combo_qty)
                for(let k = 0; k < this.calculated_combo[i].options[j].products.length; k++) {
                    this.calculated_combo[i].options[j].products[k].max_take_qty = Number(this.calculated_combo[i].options[j].products[k].qty) * this.calculated_combo[i].options[j].max_take_qty
                }
            }
        }
      }

      get price_type() {
            return this.parent.parent.price_type;
        }
  }
</script>