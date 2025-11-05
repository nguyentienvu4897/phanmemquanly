<script>
    class SalesCompanyEmployeePlan {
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
            if (value) this._months = value.map(val => new SalesCompanyEmployeePlanMonth(val, this));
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

        set settlement_standard_value(value) {
            this._settlement_standard_value = Number(value || 0);
        }

        get settlement_standard_value() {
            return this._settlement_standard_value;
        }

        set order_quantity(value) {
            this._order_quantity = Number(value || 0);
        }

        get order_quantity() {
            return this._order_quantity;
        }

        set order_quantity_value(value) {
            this._order_quantity_value = Number(value || 0);
        }

        get order_quantity_value() {
            return this._order_quantity_value;
        }

        set standard_sale(value) {
            this._standard_sale = Number(value || 0);
        }

        get standard_sale() {
            return this._standard_sale;
        }

        set service_quantity(value) {
            this._service_quantity = Number(value || 0);
        }

        get service_quantity() {
            return this._service_quantity;
        }

        set service_quantity_value(value) {
            this._service_quantity_value = Number(value || 0);
        }

        get service_quantity_value() {
            return this._service_quantity_value;
        }

        set service_standard_sale(value) {
            this._service_standard_sale = Number(value || 0);
        }

        get service_standard_sale() {
            return this._service_standard_sale;
        }

        set total_quantity(value) {
            this._total_quantity = Number(value || 0);
        }

        get total_quantity() {
            return this._total_quantity;
        }

        set total_quantity_value(value) {
            this._total_quantity_value = Number(value || 0);
        }

        get total_quantity_value() {
            return this._total_quantity_value;
        }

        set total_standard_sale(value) {
            this._total_standard_sale = Number(value || 0);
        }

        get total_standard_sale() {
            return this._total_standard_sale;
        }

        get submit_data() {
            return {
                sale_department_plan_id: this.id,
                company_id: this.company_id,
                department_id: this.department_id,
                order_quantity: roundNumber(this.order_quantity) || '',
                order_quantity_value: roundNumber(this.order_quantity_value) || '',
                standard_sale: roundNumber(this.standard_sale) || '',
                service_quantity: roundNumber(this.service_quantity) || '',
                service_quantity_value: roundNumber(this.service_quantity_value) || '',
                service_standard_sale: roundNumber(this.service_standard_sale) || '',
                settlement_standard_value: roundNumber(this.settlement_standard_value) || '',
                months: this.months.map(val => val.submit_data),
            }
        }
    }
</script>
