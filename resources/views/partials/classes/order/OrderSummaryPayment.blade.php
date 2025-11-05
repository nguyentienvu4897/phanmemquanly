<script>
    class OrderSummaryPayment extends BaseChildClass {

		before(form) {
			this.no_set = ['percent', 'amount'];
			this._percent = form.percent;
		}

        get percent() {
            return this._percent || 0;
        }
        set percent(value) {
            let max_percent = this.parent.getRemainPayment(this) / this.parent.total_price * 100;
            if (value > max_percent) value = max_percent;
            this._percent = parseNumberString(value);
        }

        get amount() {
            return roundNumber(this._percent * this.parent.total_price / 100, 2).toLocaleString('en');
        }
        set amount(value) {
            let amount = parseNumberString(value);
            if (amount > this.parent.getRemainPayment(this)) amount = this.parent.getRemainPayment(this);
            if (this.parent.total_price) this._percent = amount / this.parent.total_price * 100;
        }
        get _amount() {
            return roundNumber(this._percent * this.parent.total_price / 100, 2);
        }

        get submit_data() {
            return {
                amount: this._amount,
                percent: this._percent,
                note: this.note,
                payment_method: this.payment_method,
				payment_time: this.payment_time
            }
        }
    }
</script>
