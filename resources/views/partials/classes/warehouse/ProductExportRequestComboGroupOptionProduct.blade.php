<script>
    class ProductExportRequestComboGroupOptionProduct {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get submit_data() {
            return {
                combo_option_product_id: this.combo_option_product_id,
                qty: this.qty
            }
        }
    }
</script>
