<script>
    class RuleInlandProductArrivedNotifyProductDetail {
        constructor(item, parent = null) {
        	this.no_set = ['parent', 'no_set'];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get submit_data() {
            return {
                type: this.type,
                qty: this.qty,
                summary_product_id: this.summary_product_id,
                summary_detail_id: this.summary_detail_id
            }
        }
    }
</script>
