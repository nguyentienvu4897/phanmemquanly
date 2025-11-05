<script>
    class ContractPayment {
        constructor(payment, contract) {
			this.no_set = ['deadline'];
            this.contract = contract;
            if (payment) {
                for (let key in payment) {
                    if (!this.no_set.includes(key)) this[key] = payment[key];
                }
                this._deadline = payment.deadline;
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
            return roundNumber(this._percent * this.contract.payed_cost / 100, 0).toLocaleString('en');
        }
        set amount(value) {
            let amount = parseNumberString(value);
            if (amount > this.contract.getRemainPayment(this)) amount = this.contract.getRemainPayment(this);
            if (this.contract.payed_cost) this._percent = amount / this.contract.payed_cost * 100;
        }
        get _amount() {
            return roundNumber(this._percent * this.contract.payed_cost / 100, 0);
        }

        get deadline() {
            if (!this._deadline) return '';
            return moment(this._deadline, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set deadline(value) {
            if (!value) return this._deadline = null;
            this._deadline = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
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
                deadline: this._deadline,
                amount: this._amount,
                percent: this._percent,
                note: this.note,
                addition_content: this.addition_content
            }
        }

        addPaymentRequest(request) {
            if (!this.payment_requests) this.payment_requests = [];
            this.payment_requests.push(request);
        }
    }
</script>
