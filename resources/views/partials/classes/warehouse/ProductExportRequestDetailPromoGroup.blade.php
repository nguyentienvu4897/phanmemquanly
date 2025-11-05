<script>
    class ProductExportRequestDetailPromoGroup {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this.selected_option) this.selected_option = this.options[0].promo_option_id;
        }

        get rowspan() {
            return this.options.length + 2;
        }

        get options() {
            return this._options || [];
        }

        set options(value) {
            this._options = (value || []).map(val => new ProductExportRequestDetailPromoGroupOption(val, this));
        }

        get selected_option() {
            return this._selected_option;
        }

        set selected_option(value) {
            this._selected_option = value;
            this.parent.parent.calculatePromo();
        }

        get selected() {
            return this.options.find(o => o.promo_option_id == this.selected_option);
        }

        get submit_data() {
            return {
                promo_group_id: this.promo_group_id,
                selected_option: this.selected_option,
                options: this.options.map(val => val.submit_data)
            }
        }
    }
</script>
