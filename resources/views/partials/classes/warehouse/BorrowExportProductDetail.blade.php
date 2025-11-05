<script>
    class BorrowExportProductDetail {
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
            return Number(this.product_export_request_detail.base_exported_qty);
        }

        get borrow_returned_qty() {
            return Number(this.product_export_request_detail.borrow_returned_qty);
        }

        get returning_qty() {
            return Number(this.product_export_request_detail.returning_qty);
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
                product_export_request_detail_id: this.product_export_request_detail_id,
                qty: this.qty
            };
        }
    }
</script>
