<script>
    class InlandProductArrivedNotifyProductDetail {
        constructor(item, parent = null) {
        	this.no_set = ['parent'];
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

        get is_valid() {
            return this.qty <= this.contract_qty;
        }

        get submit_data() {
            return {
                qty: this.qty,
                contract_detail_id: this.contract_detail_id,
            }
        }
    }
</script>
