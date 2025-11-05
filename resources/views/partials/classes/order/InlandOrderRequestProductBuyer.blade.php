<script>
    class InlandOrderRequestProductBuyer {
        constructor(obj, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    this[key] = obj[key];
                }
            }
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            let max_qty = this.parent.getRemainQty(this);
            if (value > max_qty) value = max_qty;
            this._qty = value;
        }

        // get total_supplier_price() {
        //     return this.qty * this.product.
        // }

        get is_first() {
            return this.parent.is_first && this.parent.buyers[0] == this;
        }

        get submit_data() {
            return {
                buyer_id: this.buyer_id,
                qty: this.qty,
            }
        }
    }
</script>
