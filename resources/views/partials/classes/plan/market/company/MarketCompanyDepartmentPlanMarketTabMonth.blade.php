<script>
    class MarketCompanyDepartmentPlanMarketTabMonth {
        constructor(form, parent) {
			this.no_set = ['created_at'];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get NumberCustomer() {
            return roundNumber(this.customer_names.length).toLocaleString('en') || 0;
        }

        get department_ids() {
            return this._department_ids || [];
        }

        set department_ids(value) {
            if (value) {
                let dataArray = Object.values(value);
                    this._department_ids = dataArray.map(val => new MarketCompanyDepartmentPlanMarketTabMonth(val, this));
            }
        }

        set markets(value) {
            if (value) this._markets = value.map(val => new MarketCompanyEmployeePlan(val, this));
            else this._markets = [];
        }

        get markets() {
            return this._markets || [];
        }

        removeEmployees(index) {
            let self = this;
            this.markets.splice(index, 1);
        }

        addEmployees(k) {
            if (!this._markets) this._markets = [];
            let number = (k == 0) ? k + 1 : k + 1 - this.count_markets;
            this._markets.push(new MarketCompanyDepartmentPlan({'fullname' : 'Nhân sự mới ' + number, 'months' : this.months}, this));
        }

        get calculateDSumTotalCustomers() {
            let ctotal = this.markets.reduce((acc, cur) => {
                return acc + (cur.calculateSumTotalCustomers || 0);
            }, 0);
            this._number_customer_total = ctotal;
            return ctotal;
        }

        get calculateDSumTotalCustomerNews() {
            let cnews = this.markets.reduce((acc, cur) => {
                return acc + (cur.calculateSumTotalCustomerNews || 0);
            }, 0);
            this._number_customer_new = cnews;
            return cnews;
        }

        get calculateDSumTotalCustomerOld() {
            let cold = this.markets.reduce((acc, cur) => {
                return acc + (cur.calculateSumTotalCustomerOld || 0);
            }, 0);
            this._number_customer_old = cold;
            return cold;
        }

        get calculateDSumTotalProvices() {
            let cpro = this.markets.reduce((acc, cur) => {
                return acc + (cur.calculateSumTotalProvices || 0);
            }, 0);
            this._number_province = cpro;
            return cpro;
        }

        get calculateDSumTotalCustomerCommon() {
            let ccom = this.markets.reduce((acc, cur) => {
                return acc + (cur.calculateSumTotalCustomerCommon || 0);
            }, 0);
            this._number_customer_common = ccom;
            return ccom;
        }

        get cal_d_sum_product_order_quantity() {
            return this.markets.reduce((acc, cur) => {
                return acc + (cur.cal_sum_product_order_quantity || 0);
            }, 0);
        }

        get cal_d_sum_product_order_quantity_value() {
            return this.markets.reduce((acc, cur) => {
                return acc + (cur.cal_sum_product_order_quantity_value || 0);
            }, 0);
        }

        get cal_d_sum_service_order_quantity() {
            return this.markets.reduce((acc, cur) => {
                return acc + (cur.cal_sum_service_order_quantity || 0);
            }, 0);
        }

        get cal_d_sum_service_order_quantity_value() {
            return this.markets.reduce((acc, cur) => {
                return acc + (cur.cal_sum_service_order_quantity_value || 0);
            }, 0);
        }

        get cal_d_sum_quantity_total() {
            return roundNumber(this.cal_d_sum_service_order_quantity) + roundNumber(this.cal_d_sum_product_order_quantity);
        }

        get cal_d_sum_quantity_value_total() {
            return roundNumber(this.cal_d_sum_product_order_quantity_value) + roundNumber(this.cal_d_sum_service_order_quantity_value);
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
                markets: this.markets.map(val => val.submit_data),
            }
        }
    }
</script>
