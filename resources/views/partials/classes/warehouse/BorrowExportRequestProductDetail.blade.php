<script>
    class BorrowExportRequestProductDetail {
        constructor(obj, parent) {
			this.no_set = [];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get base_exported_qty() {
            return this._base_exported_qty;
        }

        set base_exported_qty(value) {
            this._base_exported_qty = Number(value);
        }

        get borrow_returned_qty() {
            return this._borrow_returned_qty;
        }

        set borrow_returned_qty(value) {
            this._borrow_returned_qty = Number(value);
        }

        get returning_qty() {
            return this._returning_qty;
        }

        set returning_qty(value) {
            this._returning_qty = Number(value);
        }

        get borrowed_qty() {
            return roundDown((this.base_exported_qty - this.borrow_returned_qty - this.returning_qty) / this.parent.unit_coefficient);
        }

        get is_valid() {
            return !this.qty || this.qty <= this.borrowed_qty;
        }

        get submit_data() {
            return {
                product_export_request_id: this.product_export_request.id,
                qty: this.qty
            };
        }
    }
</script>
