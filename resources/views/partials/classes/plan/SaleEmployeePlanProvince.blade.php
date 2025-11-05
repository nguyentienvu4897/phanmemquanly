<script>
    class SaleEmployeePlanProvince {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
            if (!this._customers) this._customers = [new SaleEmployeePlanCustomer({}, this)];
        }

        get rowspan() {
            return this.customers.length + 2;
        }

        get province_id() {
            return this._province_id || '';
        }

        set province_id(value) {
            let exist = this.parent.provinces.find(val=>val.province_id == value);
            if (!exist) {
                this._province_id = value || '';
            } else {
                this._province_id = '';
            }
        }

        get customers() {
            return this._customers || [];
        }

        set customers(value) {
            this._customers = (value || []).map(val => new SaleEmployeePlanCustomer(val, this));
        }

        removeCustomer(index) {
            let self = this;
            this.customers.splice(index, 1);
        }

        addCustomer() {
            if (!this._customers) this._customers = [];
            this._customers.push(new SaleEmployeePlanCustomer({'changeInput' : false}, this));
        }

        get calculateCustomers() {
            let self = this;
            let cal = 0;
            self.customers.forEach(function (c, index) {
                if (c.customer_name || c.customer_fullname) {
                    cal = cal + 1;
                }
            });
            return cal;
        }

        get calculateCustomerCommon() {
            let self = this;
            let cusCommon = 0;
            self.customers.forEach(function (c, index) {
                if (c.changeInput) {
                } else if (!c.changeInput && c.customer_contact) {
                } else if (c.customer_id) {
                    cusCommon = cusCommon + 1;
                }
            })
            return cusCommon;
        }

        get calculateCustomerNews() {
            let self = this;
            let cusNew = 0;
            self.customers.forEach(function (c, index) {
                if (c.changeInput) {
                    cusNew = cusNew + 1;
                }
            })
            return cusNew;
        }

        get objectCalculateCustomerNews() {
            let self = this;
            let customers = [];
            self.customers.forEach(function (c, index) {
                if (c.changeInput) {
                    customers.push(c.customer_fullname);
                }
            });
            return customers;
        }
        get objectCalculateCustomerCommon() {
            let self = this;
            let customers = [];
            self.customers.forEach(function (c, index) {
                if (c.changeInput) {
                } else if (!c.changeInput && c.customer_contact) {
                } else if (c.customer_id) {
                    customers.push(c.customer_id);
                }
            });
            return customers;
        }
        get objectCalculateCustomers() {
            let self = this;
            let customers = [];
            self.customers.forEach(function (c, index) {
                if (c.customer_id) {
                    customers.push(c.customer_id);
                } else if(c.changeInput) {
                    customers.push(c.customer_fullname);
                }
            });
            return customers;
        }

        get calculateCustomerOld() {
            return this.calculateCustomers - this.calculateCustomerNews;
        }

        get cal_order_quantity() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.order_quantity) || 0);
            }, 0);
        }

        get cal_order_quantity_value() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.order_quantity_value) || 0);
            }, 0);
        }

        get cal_standard_sale() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.standard_sale) || 0);
            }, 0);
        }

        get cal_service_standard_sale() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.service_standard_sale) || 0);
            }, 0);
        }

        get cal_service_quantity() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.service_quantity) || 0);
            }, 0);
        }

        get cal_service_quantity_value() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.service_quantity_value) || 0);
            }, 0);
        }

        get cal_settlement_standard_value() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.settlement_standard_value) || 0);
            }, 0);
        }

        get cal_total_quantity() {
            return roundNumber(this.cal_order_quantity) + roundNumber(this.cal_service_quantity) ;
        }

        get cal_total_quantity_value(){
            return roundNumber(this.cal_order_quantity_value) + roundNumber(this.cal_service_quantity_value);
        }

        get cal_total_standard_value(){
            return roundNumber(this.cal_standard_sale) + roundNumber(this.cal_service_standard_sale) ;
        }

        get submit_data() {
            return {
                province_id: this.province_id || '',
                order_quantity: roundNumber(this.cal_order_quantity) || 0,
                order_quantity_value: roundNumber(this.cal_order_quantity_value) || 0,
                standard_sale: roundNumber(this.cal_standard_sale) || 0,
                customers: this.customers.map(val => val.submit_data),
                service_quantity: roundNumber(this.cal_service_quantity),
                service_quantity_value: roundNumber(this.cal_service_quantity_value),
                service_standard_sale: roundNumber(this.cal_service_standard_sale),
                settlement_standard_value:roundNumber(this.cal_settlement_standard_value),
                total_quantity:roundNumber(this.cal_total_quantity) || 0,
                total_quantity_value:roundNumber(this.cal_total_quantity_value) || 0,
                total_standard_value:roundNumber(this.cal_total_standard_value) || 0,
            }
        }
    }
</script>
