<script>
    class ProjectContractPayment extends BaseChildClass {
        before(form) {
            this.no_set = ['deadline']
        }

        after(form) {

        }

        get percent() {
            return this._percent ? this._percent.toLocaleString('en') : 0;
        }

        set percent(value) {
            let max_percent = this.parent.getRemainPayment(this) / this.parent._payed_cost * 100;
            if (value > max_percent) value = max_percent;
            this._percent = parseNumberString(value);
        }

        get amount() {
            return roundNumber(this._percent * (this.parent._payed_cost || 0 )/ 100, 0).toLocaleString('en');
        }

        set amount(value) {
            let amount = parseNumberString(value);
            if (amount > this.parent.getRemainPayment(this)) amount = this.parent.getRemainPayment(this);
            if (this.parent.payed_cost) this._percent = roundNumber(amount / this.parent.payed_cost * 100, 0);
        }

        get submit_data() {
            return {
                amount: parseNumberString(this.amount),
                percent: parseNumberString(this.percent),
                addition_content: this.addition_content
            }
        }
    }
</script>
