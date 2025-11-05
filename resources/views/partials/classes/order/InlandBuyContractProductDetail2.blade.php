<script>
    class InlandBuyContractProductDetail2 {
        constructor(item, parent = null) {
        	this.no_set = [];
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
                qty: this.qty,
                summary_detail_id: this.summary_detail_id,
                type: this.type,
            }
        }
    }
</script>
