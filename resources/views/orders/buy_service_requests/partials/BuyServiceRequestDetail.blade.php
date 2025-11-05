<script>
    class BuyServiceRequestDetail extends BaseChildClass {
        before(form) {
            this.no_set = ['amount', 'amount_approve', 'supplier_name']
        }

        after(form) {
            if (this.parent.status == 3) {
                this._price_approve = this._price;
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

        get price() {
            if (this.price_dot) return !isUndefined(this._price) ? this._price.toLocaleString('en') + this.price_dot : '';
            return !isUndefined(this._price) ? this._price.toLocaleString('en') : '';
        }

        set price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.price_dot = match_dot ? match_dot[0] : null;
            this._price = roundNumber(parseNumberString(value), 2);
        }

        get amount () {
            return (this._qty || 0) * (this._price || 0)
        }

        get price_approve() {
            if (this.price_approve_dot) return !isUndefined(this._price_approve) ? this._price_approve.toLocaleString('en') + this.price_approve_dot : '';
            return !isUndefined(this._price_approve) ? this._price_approve.toLocaleString('en') : '';
        }

        set price_approve(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.price_approve_dot = match_dot ? match_dot[0] : null;
            this._price_approve = roundNumber(parseNumberString(value), 2);
        }

        get amount_approve () {
            return (this._qty || 0) * (this._price_approve || 0)
        }

        get supplier_name () {
            let supplier = this.parent.scope.suppliers.find(supplier => supplier.id == this.supplier_id)
            return supplier ? supplier.name : ''
        }


        get submit_data() {
            return {
                cost_id: this.cost_id,
                unit_id: this.unit_id,
                qty: this.qty,
                price: this._price || 0,
                amount: this.amount,
                price_approve: this._price_approve || 0,
                amount_approve: this.amount_approve,
                supplier_id: this.supplier_id,
            }
        }

    }
</script>
