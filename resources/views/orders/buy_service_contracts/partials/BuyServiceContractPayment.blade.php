<script>
    class BuyServiceContractPayment {
        constructor(payment, contract) {
			this.no_set = ['amount', 'percent'];
            this.contract = contract;
            if (payment) {
                for (let key in payment) {
                    if (!this.no_set.includes(key)) this[key] = payment[key];
                }
            }
			this._percent = payment.percent;
        }

        get percent() {
            if (this._percent_dot) return !isUndefined(this._percent) ? this._percent.toLocaleString('en') + this._percent_dot : '';
            return !isUndefined(this._percent) ? numberWithCommas(roundNumber(this._percent, 2)) : '';
        }
        set percent(value) {
            let max_percent = this.contract.getRemainPayment(this) / this.contract.payed_cost * 100;
            if (value > max_percent) value = max_percent;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._percent_dot = match_dot ? match_dot[0] : null;
            this._percent = roundNumber(parseNumberString(value), 2);
        }

        get amount() {
            return roundNumber((this._percent || 0) * this.contract.payed_cost / 100, 2).toLocaleString('en');
        }
        set amount(value) {
            let amount = parseNumberString(value);
            if (amount > this.contract.getRemainPayment(this)) amount = this.contract.getRemainPayment(this);
            if (this.contract.payed_cost) this._percent = amount / this.contract.payed_cost * 100;
        }
        get _amount() {
            return roundNumber(this._percent * this.contract.payed_cost / 100, 2);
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
