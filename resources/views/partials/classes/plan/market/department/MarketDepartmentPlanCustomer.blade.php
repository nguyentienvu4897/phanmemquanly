<script>
    class MarketDepartmentPlanCustomer {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                    if (key == 'customer_id') {
                        if (!form[key]) {
                            this.changeInput = true;
                            this.customer_fullname = form['customer_name'];
                        }
                    }
                }
            }
        }

        get customer_name() {
            return this._customer_name || '';
        }

        set customer_name(value) {
            this._customer_name = value;
        }

        get customer_fullname() {
            return this._customer_fullname || '';
        }

        set customer_fullname(value) {
            this._customer_fullname = value || '';
        }

        set customer_type(value) {
            this._customer_type = value;
        }

        get customer_type() {
            return this._customer_type || '';
        }

        set type_code(value) {
            this._type_code = value;
        }

        get type_code() {
            return this._type_code || '';
        }

        set customer_contract(value) {
            this._customer_contract = value;
        }

        get customer_contract() {
            return this._customer_contract || '';
        }

        set product_order_quantity (value) {
            this._product_order_quantity = value ? parseNumberString(value) : 0;
        }

        get product_order_quantity () {
            return this._product_order_quantity ? roundNumber(this._product_order_quantity).toLocaleString('en') : '';
        }

        set product_order_quantity_value (value) {
            this._product_order_quantity_value = value ? parseNumberString(value) : 0;
        }

        get product_order_quantity_value () {
            return this._product_order_quantity_value ? roundNumber(this._product_order_quantity_value).toLocaleString('en') : '';
        }

        set service_order_quantity (value) {
            this._service_order_quantity = value ? parseNumberString(value) : 0;
        }

        get service_order_quantity () {
            return this._service_order_quantity ? roundNumber(this._service_order_quantity).toLocaleString('en') : '';
        }

        set service_order_quantity_value (value) {
            this._service_order_quantity_value = value ? parseNumberString(value) : 0;
        }

        get service_order_quantity_value () {
            return this._service_order_quantity_value ? roundNumber(this._service_order_quantity_value).toLocaleString('en') : '';
        }

        set changeInput (value) {
            this._changeInput = value;
        }

        get changeInput () {
            return this._changeInput;
        }

        customerType(customer_type) {
            this.customer_type = customer_type;
            if (customer_type == 'Cá nhân') {
                this._customer_contract = this.customer_name;
            }
        }

        customerContract() {
            let self = this;
            if (self.changeInput) {
                return 'Mới khai thác';
            } else if (!self.changeInput && this.customer_contract) {
                return 'Đang theo dõi';
            } else if (this.customer_id) {
                return 'Khách hàng chung';
            }
        }

        get TypeCustomer() {

        }

        changeCustomer = () => {
            let self = this;
            if (self.changeInput) {
                self.customer_name = null;
                self.customer_code = null;
                self.customer_id = null;
                self.customer_contract = null;
            } else {
                self.customer_fullname = null;
            }
        }

        get submit_data() {
            return {
                customer_id: (this.changeInput == true) ? this.customer_fullname || null : this.customer_id || null,
                customer_name: this.customer_name || null,
                customer_code: this.customer_code || null,
                customer_fullname: this.customer_fullname || null,
                product_order_quantity: roundNumber(this.product_order_quantity) || '',
                product_order_quantity_value: roundNumber(this.product_order_quantity_value) || '',
                service_order_quantity: roundNumber(this.service_order_quantity) || '',
                service_order_quantity_value: roundNumber(this.service_order_quantity_value) || '',
                type_code: this.type_code,
                customer_contract: this.customer_contract,
                change_input: this.changeInput || false
            }
        }
    }
</script>
