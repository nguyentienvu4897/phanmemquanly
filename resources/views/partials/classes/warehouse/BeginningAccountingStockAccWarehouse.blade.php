<script>
    class BeginningAccountingStockAccWarehouse {
        constructor(object, parent) {
			this.no_set = [''];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get total_price() {
            if (this.total_price_dot) return !isUndefined(this._total_price) ? this._total_price.toLocaleString('en') + this.total_price_dot : '';
            return !isUndefined(this._total_price) ? this._total_price.toLocaleString('en') : 0;
        }

        set total_price(value) {
            let match_dot = (value || '').match(/\.0*$/);
            this.total_price_dot = match_dot ? match_dot[0] : null;
            value = parseNumberString(value);
            this._total_price = roundNumber(value, 2);
        }

        get submit_data() {
            return {
                unit_id: this.unit_id || this.parent.unit_id,
                total_price: this._total_price || 0,
                qty: this._qty,
                accounting_warehouse_id: this.accounting_warehouse_id,
            }
        }
    }
</script>
