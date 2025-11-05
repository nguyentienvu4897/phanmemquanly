<script>
    class BuyContractProduct {
        constructor(item, parent = null) {
        	this.no_set = [];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }
        }

        get supplier_price() {
            return this._supplier_price ? this._supplier_price.toLocaleString('en') : '';
        }

        set supplier_price(value) {
            this._supplier_price = parseNumberString(value);
        }

        get total_amount() {
            return Number(this._supplier_price || 0) * Number(this.qty);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                supplier_price: this._supplier_price,
                expected_time: this._expected_time,
                note: this.note,
            }
        }
    }
</script>
