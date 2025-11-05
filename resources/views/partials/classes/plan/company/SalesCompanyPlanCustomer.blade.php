<script>
    class SalesCompanyPlanCustomer {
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

        set customer_contact(value) {
            this._customer_contact = value;
        }

        get customer_contact() {
            return this._customer_contact || '';
        }

        set order_quantity_value (value) {
            this._order_quantity_value = value ? parseNumberString(value) : '';
        }

        get order_quantity_value () {
            return this._order_quantity_value ? roundNumber(this._order_quantity_value).toLocaleString('en') : '';
        }

        set standard_sale (value) {
            this._standard_sale = value ? parseNumberString(value) : '';
        }

        get standard_sale () {
            return this._standard_sale ? roundNumber(this._standard_sale).toLocaleString('en') : '';
        }

        set order_quantity (value) {
            this._order_quantity = value ? parseNumberString(value) : '';
        }

        get order_quantity () {
            return this._order_quantity ? roundNumber(this._order_quantity) : '';
        }

        set service_quantity(value) {
            this._service_quantity = value ? parseNumberString(value) : '';
        }

        get service_quantity() {
            return this._service_quantity ? roundNumber(this._service_quantity).toLocaleString('en') : '';
        }

        set service_quantity_value(value) {
            this._service_quantity_value = value ? parseNumberString(value) : '';
        }

        get service_quantity_value() {
            return this._service_quantity_value ? roundNumber(this._service_quantity_value).toLocaleString('en') :'';
        }

        set service_standard_sale(value) {
            this._service_standard_sale = value ? parseNumberString(value) : '';
        }

        get service_standard_sale() {
            return this._service_standard_sale ? roundNumber(this._service_standard_sale).toLocaleString('en') : '';
        }

        set settlement_standard_value(value) {
            this._settlement_standard_value = value ? parseNumberString(value) : '';
        }

        get settlement_standard_value() {
            return this._settlement_standard_value ? roundNumber(this._settlement_standard_value).toLocaleString(
                'en') : '';
        }

        set total_quantity(value) {
            this._total_quantity = value ? parseNumberString(value) : '';
        }

        get total_quantity() {
            return this._total_quantity ? roundNumber(this._total_quantity).toLocaleString(
                'en') : '';
        }

        set total_quantity_value(value) {
            this._total_quantity_value = value ? parseNumberString(value) : '';
        }

        get total_quantity_value() {
            return this._total_quantity_value ? roundNumber(this._total_quantity_value).toLocaleString(
                'en') : '';
        }

        set total_standard_sale(value) {
            this._total_standard_sale = value ? parseNumberString(value) : '';
        }

        get total_standard_sale() {
            return this._total_standard_sale ? roundNumber(this._total_standard_sale).toLocaleString(
                'en') : '';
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
                this._customer_contact = this.customer_name;
            }
        }

        customerContract() {
            let self = this;
            if (self.changeInput) {
                return 'Mới khai thác';
            } else if (!self.changeInput && this.customer_contact) {
                return 'Đang theo dõi';
            }
            return 'Khách hàng chung';
        }

        get TypeCustomer() {

        }

        changeCustomer = () => {
            let self = this;
            if (self.changeInput) {
                self.customer_name = null;
                self.customer_code = null;
                self.customer_id = null;
                self.customer_contact = null;
            } else {
                self.customer_fullname = null;
            }
        }

        get submit_data() {
            return {
                customer_id: (this.changeInput == true) ? this.customer_fullname : this.customer_id,
                customer_name: this.customer_name || null,
                customer_code: this.customer_code || null,
                customer_fullname: this.customer_fullname || null,
                order_quantity: roundNumber(this.order_quantity) || '',
                order_quantity_value: roundNumber(this.order_quantity_value) || '',
                standard_sale: roundNumber(this.standard_sale) || '',
                service_quantity: roundNumber(this.service_quantity) || '',
                service_quantity_value: roundNumber(this.service_quantity_value) || '',
                service_standard_sale: roundNumber(this.service_standard_sale) || '',
                settlement_standard_value: roundNumber(this.settlement_standard_value) || '',
                type_code: this.type_code,
                customer_contact: this.customer_contact,
                change_input: this.changeInput || false
            }
        }
    }
</script>
