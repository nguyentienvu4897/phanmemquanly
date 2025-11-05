<script>
    class BusinessTargetForCustomers {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                    if (key == 'customer_id') {
                        if (form[key] == null) {
                            this.changeInput = true;
                            this.customer_fullname = form['customer_name'];
                        }
                    }
                }
            }
        }

        set changeInput (value) {
            this._changeInput = value;
        }

        get changeInput () {
            return this._changeInput;
        }

        get customer_fullname() {
            return this._customer_fullname || '';
        }

        set customer_fullname(value) {
            this.customer_name = value
            this._customer_fullname = value || '';
        }

        changeCustomer = () => {
            let self = this;
            if (self.changeInput) {
                self.customer_name = null;
                self.customer_code = null;
                self.customer_id = null;
            } else {
                self.customer_fullname = null;
            }
        }

        get customer_code() {
            return this._customer_code ? this._customer_code : '';
        }

        set customer_code(value) {
            this._customer_code = value;
        }

        get customer_name() {
            return this._customer_name ? this._customer_name : '';
        }

        set customer_name(value) {
            this._customer_name = value;
        }

        get customer_id() {
            return this._customer_id ? this._customer_id : '';
        }

        set customer_id(value) {
            this._customer_id = value;
        }

        get corporate_product_quantity_value() {
            return this._corporate_product_quantity_value ?  roundNumber(this._corporate_product_quantity_value).toLocaleString('en') : '';
        }

        set corporate_product_quantity_value(value) {
            this._corporate_product_quantity_value = value ? parseNumberString(value) : '';
        }

        get corporate_service_quantity_value() {
            return this._corporate_service_quantity_value ?  roundNumber(this._corporate_service_quantity_value).toLocaleString('en') : '';
        }

        set corporate_service_quantity_value(value) {
            this._corporate_service_quantity_value = value ? parseNumberString(value) : '';
        }

        get submit_data() {
            return {
                customer_code: this.customer_code,
                customer_name: this.customer_name,
                customer_id: this.customer_id,
                customer_fullname: this.customer_fullname || null,
                customer_id:  (this.changeInput == true) ? this.customer_fullname : this.customer_id,
                corporate_product_quantity_value: roundNumber(this.corporate_product_quantity_value),
                corporate_service_quantity_value: roundNumber(this.corporate_service_quantity_value),
                change_input: this.changeInput || 0
            }
        }
    }
</script>
