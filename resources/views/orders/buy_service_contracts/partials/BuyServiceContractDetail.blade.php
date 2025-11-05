<script>
    class BuyServiceContractDetail extends BaseChildClass {
        before(form) {
            this.no_set = ['amount', 'qty', 'available_qty']
        }

        after(form) {

        }

        get rowspan () {
            return this.requests.length + 1
        }

        get qty () {
            return this.requests.reduce((sum, request) => {
                return sum + Number(request._qty || 0)
            }, 0)
        }

        get available_qty () {
            return this.requests.reduce((sum, request) => {
                return sum + Number(request.available_qty || 0)
            }, 0)
        }

        set requests (value) {
            this._requests = (value || []).map(val => new BuyServiceContractDetailRequest(val, this))
        }

        get requests () {
            if (this.parent.mode != 'show') {
                return (this._requests || []).filter(val => val.available_qty > 0);
            }
            return this._requests || [];
        }



        get amount () {
            return (this.qty || 0) * (this.price || 0)
        }

        get submit_data() {
            return {
                cost_id: this.cost_id,
                cost_name: this.cost_name,
                qty: this.qty,
                price: this.price || 0,
                amount: this.amount,
                requests: this.requests.map(request => request.submit_data)
            }
        }

    }
</script>
