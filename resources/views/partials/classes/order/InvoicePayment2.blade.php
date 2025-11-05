<script>
    class InvoicePayment2 {
        constructor(payment, parent) {
			this.no_set = ['amount', 'percent', 'payment_time'];
            this.parent = parent;
            if (payment) {
                for (let key in payment) {
                    if (!this.no_set.includes(key)) this[key] = payment[key];
                }
            }
			this._percent = payment.percent;
            this._payment_time = payment.payment_time ? payment.payment_time : moment().format("YYYY-MM-DD");
        }

        get percent() {
            return this._percent ? this._percent.toLocaleString('en') : 0;
        }
        set percent(value) {
            let max_percent = this.parent.getRemainPayment(this) / this.parent.payed_cost * 100;
            if (value > max_percent) value = max_percent;
            this._percent = parseNumberString(value);
        }

        get amount() {
            return roundNumber(this._percent * this.parent.payment_invoice / 100, 2).toLocaleString('en');
        }
        set amount(value) {
            let amount = parseNumberString(value);
            if (amount > this.parent.getRemainPayment(this)) amount = this.parent.getRemainPayment(this);
            if (this.parent.payment_invoice) this._percent = amount / this.parent.payment_invoice * 100;
        }
        get _amount() {
            return roundNumber(this._percent * this.parent.payment_invoice / 100, 2);
        }

        get payment_time() {

            return moment(this._payment_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set payment_time(value) {
            if (!value) return this._payment_time = null;
            this._payment_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get submit_data() {
            return {
                amount: this._amount,
                percent: this._percent,
                note: this.note,
                payment_method: this.payment_method,
				payment_time: this._payment_time
            }
        }
    }
</script>
