<script>
  class FirmQuotationComboGroup {
      constructor(object, parent) {
        this.no_set = ['rowspans'];
          this.parent = parent;
          if (object) {
              for (let key in object) {
                  if (!this.no_set.includes(key)) this[key] = object[key];
              }
          }
        //   if (!this.selected_option) this.selected_option = this.options[0].combo_option_id;
      }
      get rowspan() {
          return this.options.length + 2;
      }
        get rowspans() {
            let rowspans = 0
            for(let i = 0; i < this.options.length; i++) {
                rowspans += (this.options[i].rowspan + 2)
            }
            return rowspans
        }
        set combo_qty(value) {
            this._combo_qty = value
        }

        get combo_qty() {
            if(!this._combo_qty && this._combo_qty != 0) {
                const checkpoints = this.parent.checkpoints
                for(let i = 0; i < checkpoints.length; i++) {
                    if(checkpoints[i].groups[0].id == this.combo_group_id) {
                        this._combo_qty = checkpoints[i].qty
                    }
                }
            }
            return this._combo_qty
        }
        set qty(value) {
            this._qty = value
        }

        get qty() {
            if(!this._qty && this._qty != 0) {
                this._qty = this.parent.combo_qty
            }
            return this._qty
        }
      get options() {
          return this._options || [];
      }
      set options(value) {
          this._options = (value || []).map(val => new FirmQuotationComboGroupOption(val, this));
      }
      get selected_option() {
          return this._selected_option;
      }
      set selected_option(value) {
          this._selected_option = value;
        //   this.parent.parent.calculateCombo();
      }
      get selected() {
          return this.options.find(o => o.combo_option_id == this.selected_option);
      }

      get list_products() {
        let result = [];
        for(let i = 0; i < this.options.length; i++) {
            if(this.options[i].select_qty > 0) {
                result = result.concat(this.options[i].products)
            }
        }
        return result
      }

      get submit_data() {
          return {
              combo_group_id: this.combo_group_id,
            //   selected_option: this.selected_option,
              options: this.options.map(val => val.submit_data)
          }
      }
  }
</script>