<script>
    class ReceiptPayment {
        constructor(form, receipt) {
        	this.no_set = ['created_at'];
            this.receipt = receipt;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._created_at = form.created_at;
            }
        }

        get payment() {
            if (!this.payment_id) return null;
            return this.receipt.contract.payments.find(val => val.id == this.payment_id);
        }

        get payment_amount() {
            if (!this.payment) return 0;
            return this.payment.amount;
        }

        get amount() {
            return this._amount ? this._amount.toLocaleString('en') : '';
        }

        set amount(value) {
            this._amount = parseNumberString(value);
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get payed() {
            if (!this.payment || !this.payment.receipts) return 0;
            return this.payment.receipts.reduce((acc, cur) => {
                return acc + Number(cur.amount);
            }, 0);
        }

        get submit_data() {
            return {
                payment_id: this.payment_id,
                amount: this._amount,
            }
        }
    }
</script>
