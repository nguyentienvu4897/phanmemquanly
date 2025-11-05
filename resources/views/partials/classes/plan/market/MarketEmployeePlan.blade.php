<script>
    class MarketEmployeePlan {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at'];
            this.mode = options.mode;
            this.scope = options.scope;
            this.active_tab = 0;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        set months(value) {
            if (value) this._months = value.map(val => new MarketEmployeePlanMonth(val, this));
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

        get objectCalculateSumTotalCustomerNews() {
            let self = this;
            let customer = [];
            self.months.forEach(function (c, index) {
                customer.push(c.objectCalculateTotalCustomerNews);
            });
            return customer;
        }

        get objectCalculateSumTotalCustomers() {
            let self = this;
            let customer = [];
            self.months.forEach(function (c, index) {
                customer.push(c.objectCalculateTotalCustomers);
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
                case 1: return "Đang tạo";
                case 2: return "Chờ TP duyệt";
                case 3: return "TP đã duyệt";
                case 4: return "Chờ duyệt";
                case 5: return "Đã duyệt";
                case 6: return "Đã hủy";
            }
        }

        removeMonth(index) {
            this.months.splice(index, 1);
        }

        get submit_data() {
            return {
                id: this.id,
                year: this.year,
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
