<script>
    class BusinessTargetProvinceTab {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

        get rowspan() {
            return this.department.length + 3;
        }

        get department() {
            return this._department || [];
        }

        set department(value) {
            this._department = (value || []).map(val => new BusinessTargetDepartmentTab(val, this));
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
            let number = parseNumberString(this.corporate_product_customer_number) + parseNumberString(this.external_product_customer_number);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get total_product_quantity_value() {
            let number = parseNumberString(this.corporate_product_quantity_value) + parseNumberString(this.external_product_quantity_value);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get total_service_customer_number() {
            let number = parseNumberString(this.corporate_service_customer_number) + parseNumberString(this.external_service_customer_number);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get total_service_quantity_value() {
            let number = parseNumberString(this.corporate_service_quantity_value) + parseNumberString(this.external_service_quantity_value);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get before_corporate_product_customer_number() {
            return this._before_corporate_product_customer_number ?  roundNumber(this._before_corporate_product_customer_number).toLocaleString('en') : '';
        }

        set before_corporate_product_customer_number(value) {
            this._before_corporate_product_customer_number = value ? parseNumberString(value) : '';
        }

        get before_corporate_product_quantity_value() {
            return this._before_corporate_product_quantity_value ?  roundNumber(this._before_corporate_product_quantity_value).toLocaleString('en') : '';
        }

        set before_corporate_product_quantity_value(value) {
            this._before_corporate_product_quantity_value = value ? parseNumberString(value) : '';
        }

        get before_corporate_service_customer_number() {
            return this._before_corporate_service_customer_number ?  roundNumber(this._before_corporate_service_customer_number).toLocaleString('en') : '';
        }

        set before_corporate_service_customer_number(value) {
            this._before_corporate_service_customer_number = value ? parseNumberString(value) : '';
        }

        get before_corporate_service_quantity_value() {
            return this._before_corporate_service_quantity_value ?  roundNumber(this._before_corporate_service_quantity_value).toLocaleString('en') : '';
        }

        set before_corporate_service_quantity_value(value) {
            this._before_corporate_service_quantity_value = value ? parseNumberString(value) : '';
        }

        get before_external_product_customer_number() {
            return this._before_external_product_customer_number ?  roundNumber(this._before_external_product_customer_number).toLocaleString('en') : '';
        }

        set before_external_product_customer_number(value) {
            this._before_external_product_customer_number = value ? parseNumberString(value) : '';
        }

        get before_external_product_quantity_value() {
            return this._before_external_product_quantity_value ?  roundNumber(this._before_external_product_quantity_value).toLocaleString('en') : '';
        }

        set before_external_product_quantity_value(value) {
            this._before_external_product_quantity_value = value ? parseNumberString(value) : '';
        }

        get before_external_service_customer_number() {
            return this._before_external_service_customer_number ?  roundNumber(this._before_external_service_customer_number).toLocaleString('en') : '';
        }

        set before_external_service_customer_number(value) {
            this._before_external_service_customer_number = value ? parseNumberString(value) : '';
        }

        get before_external_service_quantity_value() {
            return this._before_external_service_quantity_value ?  roundNumber(this._before_external_service_quantity_value).toLocaleString('en') : '';
        }

        set before_external_service_quantity_value(value) {
            this._before_external_service_quantity_value = value ? parseNumberString(value) : '';
        }

        get before_total_product_customer_number() {
            let number = parseNumberString(this._before_corporate_product_customer_number) + parseNumberString(this._before_external_product_customer_number);
            return number ? roundNumber(number).toLocaleString('en') : '-';
        }

        get before_total_product_quantity_value() {
            let number = parseNumberString(this._before_corporate_product_quantity_value) + parseNumberString(this._before_external_product_quantity_value);
            return number ? roundNumber(number).toLocaleString('en') : '-';
        }

        get before_total_service_customer_number() {
            let number = parseNumberString(this._before_corporate_service_customer_number) + parseNumberString(this._before_external_service_customer_number);
            return number ? roundNumber(number).toLocaleString('en') : '-';
        }

        get before_total_service_quantity_value() {
            let number = parseNumberString(this._before_corporate_service_quantity_value) + parseNumberString(this._before_external_service_quantity_value);
            return number ? roundNumber(number).toLocaleString('en') : '-';
        }
    }
</script>
