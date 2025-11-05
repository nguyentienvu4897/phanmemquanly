<script>
    class BusinessTargetForProvince {
        constructor(form, parent) {
			this.parent = parent;
            this.no_set = ['created_at', 'corporate_product_customer_number', 'corporate_product_quantity_value', 'corporate_service_customer_number', 'corporate_service_quantity_value', 'external_product_customer_number', 'external_product_quantity_value', 'external_service_customer_number', 'external_service_quantity_value'];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            if (!this.employee.length) this.employee = [{}];
        }

        get rowspan() {
            return this.employee.length + 4;
        }

        get employee() {
            return this._employee || [];
        }

        set employee(value) {
            this._employee = (value || []).map(val => new BusinessTargetForEmployee(val, this));
        }

        get corporate_product_customer_number() {
            return this.employee.reduce((acc, cur) => {
                return acc + (cur._corporate_product_customer_number || 0);
            }, 0);
        }

        get corporate_product_quantity_value() {
            return this.employee.reduce((acc, cur) => {
                return acc + (cur._corporate_product_quantity_value || 0);
            }, 0);
        }

        get corporate_service_customer_number() {
            return this.employee.reduce((acc, cur) => {
                return acc + (cur._corporate_service_customer_number || 0);
            }, 0);
        }

        get corporate_service_quantity_value() {
            return this.employee.reduce((acc, cur) => {
                return acc + (cur._corporate_service_quantity_value || 0);
            }, 0);
        }

        get external_product_customer_number() {
            return this.employee.reduce((acc, cur) => {
                return acc + (cur._external_product_customer_number || 0);
            }, 0);
        }

        get external_product_quantity_value() {
            return this.employee.reduce((acc, cur) => {
                return acc + (cur._external_product_quantity_value || 0);
            }, 0);
        }

        get external_service_customer_number() {
            return this.employee.reduce((acc, cur) => {
                return acc + (cur._external_service_customer_number || 0);
            }, 0);
        }

        get external_service_quantity_value() {
            return this.employee.reduce((acc, cur) => {
                return acc + (cur._external_service_quantity_value || 0);
            }, 0);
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

        removeCustomer(index) {
            let self = this;
            this.employee.splice(index, 1);
        }

        addCustomer() {
            if (!this._employee) this._employee = [];
            this._employee.push(new BusinessTargetForEmployee({'changeInput' : false}, this));
        }

        get submit_data() {
            return {
                province_id: this.province_id,
                province_name: this.province_name,
                corporate_product_customer_number: roundNumber(this.corporate_product_customer_number),
                corporate_product_quantity_value: roundNumber(this.corporate_product_quantity_value),
                corporate_service_customer_number: roundNumber(this.corporate_service_customer_number),
                corporate_service_quantity_value: roundNumber(this.corporate_service_quantity_value),
                external_product_customer_number: roundNumber(this.external_product_customer_number),
                external_product_quantity_value: roundNumber(this.external_product_quantity_value),
                external_service_customer_number: roundNumber(this.external_service_customer_number),
                external_service_quantity_value: roundNumber(this.external_service_quantity_value),
                before_corporate_product_customer_number: roundNumber(this.before_corporate_product_customer_number),
                before_corporate_product_quantity_value: roundNumber(this.before_corporate_product_quantity_value),
                before_corporate_service_customer_number: roundNumber(this.before_corporate_service_customer_number),
                before_corporate_service_quantity_value: roundNumber(this.before_corporate_service_quantity_value),
                before_external_product_customer_number: roundNumber(this.before_external_product_customer_number),
                before_external_product_quantity_value: roundNumber(this.before_external_product_quantity_value),
                before_external_service_customer_number: roundNumber(this.before_external_service_customer_number),
                before_external_service_quantity_value: roundNumber(this.before_external_service_quantity_value),
                employee: this.employee.map(val => val.submit_data),
            }
        }
    }
</script>
