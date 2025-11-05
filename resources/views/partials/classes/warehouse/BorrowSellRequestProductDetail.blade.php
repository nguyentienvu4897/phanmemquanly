<script>
    class BorrowSellRequestProductDetail {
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
            if (this.parent.parent.tab_products?.length > 0 && this.parent.parent.mode !== 'show') {
                let tab_products = this.parent.parent.tab_products || []
                let products = tab_products.filter(p => p.product_id == this.product_id)
                let details = products.reduce((acc, cur) => {
                    return [...acc, ...cur.details];
                }, []).filter(d => d.product_export_request.id == this.product_export_request.id)
                return details.reduce((accumulator, value) => {
                    return accumulator + value._qty || 0;
                }, 0);
            } else {
                if (this.qty_dot) return !isUndefined(this._qty) ? this._qty + this.qty_dot : 0;
                return !isUndefined(this._qty) ? this._qty : 0;
            }
        }

        set qty(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.qty_dot = match_dot ? match_dot[0] : null;
            this._qty = value ? parseFloat(value) : 0;
        }

        // get base_exported_qty() {
        //     return this._base_exported_qty;
        // }

        // set base_exported_qty(value) {
        //     this._base_exported_qty = Number(value);
        // }

        // get borrow_returned_qty() {
        //     return this._borrow_returned_qty;
        // }

        // set borrow_returned_qty(value) {
        //     this._borrow_returned_qty = Number(value);
        // }

        // get returning_qty() {
        //     return this._returning_qty;
        // }

        // set returning_qty(value) {
        //     this._returning_qty = Number(value);
        // }

        get borrowed_qty() {
            if (this.parent.unit_coefficient != 1) {
                return roundDown((this.base_exported_qty - this.borrow_returned_qty - this.returning_qty) / this.parent.unit_coefficient);
            }
            return (this.base_exported_qty - this.borrow_returned_qty - this.returning_qty) / this.parent.unit_coefficient;
        }

        get is_valid() {
            let self = this;
            let total_details = this.parent.parent.products.reduce((acc, cur) => {
                return [...acc, ...cur.details];
            }, [])
            let sum_qty = total_details.reduce((acc, cur) => {
                if (cur.product_export_request.id == self.product_export_request.id && self.product_id == cur.product_id) {
                    acc += (cur.qty || 0)
                }
                return acc;
            }, 0);
            if (this.qty > this.borrowed_qty || sum_qty > this.borrowed_qty) return false;
            return true;
        }

        get submit_data() {
            return {
                product_export_request_id: this.product_export_request.id,
                qty: this.qty
            };
        }
    }
</script>
