<script>
    class MarketDepartmentEmployeePlanProvince {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
            if (!this._customers) this._customers = [new MarketDepartmentPlanCustomer({}, this)];
        }

        get rowspan() {
            return this.customers.length + 2;
        }

        set province_id(value) {
            let exist = this.parent.provinces.find(val=>val.province_id == value);
            if (!exist) {
                this._province_id = value || '';
            } else {
                this._province_id = '';
            }
        }

        get province_id() {
           return this._province_id || '';
        }

        get customers() {
            return this._customers || [];
        }

        set customers(value) {
            this._customers = (value || []).map(val => new MarketDepartmentPlanCustomer(val, this));
        }

        removeCustomer(index) {
            let self = this;
            this.customers.splice(index, 1);
        }

        addCustomer() {
            if (!this._customers) this._customers = [];
            this._customers.push(new MarketDepartmentPlanCustomer({'changeInput' : false}, this));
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
                if (!c.changeInput && !c.customer_contract && c.customer_id) {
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
                if (!c.changeInput && !c.customer_contract && c.customer_id) {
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

        get cal_product_order_quantity() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur._product_order_quantity) || 0);
            }, 0);
        }

        get cal_product_order_quantity_value() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur._product_order_quantity_value) || 0);
            }, 0);
        }

        get cal_service_order_quantity() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur._service_order_quantity) || 0);
            }, 0);
        }

        get cal_service_order_quantity_value() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur._service_order_quantity_value) || 0);
            }, 0);
        }

        get submit_data() {
            return {
                province_id: this.province_id,
                product_order_quantity: roundNumber(this.cal_product_order_quantity) || 0,
                product_order_quantity_value: roundNumber(this.cal_product_order_quantity_value) || 0,
                service_order_quantity: roundNumber(this.cal_service_order_quantity) || 0,
                service_order_quantity_value: roundNumber(this.cal_service_order_quantity_value) || 0,
                customers: this.customers.map(val => val.submit_data),
            }
        }
    }
</script>
