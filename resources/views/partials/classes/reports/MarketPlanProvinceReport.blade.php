
<script>
    class MarketPlanProvinceReport {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }


         //customer & employee
         set e_number_customer_common(value) {
            this._e_number_customer_common = parseInt(value);
        }

         get e_number_customer_common() {
            return this._e_number_customer_common ? roundNumber(Number(this._e_number_customer_common)).toLocaleString('en') : '-';
        }

        set e_number_customer_following(value) {
            this._e_number_customer_following = parseInt(value);
        }

        get e_number_customer_following() {
            return this._e_number_customer_following ? roundNumber(Number(this._e_number_customer_following)).toLocaleString('en') : '-';
        }

        set e_number_customer_new(value) {
            this._e_number_customer_new = parseInt(value);
        }

        get e_number_customer_new() {
            return this._e_number_customer_new ? roundNumber(Number(this._e_number_customer_new)).toLocaleString('en') : '-';
        }

        set e_number_employee_new(value) {
            this._e_number_employee_new = parseInt(value);
        }

        get e_number_employee_new() {
            return this._e_number_employee_new ? roundNumber(Number(this._e_number_employee_new)).toLocaleString('en') : '-';
        }

        set e_number_province(value) {
            this._e_number_province = parseInt(value);
        }

        get e_number_province() {
            return this._e_number_province ? roundNumber(Number(this._e_number_province)).toLocaleString('en') : '-';
        }

        set e_total_number_customer(value) {
            this._e_total_number_customer = parseInt(value);
        }

        get e_total_number_customer() {
            return this._e_total_number_customer ? roundNumber(Number(this._e_total_number_customer)).toLocaleString('en') : '-';
        }

        set e_total_number_employee(value) {
            this._e_total_number_employee = parseInt(value);
        }

        get e_total_number_employee() {
            return this._e_total_number_employee ? roundNumber(Number(this._e_total_number_employee)).toLocaleString('en') : '-';
        }

        set number_customer_common(value) {
            this._number_customer_common = parseInt(value);
        }

        get number_customer_common() {
            return this._number_customer_common ? roundNumber(Number(this._number_customer_common)).toLocaleString('en') : '-';
        }

        set number_customer_following(value) {
            this._number_customer_following = parseInt(value);
        }

        get number_customer_following() {
            return this._number_customer_following ? roundNumber(Number(this._number_customer_following)).toLocaleString('en') : '-';
        }

        set number_customer_new(value) {
            this._number_customer_new = parseInt(value);
        }

        get number_customer_new() {
            return this._number_customer_new ? roundNumber(Number(this._number_customer_new)).toLocaleString('en') : '-';
        }

        set number_employee_new(value) {
            this._number_employee_new = parseInt(value);
        }

        get number_employee_new() {
            return this._number_employee_new ? roundNumber(Number(this._number_employee_new)).toLocaleString('en') : '-';
        }

        set number_province(value) {
            this._number_province = parseInt(value);
        }

        get number_province() {
            return this._number_province ? roundNumber(Number(this._number_province)).toLocaleString('en') : '-';
        }

        set total_number_customer(value) {
            this._total_number_customer = parseInt(value);
        }

        get total_number_customer() {
            return this._total_number_customer ? roundNumber(Number(this._total_number_customer)).toLocaleString('en') : '-';
        }

        //element
        set e_product_order_quantity(value) {
            this._e_product_order_quantity = parseInt(value);
        }

        get e_product_order_quantity() {
            return this._e_product_order_quantity ? roundNumber(Number(this._e_product_order_quantity)).toLocaleString('en') : '-';
        }

        set e_product_order_quantity_value(value) {
            this._e_product_order_quantity_value = parseInt(value);
        }

        get e_product_order_quantity_value() {
            return this._e_product_order_quantity_value ? roundNumber(Number(this._e_product_order_quantity_value)).toLocaleString('en') : '-';
        }

        set e_service_order_quantity(value) {
            this._e_service_order_quantity = parseInt(value);
        }

        get e_service_order_quantity() {
            return this._e_service_order_quantity ? roundNumber(Number(this._e_service_order_quantity)).toLocaleString('en') : '-';
        }

        set e_service_order_quantity_value(value) {
            this._e_service_order_quantity_value = parseInt(value);
        }

        get e_service_order_quantity_value() {
            return false ? roundNumber(Number(this._e_service_order_quantity_value)).toLocaleString('en') : '-';
        }

        set e_total_order_quantity(value) {
            this._e_total_order_quantity = parseInt(value);
        }

        get e_total_order_quantity() {
            return this._e_total_order_quantity ? roundNumber(Number(this._e_total_order_quantity)).toLocaleString('en') : '-';
        }

        set e_total_order_quantity_value(value) {
            this._e_total_order_quantity_value = parseInt(value);
        }

        get e_total_order_quantity_value() {
            return this._e_total_order_quantity_value ? roundNumber(Number(this._e_total_order_quantity_value)).toLocaleString('en') : '-';
        }

        //plan
        set product_order_quantity(value) {
            this._product_order_quantity = parseInt(value);
        }

        get product_order_quantity() {
            return this._product_order_quantity ? roundNumber(Number(this._product_order_quantity)).toLocaleString('en') : '-';
        }

        set product_order_quantity_value(value) {
            this._product_order_quantity_value = parseInt(value);
        }

        get product_order_quantity_value() {
            return this._product_order_quantity_value ? roundNumber(Number(this._product_order_quantity_value)).toLocaleString('en') : '-';
        }

        set service_order_quantity(value) {
            this._service_order_quantity = parseInt(value);
        }

        get service_order_quantity() {
            return this._service_order_quantity ? roundNumber(Number(this._service_order_quantity)).toLocaleString('en') : '-';
        }

        set service_order_quantity_value(value) {
            this._service_order_quantity_value = parseInt(value);
        }

        get service_order_quantity_value() {
            return this._service_order_quantity_value ? roundNumber(Number(this._service_order_quantity_value)).toLocaleString('en') : '-';
        }

        set total_order_quantity(value) {
            this._total_order_quantity = parseInt(value);
        }

        get total_order_quantity() {
            return this._total_order_quantity ? roundNumber(Number(this._total_order_quantity)).toLocaleString('en') : '-';
        }

        set total_order_quantity_value(value) {
            this._total_order_quantity_value = parseInt(value);
        }

        get total_order_quantity_value() {
            return this._total_order_quantity_value ? roundNumber(Number(this._total_order_quantity_value)).toLocaleString('en') : '-';
        }

        get submit_data() {
            return {
                compare: this.compare,
                year_p: this.year_p,
                year_c: this.year_c,
                quarterly_p: this.quarterly_p,
                quarterly_c: this.quarterly_c,
                from_month_p: this.from_month_p,
                from_month_c: this.from_month_c,
                target: this.target,
                company_id: this.company_id,
                department_id: this.department_id,
                employee_id: this.employee_id,
                province_id: this.province_id,
                customer_group_id: this.customer_group_id,
            }
        }
    }
</script>
