<script>
    class BuyDebtBeginning extends BaseClass {
        before() {}

        after(form) {}

        get code() {
            return this._code;
        }

        set code(value) {
            this._code = (value || '').toUpperCase();
        }

        get customer() {
            return this._customer || [];
        }

        set customer(value) {
            this._customer = value;
        }

        get phone() {
            return this._phone;
        }

        set phone(value) {
            this._phone = value;
        }

        get address() {
            return this._address;
        }

        set address(value) {
            this._address = value;
        }

        get supplier_id() {
            return this._supplier_id;
        }

        set supplier_id(value) {
            if (value) {
                let supplier = this.customer.find(i => i.id === parseInt(value));
                if (supplier) {
                    this.phone = supplier.mobile;
                    this.address = supplier.address;
                }
            }
            this._supplier_id = value;
        }


        get submit_data() {
            return {
                code: this.code,
                sign_date: this.sign_date,
                address: this.address,
                phone: this.phone,
                supplier_id: this.supplier_id,
            }
        }

    }
</script>
