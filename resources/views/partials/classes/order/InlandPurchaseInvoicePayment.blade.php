<script>
    class InlandPurchaseInvoicePayment {
        constructor(product, parent) {
            this.no_set = ['percent', 'amount'];
            this.parent = parent;
			this._percent = product.percent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
        }


        get percent() {
            if (this._percent_dot) return !isUndefined(this._percent) ? this._percent.toLocaleString('en') + this._percent_dot : '';
            return !isUndefined(this._percent) ? numberWithCommas(roundNumber(this._percent, 2)) : '';
        }
        
        set percent(value) {
            let max_percent = this.parent.getRemainPayment(this) / this.parent.total_pay * 100;
            if (value > max_percent) value = max_percent;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._percent_dot = match_dot ? match_dot[0] : null;
            this._percent = roundNumber(parseNumberString(value), 2);
        }

        get amount() {
            return roundNumber(this._percent * this.parent.total_pay / 100, 2).toLocaleString('en');
        }
        set amount(value) {
            let amount = parseNumberString(value);
            if (amount > this.parent.getRemainPayment(this)) amount = this.parent.getRemainPayment(this);
            if (this.parent.total_pay) this._percent = amount / this.parent.total_pay * 100;
        }
        get _amount() {
            return roundNumber(this._percent * this.parent.total_pay / 100, 2);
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
