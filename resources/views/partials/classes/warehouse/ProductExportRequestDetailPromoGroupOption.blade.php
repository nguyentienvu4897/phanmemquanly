<script>
    class ProductExportRequestDetailPromoGroupOption {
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
            return this.promo_option_id == this.parent.selected_option;
        }

        get submit_data() {
            return {
                promo_option_id: this.promo_option_id,
                qty: this.qty
            }
        }
    }
</script>
