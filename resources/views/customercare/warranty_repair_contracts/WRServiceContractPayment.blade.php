<script>
    class WRServiceContractPayment extends BaseChildClass {
        before(form) {
            this.no_set = ['deadline'];
        }

        after(form) {
        }

        get percent() {
            return this._percent ? this._percent.toLocaleString('en') : 0;
        }
        set percent(value) {
            let max_percent = this.parent.getRemainPayment(this) / this.parent.total.after_vat * 100;
            if (value > max_percent) value = max_percent;
            this._percent = parseNumberString(value);
        }

        get amount() {
            return roundNumber(this._percent * (this.parent.total.after_vat || 0) / 100, 0).toLocaleString('en');
        }
        set amount(value) {
            let amount = parseNumberString(value);
            if (amount > this.parent.getRemainPayment(this)) amount = this.parent.getRemainPayment(this);
            if (this.parent.total.after_vat) this._percent = amount / this.parent.total.after_vat * 100;
        }
        get _amount() {
            return roundNumber(this._percent * (this.parent.total.after_vat || 0) / 100, 0);
        }

        get payed() {
            if (!this.receipts) return 0;
            return this.receipts.reduce((acc, cur) => {
                return acc + Number(cur.amount);
            }, 0);
        }

        get remain() {
            return roundNumber(this._amount - this.payed, 0);
        }

        get submit_data() {
            return {
                amount: this._amount,
                percent: this._percent,
                addition_content: this.addition_content
            }
        }

        addPaymentRequest(request) {
            if (!this.payment_requests) this.payment_requests = [];
            this.payment_requests.push(request);
        }
    }
</script>
