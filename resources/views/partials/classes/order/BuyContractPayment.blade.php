<script>
    class BuyContractPayment {
        constructor(payment, contract) {
			this.no_set = ['amount'];
            this.contract = contract;
            if (payment) {
                for (let key in payment) {
                    if (!this.no_set.includes(key)) this[key] = payment[key];
                }
            }
        }

        get percent() {
            return this._percent ? this._percent.toLocaleString('en') : 0;
        }
        set percent(value) {
            let max_percent = this.contract.getRemainPayment(this) / this.contract.payed_cost * 100;
            if (value > max_percent) value = max_percent;
            this._percent = parseNumberString(value);
        }

        get amount() {
            return roundNumber(this._percent * this.contract.payed_cost / 100, 2).toLocaleString('en');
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
                payment_method: this.payment_method
            }
        }
    }
</script>
