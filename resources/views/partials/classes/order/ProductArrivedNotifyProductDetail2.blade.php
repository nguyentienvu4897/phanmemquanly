<script>
    class ProductArrivedNotifyProductDetail2 {
        constructor(item, parent = null) {
        	this.no_set = ['parent'];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }
            if (this.date_needed) this._date_needed = item.date_needed;
        }

        get date_needed() {
            if (!this._date_needed) return null;
            return moment(this._date_needed, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_needed(value) {
            if (!value) return this._date_needed = null;
            this._date_needed = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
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
                invoice_detail2_id: this.invoice_detail2_id,
                customer_id: this.customer_id,
                order_request2_id: this.order_request2_id,
                request_note: this.request_note,
                type: this.type,
                date_needed: this._date_needed
            }
        }
    }
</script>
