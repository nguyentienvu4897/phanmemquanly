<script>
    class ProductExportRequestComboProduct {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get contract_product() {
            return this.parent.parent.products.find(val => val.product_id == this.product_id);
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
            this.parent.setCombo();
            this.parent.parent.groupAccessories();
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
