<script>
    class ProductArrivedNotifyProductDetail {
        constructor(item, parent = null) {
        	this.no_set = ['parent'];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
                this.old_qty = item.qty;
            }
        }

        get qty() {
            if (this._quantity_dot) return !isUndefined(this._qty) ? this._qty.toLocaleString('en') + this._quantity_dot : '';
            let qty = !isUndefined(this._qty) ? numberWithCommas(roundNumber(this._qty, 2)) : 0;
            if (qty < 0) qty = 0;
            if (qty > this.available_qty) qty = roundNumber(this.available_qty, 2);
            return qty;

        }

        set qty(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._quantity_dot = match_dot ? match_dot[0] : null;
            this._qty = roundNumber(parseNumberString(value), 2);
            if (value < 0) value = 0;
            if (value > this.available_qty) value = roundNumber(this.available_qty, 2);
        }

        get available_qty () {
            let self = this;
            let acc_qty = this.parent.details.reduce((acc, cur) => {
                return acc + (cur != self ? (cur.qty || 0) : 0);
            }, 0);
            return this.parent.qty - acc_qty;
        }

        get diffrent_qty() {
            return roundNumber(this.qty - this.qty_arrvied, 2);
        }

        get submit_data() {
            return {
                inland_buy_contract_product_detail_id: this.id,
                qty_arrvied: this.qty,
                qty: this.old_qty,
                buyer_group_id: this.buyer_group_id,
                inland_order_request_id:this.buyer_group.parent_id,
                customer_name: this.customer_name,
                customer_code: this.customer_code,
                customer_id: this.customer_id,
                date_needed: this.date_needed,
                request_note: this.request_note,
            }
        }
    }
</script>
