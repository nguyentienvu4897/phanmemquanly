<script>
    class ProductExportRequestComboGroupOption {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get need_export() {
            return this.combo_option_id == this.parent.selected_option;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductExportRequestComboGroupOptionProduct(val, this));
        }

        get submit_data() {
            return {
                combo_option_id: this.combo_option_id,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
