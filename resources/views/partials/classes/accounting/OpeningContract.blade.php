<script>
    class OpeningContract extends BaseClass {
        before() {}

        after(form) {}

        get code() {
            return this._code;
        }

        set code(value) {
            this._code = (value || '').toUpperCase();
        }

        get customer() {
            return this._customer;
        }

        set customer(value) {
            this._customer = new Customer(value);
        }

        get submit_data() {
            return {
                code: this.code,
                sign_day: this.sign_day,
                note: this.note,
                customer_id: this.customer ? this.customer.id : null,
            }
        }

    }
</script>
