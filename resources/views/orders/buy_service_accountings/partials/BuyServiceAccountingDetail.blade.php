<script>
    class BuyServiceAccountingDetail extends BaseChildClass {
        before(form) {
            this.no_set = ['amount', 'qty']
        }

        after(form) {

        }

        get rowspan () {
            return this.requests.length + 1
        }

        set requests (value) {
            this._requests = (value || []).map(val => new BuyServiceAccountingDetailRequest(val, this))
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


        autoFillWork (index) {
            let self = this;
            console.log(index);
            if (index == 0) {
                self.parent.details.forEach(function (detail) {
                    detail.work_id = self.work_id;
                })
                setTimeout(() => {
                    $('.work_id').val(self.work_id).trigger('change');
                }, 1);
            }
        }

        autoFillCostDebt (index) {
            let self = this;
            if (index == 0) {
                self.parent.details.forEach(function (detail) {
                    detail.cost_debt_id = self.cost_debt_id;
                })
                setTimeout(() => {
                    $('.cost_debt_id').val(self.cost_debt_id).trigger('change');
                }, 1);
            }
        }


        get submit_data() {
            return {
                cost_id: this.cost_id,
                qty: this.qty,
                price: this._price || 0,
                amount: this.amount,
                work_id: this.work_id,
                cost_debt_id: this.cost_debt_id,
                requests: this.requests.map(request => request.submit_data)
            }
        }

    }
</script>
