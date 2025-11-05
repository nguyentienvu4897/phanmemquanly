<script>
    class BuyServiceAccountingRequestDetail extends BaseChildClass {
        before(form) {
            this.no_set = ['amount', 'qty']
        }

        after(form) {

        }

        get rowspan () {
            return this.requests.length + 1
        }

        set requests (value) {
            this._requests = (value || []).map(val => new BuyServiceAccountingRequestDetailRequest(val, this))
        }

        get requests () {
            return this._requests || [];
        }

        get qty () {
            return this.requests.reduce((sum, request) => {
                return sum + Number(request._qty || 0)
            }, 0)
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
            return (this.qty || 0) * (this._price || 0)
        }


        get submit_data() {
            return {
                cost_id: this.cost_id,
                qty: this.qty,
                price: this._price || 0,
                amount: this.amount,
                requests: this.requests.map(request => request.submit_data)
            }
        }

    }
</script>
