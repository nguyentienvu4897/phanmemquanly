<script>
    class ProductTransferRequestProductDetail {
        constructor(obj, parent) {
			this.no_set = ['date_needed'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    this[key] = obj[key];
                }
                this._date_needed = obj.date_needed;
            }
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get date_needed() {
            if (!this._date_needed) return null;
            return moment(this._date_needed, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_needed(value) {
            if (!value) return this._date_needed = null;
            this._date_needed = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get submit_data() {
            return {
                customer_id: this.customer_id,
                qty: this.qty,
                date_needed: this._date_needed,
                note: this.note
            }
        }
    }
</script>
