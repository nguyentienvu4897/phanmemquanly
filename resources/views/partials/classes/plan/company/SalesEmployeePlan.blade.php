<script>
    class SalesEmployeePlan {
        constructor(form, options) {
			this.no_set = ['created_at'];
            this.scope = options.scope;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        set employees(value) {
            if (value) this._employees = value.map(val => new SalesEmployeeSubPlan(val, this));
            else this._employees = [];
        }

        get employees() {
            return this._employees || [];
        }

        get sum_order_quantity() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.order_quantity || 0);
            }, 0);
        }

        get sum_settlement_standard_value() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.settlement_standard_value || 0);
            }, 0);
        }

        get sum_order_quantity_value() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.order_quantity_value || 0);
            }, 0);
        }

        get sum_standard_sale() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.standard_sale || 0);
            }, 0);
        }

        get sum_service_quantity() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.service_quantity || 0);
            }, 0);
        }

        get sum_service_quantity_value() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.service_quantity_value || 0);
            }, 0);
        }

        get sum_service_standard_sale() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.service_standard_sale || 0);
            }, 0);
        }

        get sum_quantity_total() {
            return roundNumber(this.sum_order_quantity) + roundNumber(this.sum_service_order_quantity);
        }

        get sum_quantity_value_total() {
            return roundNumber(this.sum_order_quantity_value) + roundNumber(this.sum_service_order_quantity_value);
        }

        get sum_standard_value() {
            return roundNumber(this.sum_standard_sale) + roundNumber(this.sum_service_standard_sale);
        }

        get submit_data() {
            return {
                sale_employee_plan_customer_id: this.sale_employee_plan_customer_id,
                employees: this.employees.map(val => val.submit_data),
            }
        }
    }
</script>
