<script>
    class SalesCompanyPlan {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at'];
            this.mode = options.mode;
            this.scope = options.scope;
            this.active_tab = 0;
            this._number_customer_old = 0;
            this._number_customer_new = 0;
            this._number_customer_total = 0;
            this._number_province = 0;
            this._department_id = [];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        // set departments(value) {
        //     if (value.data) this._departments = value.data.map(val => new SalesCompanyEmployeePlan(val, this));
        //     else this._departments = [];
        // }

        set departments(value) {
            if (value) this._departments = value.map(val => new SalesCompanyEmployeePlan(val, this));
            else this._departments = [];
        }

        get departments() {
            return this._departments || [];
        }

        get department_id() {
            return this._department_id || [];
        }

        set department_id(value) {
            this._department_id = [...new Set(value)];
        }

        get total_number_employee() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.total_number_employee || 0);
            }, 0);
        }

        get total_number_employee_new() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.number_employee_new || 0);
            }, 0);
        }

        get total_number_province() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.number_province || 0);
            }, 0);
        }


        get total_number_customer_common() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.number_customer_common || 0);
            }, 0);
        }

        get total_number_customer() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.total_number_customer || 0);
            }, 0);
        }


        get total_number_customer_new() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.number_customer_new || 0);
            }, 0);
        }

        get sum_order_quantity() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.order_quantity || 0);
            }, 0);
        }

        get sum_order_quantity_value() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.order_quantity_value || 0);
            }, 0);
        }

        get sum_standard_sale() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.standard_sale || 0);
            }, 0);
        }

        get sum_settlement_standard_value() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.settlement_standard_value || 0);
            }, 0);
        }

        get sum_service_quantity() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.service_quantity || 0);
            }, 0);
        }

        get sum_service_quantity_value() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.service_quantity_value || 0);
            }, 0);
        }

        get sum_service_standard_sale() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.service_standard_sale || 0);
            }, 0);
        }

        get sum_total_quantity() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.total_quantity || 0);
            }, 0);
        }

        get sum_total_quantity_value() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.total_quantity_value || 0);
            }, 0);
        }

        get sum_total_standard_sale() {
            return this.departments.reduce((acc, cur) => {
                return acc + (cur.total_standard_sale || 0);
            }, 0);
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
                number_employee_old: this.total_number_employee - this.total_number_employee_new,
                number_employee_new: this.total_number_employee_new,
                number_province: this.total_number_province,
                number_customer_common: this.total_number_customer_common,
                number_customer_old: this.total_number_customer - this.total_number_customer_new,
                number_customer_new: this.total_number_customer_new,
                order_quantity: roundNumber(this.sum_order_quantity) || '',
                order_quantity_value: roundNumber(this.sum_order_quantity_value) || '',
                standard_sale: roundNumber(this.sum_standard_sale) || '',
                service_quantity: roundNumber(this.sum_service_quantity) || '',
                service_quantity_value: roundNumber(this.sum_service_quantity_value) || '',
                service_standard_sale: roundNumber(this.sum_service_standard_sale) || '',
                settlement_standard_value: roundNumber(this.sum_settlement_standard_value) || '',
                departments: this.departments.map(val => val.submit_data),
            }
        }
    }
</script>
