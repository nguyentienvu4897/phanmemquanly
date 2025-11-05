<script>
    class SalesCompanyEmployeePlanProvince {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
            if (!this._customers) this._customers = [new SalesCompanyPlanCustomer({}, this)];
        }

        get rowspan() {
            return this.customers.length + 2;
        }

        get customers() {
            return this._customers || [];
        }

        set customers(value) {
            this._customers = (value || []).map(val => new SalesCompanyPlanCustomer(val, this));
        }

        removeCustomer(index) {
            let self = this;
            this.customers.splice(index, 1);
        }

        addCustomer() {
            if (!this._customers) this._customers = [];
            this._customers.push(new SalesCompanyPlanCustomer({'changeInput' : false}, this));
        }

        get calculateCustomers() {
            return this.customers.length || 0;
        }

        get calculateCustomerCommon() {
            let self = this;
            let cusCommon = 0;
            self.customers.forEach(function (c, index) {
                if (!c.changeInput && !c.customer_contact) {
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

        get calculateCustomerOld() {
            return this.calculateCustomers - this.calculateCustomerNews;
        }

        get cal_product_order_quantity() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.product_order_quantity) || 0);
            }, 0);
        }

        get cal_product_order_quantity_value() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.product_order_quantity_value) || 0);
            }, 0);
        }

        get cal_service_order_quantity() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.service_order_quantity) || 0);
            }, 0);
        }

        get cal_service_order_quantity_value() {
            return this.customers.reduce((acc, cur) => {
                return acc + (roundNumber(cur.service_order_quantity_value) || 0);
            }, 0);
        }

        get submit_data() {
            return {
                province_id: this.province_id,
                sale_employee_plan_province_id: this.sale_employee_plan_province_id,
                order_quantity: roundNumber(this.order_quantity) || '',
                order_quantity_value: roundNumber(this.order_quantity_value) || '',
                standard_sale: roundNumber(this.standard_sale) || '',
                service_quantity: roundNumber(this.service_quantity) || '',
                service_quantity_value: roundNumber(this.service_quantity_value) || '',
                service_standard_sale: roundNumber(this.service_standard_sale) || '',
                settlement_standard_value: roundNumber(this.settlement_standard_value) || '',
                customers: this.customers.map(val => val.submit_data),
            }
        }
    }
</script>
