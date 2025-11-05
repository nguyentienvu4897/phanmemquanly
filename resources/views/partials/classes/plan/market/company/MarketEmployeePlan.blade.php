<script>
    class MarketEmployeePlan {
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
            if (value) this._employees = value.map(val => new MarketEmployeeSubPlan(val, this));
            else this._employees = [];
        }

        get employees() {
            return this._employees || [];
        }

        get sum_product_order_quantity() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.product_order_quantity || 0);
            }, 0);
        }

        get sum_product_order_quantity_value() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.product_order_quantity_value || 0);
            }, 0);
        }

        get sum_service_order_quantity() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.service_order_quantity || 0);
            }, 0);
        }

        get sum_service_order_quantity_value() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.service_order_quantity_value || 0);
            }, 0);
        }

        get sum_quantity_total() {
            return roundNumber(this.sum_product_order_quantity) + roundNumber(this.sum_service_order_quantity);
        }

        get sum_quantity_value_total() {
            return roundNumber(this.sum_product_order_quantity_value) + roundNumber(this.sum_service_order_quantity_value);
        }

        get submit_data() {
            return {
                market_employee_plan_customer_id: this.market_employee_plan_customer_id,
                employees: this.employees.map(val => val.submit_data),
            }
        }
    }
</script>
