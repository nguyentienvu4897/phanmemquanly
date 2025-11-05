<script>
    class SaleEmployeePlanCustomer {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                    if (this.parent.parent.parent && this.parent.parent.parent.mode == 'edit') {
                        if (key == 'customer_id') {
                            if (form[key] == null) {
                                this.changeInput = true;
                                this.customer_fullname = form['customer_name'];
                            }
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

        get cal_total_quantity() {
            return roundNumber(this.order_quantity) + roundNumber(this.service_quantity) ;
        }

        get cal_total_quantity_value(){
            return roundNumber(this.order_quantity_value) + roundNumber(this.service_quantity_value);
        }

        get cal_total_standard_value(){
            return roundNumber(this.standard_sale) + roundNumber(this.service_standard_sale) ;
        }

        set customer_contact(value) {
            this._customer_contact = value ?? '';
        }

        get customer_contact() {
            return this._customer_contact ?? ''
        }

        customerContact() {
            let self = this;
            if (self.changeInput) {
                return 'Mới khai thác';
            } else if (!self.changeInput && this.customer_contact) {
                return 'Đang theo dõi';
            } else if (this.customer_id) {
                return 'Khách hàng chung';
            }
        }

        set changeInput (value) {
            this._changeInput = value;
        }

        get changeInput () {
            return this._changeInput;
        }

        set is_manufacturer (value) {
            this._is_manufacturer = value;
        }

        get is_manufacturer () {
            return this._is_manufacturer;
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

        customerType(customer_type) {
            this.customer_type = customer_type;
            if (customer_type == 'Cá nhân') {
                this._customer_contact = this.customer_name;
            }
        }

        get submit_data() {
            return {
                customer_id: (this.changeInput == true) ? this.customer_fullname : this.customer_id,
                customer_name: this.customer_name || null,
                customer_code: this.customer_code || null,
                customer_fullname: this.customer_fullname || null,
                order_quantity: roundNumber(this.order_quantity) || null,
                order_quantity_value: roundNumber(this.order_quantity_value) || null,
                standard_sale: roundNumber(this.standard_sale) || null,
                service_quantity: roundNumber(this.service_quantity) || null,
                service_quantity_value: roundNumber(this.service_quantity_value) || null,
                service_standard_sale: roundNumber(this.service_standard_sale) || null,
                settlement_standard_value: roundNumber(this.settlement_standard_value) || null,
                total_quantity:roundNumber(this.cal_total_quantity) || null,
                total_quantity_value:roundNumber(this.cal_total_quantity_value) || null,
                total_standard_value:roundNumber(this.cal_total_standard_value) || null,
                customer_contact: this.customer_contact || '',
                change_input: this.changeInput || null,
                is_manufacturer: (this.is_manufacturer) ? 1 : 0
            }
        }
    }
</script>
