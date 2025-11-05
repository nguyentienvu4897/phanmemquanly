<script>
    class TargetBussinessEmployeeSub {
        constructor(form) {
            this.no_set = [];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get sub2() {
            return this._sub2 || [];
        }

        set sub2(value) {
            this._sub2 = (value || []).map(val => new TargetBussinessEmployeeSubTwo(val, this));
        }

        get corporate_product_customer_number() {
            return this._corporate_product_customer_number ?  roundNumber(this._corporate_product_customer_number) : 0;
        }

        set corporate_product_customer_number(value) {
            this._corporate_product_customer_number = value ? parseNumberString(value) : '';
        }

        get corporate_product_quantity_value() {
            return this._corporate_product_quantity_value ?  roundNumber(this._corporate_product_quantity_value) : 0;
        }

        set corporate_product_quantity_value(value) {
            this._corporate_product_quantity_value = value ? parseNumberString(value) : '';
        }

        get corporate_service_customer_number() {
            return this._corporate_service_customer_number ?  roundNumber(this._corporate_service_customer_number) : 0;
        }

        set corporate_service_customer_number(value) {
            this._corporate_service_customer_number = value ? parseNumberString(value) : '';
        }

        get corporate_service_quantity_value() {
            return this._corporate_service_quantity_value ?  roundNumber(this._corporate_service_quantity_value) : 0;
        }

        set corporate_service_quantity_value(value) {
            this._corporate_service_quantity_value = value ? parseNumberString(value) : '';
        }

        get external_product_customer_number() {
            return this._external_product_customer_number ?  roundNumber(this._external_product_customer_number) : 0;
        }

        set external_product_customer_number(value) {
            this._external_product_customer_number = value ? parseNumberString(value) : '';
        }

        get external_product_quantity_value() {
            return this._external_product_quantity_value ?  roundNumber(this._external_product_quantity_value) : 0;
        }

        set external_product_quantity_value(value) {
            this._external_product_quantity_value = value ? parseNumberString(value) : '';
        }

        get external_service_customer_number() {
            return this._external_service_customer_number ?  roundNumber(this._external_service_customer_number) : 0;
        }

        set external_service_customer_number(value) {
            this._external_service_customer_number = value ? parseNumberString(value) : '';
        }

        get external_service_quantity_value() {
            return this._external_service_quantity_value ?  roundNumber(this._external_service_quantity_value) : 0;
        }

        set external_service_quantity_value(value) {
            this._external_service_quantity_value = value ? parseNumberString(value) : '';
        }

        set total_product_customer_number(value) {
            this._total_product_customer_number = value ? parseNumberString(value) : '';
        }

        get total_product_customer_number() {
            return this._total_product_customer_number ?  roundNumber(this._total_product_customer_number) : 0;
        }

        set total_product_quantity_value(value) {
            this._total_product_quantity_value = value ? parseNumberString(value) : '';
        }

        get total_product_quantity_value() {
            return this._total_product_quantity_value ?  roundNumber(this._total_product_quantity_value) : 0;
        }

        get total_service_customer_number() {
            return this._total_service_customer_number ?  roundNumber(this._total_service_customer_number) : 0;
        }

        set total_service_customer_number(value) {
            this._total_service_customer_number = value ? parseNumberString(value) : '';
        }

        get total_service_quantity_value() {
            return this._total_service_quantity_value ?  roundNumber(this._total_service_quantity_value) : 0;
        }

        set total_service_quantity_value(value) {
            this._total_service_quantity_value = value ? parseNumberString(value) : '';
        }

        get total_customer_number() {
            return this._total_customer_number ?  roundNumber(this._total_customer_number) : 0;
        }

        set total_customer_number(value) {
            this._total_customer_number = value ? parseNumberString(value) : '';
        }

        get total_quantity_value() {
            return this._total_quantity_value ?  roundNumber(this._total_quantity_value) : 0;
        }

        set total_quantity_value(value) {
            this._total_quantity_value = value ? parseNumberString(value) : '';
        }
    }
</script>
