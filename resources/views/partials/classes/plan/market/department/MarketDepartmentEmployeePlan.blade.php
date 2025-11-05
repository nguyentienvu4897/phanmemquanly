<script>
    class MarketDepartmentEmployeePlan {
        constructor(form, parent) {
			this.no_set = ['created_at'];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        set months(value) {
            if (value) this._months = value.map(val => new MarketDepartmentEmployeePlanMonth(val, this));
            else this._months = [];
        }

        get months() {
            return this._months || [];
        }

        get calculateSumTotalCustomers() {
            let data = this.objectCalculateSumTotalCustomers;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray.length;
        }

        get objectCalculateSumTotalCustomersAry() {
            let data = this.objectCalculateSumTotalCustomers;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray;
        }

        get objectCalculateSumTotalCustomers() {
            let self = this;
            let customer = [];
            self.months.forEach(function (c, index) {
                customer.push(c.objectCalculateTotalCustomers);
            });
            return customer;
        }

        get calculateSumTotalCustomerNews() {
            let data = this.objectCalculateSumTotalCustomerNews;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray.length;
        }

        get calculateSumTotalCustomerNewsAry() {
            let data = this.objectCalculateSumTotalCustomerNews;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray;
        }

        get objectCalculateSumTotalCustomerNews() {
            let self = this;
            let customer = [];
            self.months.forEach(function (c, index) {
                customer.push(c.objectCalculateTotalCustomerNews);
            });
            return customer;
        }

        get calculateSumTotalCustomerOld() {
            return this.months.reduce((acc, cur) => {
                return acc + (cur.calculateTotalCustomerOld || 0);
            }, 0);
        }

        get calculateSumTotalProvices() {
            let data = this.objectSumTotalProvices;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray.length;
        }

        get calculateSumObjectTotalProvices() {
            let data = this.objectSumTotalProvices;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray;
        }

        get objectSumTotalProvices() {
            let self = this;
            let province = [];
            self.months.forEach(function (c, index) {
                province.push(c.objectTotalProvices);
            });
            return province;
        }

        get calculateSumTotalCustomerCommon() {
            let data = this.objectCalculateSumTotalCustomerCommon;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray.length;
        }

        get calculateSumTotalCustomerAry() {
            let data = this.objectCalculateSumTotalCustomerCommon;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            return uniqueValuesArray;
        }

        get objectCalculateSumTotalCustomerCommon() {
            let self = this;
            let customer = [];
            self.months.forEach(function (c, index) {
                customer.push(c.objectCalculateTotalCustomerCommon);
            });
            return customer;
        }

        get cal_sum_product_order_quantity() {
            return this.months.reduce((acc, cur) => {
                return acc + (cur.cal_total_product_order_quantity || 0);
            }, 0);
        }

        get cal_sum_product_order_quantity_value() {
            return this.months.reduce((acc, cur) => {
                return acc + (cur.cal_total_product_order_quantity_value || 0);
            }, 0);
        }

        get cal_sum_service_order_quantity() {
            return this.months.reduce((acc, cur) => {
                return acc + (cur.cal_total_service_order_quantity || 0);
            }, 0);
        }

        get cal_sum_service_order_quantity() {
            return this.months.reduce((acc, cur) => {
                return acc + (cur.cal_total_service_order_quantity || 0);
            }, 0);
        }

        get cal_sum_service_order_quantity_value() {
            return this.months.reduce((acc, cur) => {
                return acc + (cur.cal_total_service_order_quantity_value || 0);
            }, 0);
        }

        get cal_sum_quantity_total() {
            return roundNumber(this.cal_sum_service_order_quantity) + roundNumber(this.cal_sum_product_order_quantity);
        }

        get cal_sum_quantity_value_total() {
            return roundNumber(this.cal_sum_product_order_quantity_value) + roundNumber(this.cal_sum_service_order_quantity_value);
        }

        get status_value() {
            switch(this.status) {
                case 1: return "Đã duyệt";
                case 2: return "Chờ duyệt";
                case 3: return "Đang tạo";
                case 4: return "Đã tổng hợp";
                case 5: return "Được duyệt mua";
                case 6: return "Chờ TP duyệt";
            }
        }

        removeMonth(index) {
            this.months.splice(index, 1);
        }

        get rowspan() {
            return this.months.reduce((acc, cur) => {
                return acc + (cur.rowspan || 0);
            }, 0) + 1;
        }

        get submit_data() {
            return {
                year: this.year,
                fullname: this.fullname,
                market_employee_plan_id: this.id,
                employee_id: this.employee_id,
                product_order_quantity: roundNumber(this.cal_sum_product_order_quantity) || 0,
                product_order_quantity_value: roundNumber(this.cal_sum_product_order_quantity_value) || 0,
                service_order_quantity: roundNumber(this.cal_sum_service_order_quantity) || 0,
                service_order_quantity_value: roundNumber(this.cal_sum_service_order_quantity_value) || 0,
                total_order_quantity: roundNumber(this.cal_sum_quantity_total) || 0,
                total_order_quantity_value: roundNumber(this.cal_sum_quantity_value_total) || 0,
                months: this.months.map(val => val.submit_data),
            }
        }
    }
</script>
