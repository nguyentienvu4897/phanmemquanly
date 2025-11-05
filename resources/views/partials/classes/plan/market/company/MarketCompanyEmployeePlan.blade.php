<script>
    class MarketCompanyEmployeePlan {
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
            if (value) this._months = value.map(val => new MarketCompanyEmployeePlanMonth(val, this));
            else this._months = [];
        }

        get months() {
            return this._months || [];
        }

        get total_number_employee() {
            return roundNumber(this.number_employee_old) + roundNumber(this.number_employee_new);
        }

        set number_employee_new(value) {
            this._number_employee_new = value
        }

        get number_employee_new() {
            return roundNumber(this._number_employee_new);
        }

        set number_province(value) {
            this._number_province = value
        }

        get number_province() {
            return roundNumber(this._number_province);
        }

        set number_customer_common(value) {
            this._number_customer_common = value
        }

        get number_customer_common() {
            return roundNumber(this._number_customer_common);
        }

        get total_number_customer() {
            return roundNumber(this.number_customer_old) + roundNumber(this.number_customer_new);
        }

        set number_customer_new(value) {
            this._number_customer_new = value
        }

        get number_customer_new() {
            return roundNumber(this._number_customer_new);
        }

        get rowspan() {
            return this.months.reduce((acc, cur) => {
                return acc + (cur.rowspan || 0);
            }, 0) + 1;
        }

        set product_order_quantity(value) {
            this._product_order_quantity = Number(value || 0);
        }

        get product_order_quantity() {
            return this._product_order_quantity;
        }

        set product_order_quantity_value(value) {
            this._product_order_quantity_value = Number(value || 0);
        }

        get product_order_quantity_value() {
            return this._product_order_quantity_value;
        }

        set service_order_quantity(value) {
            this._service_order_quantity = Number(value || 0);
        }

        get service_order_quantity() {
            return this._service_order_quantity;
        }

        set service_order_quantity_value(value) {
            this._service_order_quantity_value = Number(value || 0);
        }

        get service_order_quantity_value() {
            return this._service_order_quantity_value;
        }

        set total_order_quantity(value) {
            this._total_order_quantity = Number(value || 0);
        }

        get total_order_quantity() {
            return this._total_order_quantity;
        }

        set total_order_quantity_value(value) {
            this._total_order_quantity_value = Number(value || 0);
        }

        get total_order_quantity_value() {
            return this._total_order_quantity_value;
        }

        get submit_data() {
            return {
                market_department_plan_id: this.id,
                department_id: this.department_id,
                product_order_quantity: roundNumber(this.product_order_quantity) || 0,
                product_order_quantity_value: roundNumber(this.product_order_quantity_value) || 0,
                service_order_quantity: roundNumber(this.service_order_quantity) || 0,
                service_order_quantity_value: roundNumber(this.service_order_quantity_value) || 0,
                total_order_quantity: roundNumber(this.total_order_quantity) || 0,
                total_order_quantity_value: roundNumber(this.total_order_quantity_value) || 0,
               // months: this.months.map(val => val.submit_data),
            }
        }

        get submit_data_market() {
            return {
                market_department_plan_id: this.id,
                department_id: this.department_id,
                product_order_quantity: roundNumber(this.product_order_quantity) || 0,
                product_order_quantity_value: roundNumber(this.product_order_quantity_value) || 0,
                service_order_quantity: roundNumber(this.service_order_quantity) || 0,
                service_order_quantity_value: roundNumber(this.service_order_quantity_value) || 0,
                total_order_quantity: roundNumber(this.total_order_quantity) || 0,
                total_order_quantity_value: roundNumber(this.total_order_quantity_value) || 0,
                months: this.months.map(val => val.submit_data),
            }
        }
    }
</script>
