<script>
    class Bank extends BaseClass {
        before() {}

        after(form) {}

        get code() {
            return this._code;
        }

        set code(value) {
            this._code = (value || '').toUpperCase();
        }

        get international_business_name() {
            return this._international_business_named;
        }

        set international_business_name(value) {
            this._international_business_named = value;
        }

        get business_address() {
            return this._business_address;
        }

        set business_address(value) {
            this._business_address = value;
        }

        get submit_data() {
            return {
                code: this.code,
                name: this.name,
                international_business_name: this.international_business_name,
                business_address: this.business_address,
            }
        }

    }
</script>
