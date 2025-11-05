<script>
    class Receipt {
        constructor(form) {
        	this.no_set = ['created_at', 'payed_time'];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._created_at = form.created_at;
                this._payed_time = form.payed_time;
            }
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get payed_time() {
            if (!this._payed_time) return '';
            return moment(this._payed_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set payed_time(value) {
            if (!value) return this._payed_time = null;
            this._payed_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get contract() {
            if (!this.contract_id || !this.customer || !this.customer.contracts) return null;
            return this.customer.contracts.find(val => val.id == this.contract_id);
        }

        get payments() {
            return this._payments;
        }

        set payments(value) {
            this._payments = (value || []).map(val => new ReceiptPayment(val, this));
        }

        get submit_data() {
            return {
                customer_id: this.customer ? this.customer.id : null,
                contract_id: this.contract ? this.contract.id : null,
                note: this.note,
                payed_time: this._payed_time,
                payments: this.payments.map(val => val.submit_data),
                _token: CSRF_TOKEN
            }
        }

        addPayment() {
            if (!this.contract || !this.contract.payments) return;
            if (!this.payments) this.payments = [];
            this.payments.push(new ReceiptPayment({}, this));
        }

        removePayment(index) {
            this.payments.splice(index, 1);
        }

        checkComplete(payment) {
            if (!payment.receipts) return false;
            let payed = payment.receipts.reduce((acc, cur) => {
                return acc + Number(cur.amount);
            }, 0);
            return payment.amount <= payed;
        }

        getRemainPayments(ignore) {
            if (!this.contract || !this.contract.payments) return [];
            return this.contract.payments.filter(val => {
                return val.id == ignore || (!this.payments.find(e => e.payment_id == val.id) && !this.checkComplete(val));
            })
        }
    }
</script>
