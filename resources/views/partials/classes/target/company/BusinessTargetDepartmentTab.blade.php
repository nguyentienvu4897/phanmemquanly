<script>
    class BusinessTargetDepartmentTab {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

        get corporate_product_customer_number() {
            return this._corporate_product_customer_number ?  roundNumber(this._corporate_product_customer_number).toLocaleString('en') : '';
        }

        set corporate_product_customer_number(value) {
            this._corporate_product_customer_number = value ? parseNumberString(value) : '';
        }

        get corporate_product_quantity_value() {
            return this._corporate_product_quantity_value ?  roundNumber(this._corporate_product_quantity_value).toLocaleString('en') : '';
        }

        set corporate_product_quantity_value(value) {
            this._corporate_product_quantity_value = value ? parseNumberString(value) : '';
        }

        get corporate_service_customer_number() {
            return this._corporate_service_customer_number ?  roundNumber(this._corporate_service_customer_number).toLocaleString('en') : '';
        }

        set corporate_service_customer_number(value) {
            this._corporate_service_customer_number = value ? parseNumberString(value) : '';
        }

        get corporate_service_quantity_value() {
            return this._corporate_service_quantity_value ?  roundNumber(this._corporate_service_quantity_value).toLocaleString('en') : '';
        }

        set corporate_service_quantity_value(value) {
            this._corporate_service_quantity_value = value ? parseNumberString(value) : '';
        }

        get external_product_customer_number() {
            return this._external_product_customer_number ?  roundNumber(this._external_product_customer_number).toLocaleString('en') : '';
        }

        set external_product_customer_number(value) {
            this._external_product_customer_number = value ? parseNumberString(value) : '';
        }

        get external_product_quantity_value() {
            return this._external_product_quantity_value ?  roundNumber(this._external_product_quantity_value).toLocaleString('en') : '';
        }

        set external_product_quantity_value(value) {
            this._external_product_quantity_value = value ? parseNumberString(value) : '';
        }

        get external_service_customer_number() {
            return this._external_service_customer_number ?  roundNumber(this._external_service_customer_number).toLocaleString('en') : '';
        }

        set external_service_customer_number(value) {
            this._external_service_customer_number = value ? parseNumberString(value) : '';
        }

        get external_service_quantity_value() {
            return this._external_service_quantity_value ?  roundNumber(this._external_service_quantity_value).toLocaleString('en') : '';
        }

        set external_service_quantity_value(value) {
            this._external_service_quantity_value = value ? parseNumberString(value) : '';
        }

        get total_product_customer_number() {
            let number = parseNumberString(this._corporate_product_customer_number) + parseNumberString(this._external_product_customer_number);
            return number ? roundNumber(number).toLocaleString('en') : '-';
        }

        get total_product_quantity_value() {
            let number = parseNumberString(this._corporate_product_quantity_value) + parseNumberString(this._external_product_quantity_value);
            return number ? roundNumber(number).toLocaleString('en') : '-';
        }

        get total_service_customer_number() {
            let number = parseNumberString(this._corporate_service_customer_number) + parseNumberString(this._external_service_customer_number);
            return number ? roundNumber(number).toLocaleString('en') : '-';
        }

        get total_service_quantity_value() {
            let number = parseNumberString(this._corporate_service_quantity_value) + parseNumberString(this._external_service_quantity_value);
            return number ? roundNumber(number).toLocaleString('en') : '-';
        }
    }
</script>
