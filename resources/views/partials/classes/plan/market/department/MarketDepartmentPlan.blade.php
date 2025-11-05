<script>
    class MarketDepartmentPlan {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at'];
            this.mode = options.mode;
            this.scope = options.scope;
            this.active_tab = 0;
            this._number_customer_old = 0;
            this._number_customer_new = 0;
            this._number_customer_total = 0;
            this._number_province = 0;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        set departments(value) {
            if (value) this._departments = value.map(val => new MarketDepartmentEmployeePlan(val, this));
            else this._departments = [];
        }

        get departments() {
            return this._departments || [];
        }

        addEmployees(k) {
            if (!this._departments) this._departments = [];
            let number = (k == 0) ? k + 1 : k + 1 - this.count_departments;
            this._departments.push(new MarketDepartmentEmployeePlan({'employee_id' : null, 'fullname' : 'Nhân sự mới ' + number, 'months' : this.months}, this));
        }

        removeEmployees(index) {
            let self = this;
            this.departments.splice(index, 1);
        }

        get calculateDSumTotalCustomers() {
            let data = this.objectCalculateDSumTotalCustomers;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            let ctotal = uniqueValuesArray.length;
            this._number_customer_total = ctotal;
            return ctotal;
        }

        get objectCalculateDSumTotalCustomers() {
            let self = this;
            let customer = [];
            self.departments.forEach(function (c, index) {
                customer.push(c.objectCalculateSumTotalCustomersAry);
            });
            return customer;
        }

        get calculateDSumTotalCustomerNews() {
            let data = this.objectCalculateDSumTotalCustomerNews;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            let cnews = uniqueValuesArray.length;
            this._number_customer_new = cnews;
            return cnews;
        }

        get objectCalculateDSumTotalCustomerNews() {
            let self = this;
            let customer = [];
            self.departments.forEach(function (c, index) {
                customer.push(c.calculateSumTotalCustomerNewsAry);
            });
            return customer;
        }

        get calculateDSumTotalCustomerOld() {
            let cold = this.departments.reduce((acc, cur) => {
                return acc + (cur.calculateSumTotalCustomerOld || 0);
            }, 0);
            this._number_customer_old = cold;
            return cold;
        }

        get calculateDSumTotalProvices() {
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
            self.departments.forEach(function (c, index) {
                province.push(c.calculateSumObjectTotalProvices);
            });
            return province;
        }

        // get calculateDSumTotalProvices() {
        //     let cpro = this.departments.reduce((acc, cur) => {
        //         return acc + (cur.calculateSumTotalProvices || 0);
        //     }, 0);
        //     this._number_province = cpro;
        //     return cpro;
        // }

        get calculateDSumTotalCustomerCommon() {
            let data = this.objectCalculateDSumTotalCustomerCommon;
            let uniqueValuesArray = data.flatMap(function(subArray) {
                return subArray;
            }).filter(function(value) {
                return value !== null && value !== '';
            }).filter(function(value, index, self) {
                return self.indexOf(value) === index;
            });
            let ccom = uniqueValuesArray.length;
            this._number_customer_common = ccom;
            return ccom;
        }

        get objectCalculateDSumTotalCustomerCommon() {
            let self = this;
            let customer = [];
            self.departments.forEach(function (c, index) {
                customer.push(c.calculateSumTotalCustomerAry);
            });
            return customer;
        }

        get cal_d_sum_product_order_quantity() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.cal_sum_product_order_quantity || 0);
            }, 0);
        }

        get cal_d_sum_product_order_quantity_value() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.cal_sum_product_order_quantity_value || 0);
            }, 0);
        }

        get cal_d_sum_service_order_quantity() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.cal_sum_service_order_quantity || 0);
            }, 0);
        }

        get cal_d_sum_service_order_quantity_value() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.cal_sum_service_order_quantity_value || 0);
            }, 0);
        }

        get cal_d_sum_quantity_total() {
            return roundNumber(this.cal_d_sum_service_order_quantity) + roundNumber(this.cal_d_sum_product_order_quantity);
        }

        get cal_d_sum_quantity_value_total() {
            return roundNumber(this.cal_d_sum_product_order_quantity_value) + roundNumber(this.cal_d_sum_service_order_quantity_value);
        }
        
        get status_value() {
            switch(this.status) {
                case 1: return "Đang tạo";
                case 2: return "Chờ duyệt";
                case 3: return "Đã duyệt";
                case 5: return "Hủy";
            }
        }

        get submit_data() {
            return {
                id: this.id,
                year: this.year,
                department_id: this.department_id,
                product_order_quantity: roundNumber(this.cal_d_sum_product_order_quantity) || 0,
                product_order_quantity_value: roundNumber(this.cal_d_sum_product_order_quantity_value) || 0,
                service_order_quantity: roundNumber(this.cal_d_sum_service_order_quantity) || 0,
                service_order_quantity_value: roundNumber(this.cal_d_sum_service_order_quantity_value) || 0,
                total_order_quantity: roundNumber(this.cal_d_sum_quantity_total) || 0,
                total_order_quantity_value: roundNumber(this.cal_d_sum_quantity_value_total) || 0,
                number_customer_old: this._number_customer_total - this._number_customer_new,
                number_customer_new: this._number_customer_new,
                number_province: this._number_province,
                number_customer_common: this._number_customer_common,
                departments: this.departments.map(val => val.submit_data),
            }
        }
    }
</script>
