<script>
    class MarketDepartmentEmployeePlanMonth {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
            if (!this._provinces) this._provinces = [new MarketDepartmentEmployeePlanProvince({}, this)];
        }

        get month() {
            return this._month;
        }

        set month(value) {
            this._month = Number(value || 0);
        }

        get provinces() {
            return this._provinces || [];
        }

        set provinces(value) {
            this._provinces = (value || []).map(val => new MarketDepartmentEmployeePlanProvince(val, this));
        }

        removeProvice(index) {
            let self = this;
            this.provinces.splice(index, 1);
        }

        addProvice() {
            if (!this._provinces) this._provinces = [];
            this._provinces.push(new MarketDepartmentEmployeePlanProvince({}, this));
        }

        get rowspan() {
            return (this.provinces.length + 1) + this.provinces.reduce((acc, cur) => {
                    return acc + (cur.customers.length + 1);
                }, 0) + 1;
        }

        get calculateTotalCustomers() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (cur.calculateCustomers || 0);
            }, 0);
        }

        get calculateTotalCustomerNews() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (cur.calculateCustomerNews || 0);
            }, 0);
        }

        get calculateTotalCustomerCommon() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (cur.calculateCustomerCommon || 0);
            }, 0);
        }

        get calculateTotalCustomerOld() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (cur.calculateCustomerOld || 0);
            }, 0);
        }

        get objectCalculateTotalCustomerNewsChid() {
            let self = this;
            let customer = [];
            self.provinces.forEach(function (c, index) {
                customer.push(c.objectCalculateCustomerNews);
            });
            return customer;
        }

        get objectCalculateTotalCustomerCommonChid() {
            let self = this;
            let customer = [];
            self.provinces.forEach(function (c, index) {
                customer.push(c.objectCalculateCustomerCommon);
            });
            return customer;
        }
        get objectCalculateTotalCustomersChid() {
            let self = this;
            let customer = [];
            self.provinces.forEach(function (c, index) {
                customer.push(c.objectCalculateCustomers);
            });
            return customer;
        }

        get objectCalculateTotalCustomerNews() {
            let data = this.objectCalculateTotalCustomerNewsChid;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray;
        }

        get objectCalculateTotalCustomerCommon() {
            let data = this.objectCalculateTotalCustomerCommonChid;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray;
        }

        get objectCalculateTotalCustomers() {
            let data = this.objectCalculateTotalCustomersChid;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray;
        }

        get calculateTotalProvices() {
            let self = this;
            let cal = 0;
            self.provinces.forEach(function (c, index) {
                if (c.province_id) {
                    cal = cal + 1;
                }
            });
            return cal;
        }

        get objectTotalProvices() {
            let self = this;
            let province = [];
            self.provinces.forEach(function (c, index) {
                province.push(c.province_id);
            });
            return province;
        }

        get cal_total_product_order_quantity() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (cur.cal_product_order_quantity || 0);
            }, 0);
        }

        get cal_total_product_order_quantity_value() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (cur.cal_product_order_quantity_value || 0);
            }, 0);
        }

        get cal_total_service_order_quantity() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (cur.cal_service_order_quantity || 0);
            }, 0);
        }

        get cal_total_service_order_quantity_value() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (cur.cal_service_order_quantity_value || 0);
            }, 0);
        }

        get cal_total_quantity_total() {
            return roundNumber(this.cal_total_product_order_quantity) + roundNumber(this.cal_total_service_order_quantity);
        }

        get cal_total_quantity_value_total() {
            return roundNumber(this.cal_total_product_order_quantity_value) + roundNumber(this.cal_total_service_order_quantity_value);
        }

        get submit_data() {
            return {
                month: this.month,
                product_order_quantity: roundNumber(this.cal_total_product_order_quantity) || 0,
                product_order_quantity_value: roundNumber(this.cal_total_product_order_quantity_value) || 0,
                service_order_quantity: roundNumber(this.cal_total_service_order_quantity) || 0,
                service_order_quantity_value: roundNumber(this.cal_total_service_order_quantity_value) || 0,
                total_order_quantity: roundNumber(this.cal_total_quantity_total) || 0,
                total_order_quantity_value: roundNumber(this.cal_total_quantity_value_total) || 0,
                provinces: this.provinces.map(val => val.submit_data),
            }
        }
    }
</script>
