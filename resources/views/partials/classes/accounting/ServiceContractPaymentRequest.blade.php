<script>
    class ServiceContractPaymentRequest {
        constructor(form, mode = "create") {
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
                if (this.mode == "create") this.amount = this.payment._amount - this.payment.payed;
            }
        }

        get amount() {
            return this._amount ? this._amount.toLocaleString('en') : '';
        }

        set amount(value) {
            this._amount = parseNumberString(value);
        }

        get payment_index() {
            if (!this.payment) return 1;
            return this.payment.index;
        }

        get submit_data() {
            return {
                customer_id: this.customer ? this.customer.id : null,
                service_contract_id: this.contract ? this.contract.id : null,
                payment_id: this.payment ? this.payment.id : null,
                amount: this._amount,
                note: this.note,
                _token: CSRF_TOKEN
            }
        }
    }
</script>
