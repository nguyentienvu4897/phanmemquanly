<script>
    class SaleDepartmentPlan {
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

        set sales(value) {
            if (value) this._sales = value.map(val => new SaleDepartmentEmployeePlan(val, this));
            else this._sales = [];
        }

        get sales() {
            return this._sales || [];
        }

        set departments(value) {
            if (value) this._departments = value.map(val => new SaleDepartmentEmployeePlan(val, this));
            else this._departments = [];
        }

        get departments() {
            return this._departments || [];
        }

        addSales(k) {
            if (!this._sales) this._sales = [];
            let number = (k == 0) ? k + 1 : k + 1 - this.count_sales;
            this._sales.push(new SaleDepartmentEmployeePlan({'fullname' : 'Nhân sự mới ' + number, 'months' : this.months ,   'changeInput': true}, this));
        }

        removeSales(index) {
            let self = this;
            this.sales.splice(index, 1);
        }

        get calculateEmployees() {
            return this.sales.length || 0;
        }

        get calculateEmployeesNews() {
            let self = this;
            let empNew = 0;
            self.sales.forEach(function (s, index) {
                if (!s.employee_id) {
                    empNew = empNew + 1;
                }
            })
            return empNew;
        }

        get totalEmployee(){
            return roundNumber(this.calculateEmployees || 0) + this.calculateEmployeesNews;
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
            let cold = this.sales.reduce((acc, cur) => {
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
            self.sales.forEach(function (c, index) {
                province.push(c.calculateSumObjectTotalProvices);
            });
            return province;
        }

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

        get cal_d_sum_order_quantity() {
            return this.sales.reduce((acc, cur) => {
                return acc + (cur.cal_sum_employee_order_quantity || 0);
            }, 0);
        }

        get cal_d_sum_order_quantity_value() {
            return this.sales.reduce((acc, cur) => {
                return acc + (cur.cal_sum_employee_order_quantity_value || 0);
            }, 0);
        }

        get cal_d_sum_standard_sale() {
            return this.sales.reduce((acc, cur) => {
                return acc + (cur.cal_sum_employee_standard_sale || 0);
            }, 0);
        }

        get cal_d_sum_service_quantity() {
            return this.sales.reduce((acc, cur) => {
                return acc + (cur.cal_sum_employee_service_quantity || 0);
            }, 0);
        }

        get cal_d_sum_service_quantity_value() {
            return this.sales.reduce((acc, cur) => {
                return acc + (cur.cal_sum_employee_service_quantity_value || 0);
            }, 0);
        }

        get cal_d_sum_service_standard_sale() {
            return this.sales.reduce((acc, cur) => {
                return acc + (cur.cal_sum_employee_service_standard_sale || 0);
            }, 0);
        }

        get cal_d_sum_settlement_standard_value() {
            return this.sales.reduce((acc, cur) => {
                return acc + (cur.cal_sum_employee_settlement_standard_value || 0);
            }, 0);
        }

        get cal_d_sum_quantity_total() {
            return roundNumber(this.cal_d_sum_service_quantity) + roundNumber(this.cal_d_sum_order_quantity);
        }

        get cal_d_sum_quantity_value_total() {
            return roundNumber(this.cal_d_sum_order_quantity_value) + roundNumber(this.cal_d_sum_service_quantity_value);
        }

        get cal_d_sum_standard_value_total() {
            return roundNumber(this.cal_d_sum_standard_sale) + roundNumber(this.cal_d_sum_service_standard_sale);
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
                id: this.id || '',
                year: this.year,
                department_id: this.department_id,
                settlement_standard_value: roundNumber(this.cal_d_sum_settlement_standard_value) || 0,
                order_quantity: roundNumber(this.cal_d_sum_order_quantity) || 0,
                order_quantity_value: roundNumber(this.cal_d_sum_order_quantity_value) || 0,
                standard_sale: roundNumber(this.cal_d_sum_standard_sale) || 0,
                service_quantity: roundNumber(this.cal_d_sum_service_quantity) || 0,
                service_quantity_value: roundNumber(this.cal_d_sum_service_quantity_value) || 0,
                service_standard_sale: roundNumber(this.cal_d_sum_service_standard_sale) || 0,
                total_quantity: roundNumber(this.cal_d_sum_quantity_total) || 0,
                total_contract_value: roundNumber(this.cal_d_sum_quantity_value_total) || 0,
                total_standard_value: roundNumber(this.cal_d_sum_standard_value_total) || 0,
                number_customer_old: this._number_customer_total - this._number_customer_new,
                number_customer_new: this._number_customer_new,
                number_province: this._number_province,
                number_customer_common: this._number_customer_common,
                sales: this.sales.map(val => val.submit_data),
            }
        }
    }
</script>
