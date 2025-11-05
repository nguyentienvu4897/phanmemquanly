<script>
    class SaleDepartmentEmployeePlanMonth {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
            if (!this._provinces) this._provinces = [new SaleDepartmentEmployeePlanProvince({}, this)];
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
            this._provinces = (value || []).map(val => new SaleDepartmentEmployeePlanProvince(val, this));
        }

        removeProvice(index) {
            let self = this;
            this.provinces.splice(index, 1);
        }


        addProvice() {
            if (!this._provinces) this._provinces = [];
            this._provinces.push(new SaleDepartmentEmployeePlanProvince({}, this));
        }

        get rowspan() {
            return (this.provinces.length + 1) + this.provinces.reduce((acc, cur) => {
                    return acc + (cur.customers.length + 1);
                }, 0) + 1;
        }

        get calculateTotalCustomers() {
            return this.objectCalculateTotalCustomers.length || 0;
        }

        get calculateTotalCustomerNews() {
            return this.objectCalculateTotalCustomerNews.length || 0;
        }

        get calculateTotalCustomerCommon() {
            return this.objectCalculateTotalCustomerCommon.length || 0;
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

        get cal_sum_order_quantity() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (roundNumber(cur.cal_order_quantity) || 0);
            }, 0);
        }

        get cal_sum_order_quantity_value() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (roundNumber(cur.cal_order_quantity_value) || 0);
            }, 0);
        }

        get cal_sum_standard_sale() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (roundNumber(cur.cal_standard_sale) || 0);
            }, 0);
        }

        get cal_sum_service_standard_sale() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (roundNumber(cur.cal_service_standard_sale) || 0);
            }, 0);
        }

        get cal_sum_service_quantity() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (roundNumber(cur.cal_service_quantity) || 0);
            }, 0);
        }

        get cal_sum_service_quantity_value() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (roundNumber(cur.cal_service_quantity_value) || 0);
            }, 0);
        }

        get cal_sum_settlement_standard_value() {
            return this.provinces.reduce((acc, cur) => {
                return acc + (roundNumber(cur.cal_settlement_standard_value) || 0);
            }, 0);
        }

        get cal_total_quantity() {
            return roundNumber(this.cal_sum_order_quantity) + roundNumber(this.cal_sum_service_quantity) ;
        }

        get cal_total_contract_value(){
            return roundNumber(this.cal_sum_order_quantity_value) + roundNumber(this.cal_sum_service_quantity_value) ;
        }

        get cal_total_standard_value(){
            return roundNumber(this.cal_sum_standard_sale) + roundNumber(this.cal_sum_service_standard_sale) ;
        }

        get submit_data() {
            return {
                month: this.month,
                settlement_standard_value: roundNumber(this.cal_sum_settlement_standard_value) || 0,
                order_quantity: roundNumber(this.cal_sum_order_quantity) || 0,
                order_quantity_value: roundNumber(this.cal_sum_order_quantity_value) || 0,
                standard_sale: roundNumber(this.cal_sum_standard_sale) || 0,
                service_quantity: roundNumber(this.cal_sum_service_quantity) || 0,
                service_quantity_value: roundNumber(this.cal_sum_service_quantity_value) || 0,
                service_standard_sale:roundNumber(this.cal_sum_service_standard_sale) || 0,
                total_quantity:roundNumber(this.cal_total_quantity) || 0,
                total_contract_value:roundNumber(this.cal_total_contract_value) || 0,
                total_standard_value:roundNumber(this.cal_total_standard_value) || 0,
                provinces: this.provinces.map(val => val.submit_data),
            }
        }
    }
</script>
