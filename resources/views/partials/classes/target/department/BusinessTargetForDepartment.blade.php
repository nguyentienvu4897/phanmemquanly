<script>
    class BusinessTargetForDepartment {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at'];
            this.mode = options.mode;
            this.scope = options.scope;
            this.active_tab = 0;
            this.active_group = 0;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get province() {
            return this._province || [];
        }

        set province(value) {
            this._province = (value || []).map(val => new BusinessTargetForProvince(val, this))
        }

        get department_id() {
            return this._department_id || '';
        }

        set department_id(value) {
            this._department_id = value;
        }

        get corporate_product_customer_number() {
            return this.province.reduce((acc, cur) => {
                return acc + (cur.corporate_product_customer_number || 0);
            }, 0);
        }

        get corporate_product_quantity_value() {
            return this.province.reduce((acc, cur) => {
                return acc + (cur.corporate_product_quantity_value || 0);
            }, 0);
        }

        get corporate_service_customer_number() {
            return this.province.reduce((acc, cur) => {
                return acc + (cur.corporate_service_customer_number || 0);
            }, 0);
        }

        get corporate_service_quantity_value() {
            return this.province.reduce((acc, cur) => {
                return acc + (cur.corporate_service_quantity_value || 0);
            }, 0);
        }

        get external_product_customer_number() {
            return this.province.reduce((acc, cur) => {
                return acc + (cur.external_product_customer_number || 0);
            }, 0);
        }

        get external_product_quantity_value() {
            return this.province.reduce((acc, cur) => {
                return acc + (cur.external_product_quantity_value || 0);
            }, 0);
        }

        get external_service_customer_number() {
            return this.province.reduce((acc, cur) => {
                return acc + (cur.external_service_customer_number || 0);
            }, 0);
        }

        get external_service_quantity_value() {
            return this.province.reduce((acc, cur) => {
                return acc + (cur.external_service_quantity_value || 0);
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

        // chỉ tiêu
        get before_corporate_product_customer_number() {
            return this.province.reduce((acc, cur) => {
                return acc + (roundNumber(cur.before_corporate_product_customer_number) || 0);
            }, 0);
        }

        get before_corporate_product_quantity_value() {
            return this.province.reduce((acc, cur) => {
                return acc + (roundNumber(cur.before_corporate_product_quantity_value) || 0);
            }, 0);
        }

        get before_corporate_service_customer_number() {
            return this.province.reduce((acc, cur) => {
                return acc + (roundNumber(cur.before_corporate_service_customer_number) || 0);
            }, 0);
        }

        get before_corporate_service_quantity_value() {
            return this.province.reduce((acc, cur) => {
                return acc + (roundNumber(cur.before_corporate_service_quantity_value) || 0);
            }, 0);
        }

        get before_external_product_customer_number() {
            return this.province.reduce((acc, cur) => {
                return acc + (roundNumber(cur.before_external_product_customer_number) || 0);
            }, 0);
        }

        get before_external_product_quantity_value() {
            return this.province.reduce((acc, cur) => {
                return acc + (roundNumber(cur.before_external_product_quantity_value) || 0);
            }, 0);
        }

        get before_external_service_customer_number() {
            return this.province.reduce((acc, cur) => {
                return acc + (roundNumber(cur.before_external_service_customer_number) || 0);
            }, 0);
        }

        get before_external_service_quantity_value() {
            return this.province.reduce((acc, cur) => {
                return acc + (roundNumber(cur.before_external_service_quantity_value) || 0);
            }, 0);
        }

        get before_total_product_customer_number() {
            let number = parseNumberString(this.before_corporate_product_customer_number) + parseNumberString(this.before_external_product_customer_number);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get before_total_product_quantity_value() {
            let number = parseNumberString(this.before_corporate_product_quantity_value) + parseNumberString(this.before_external_product_quantity_value);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get before_total_service_customer_number() {
            let number = parseNumberString(this.before_corporate_service_customer_number) + parseNumberString(this.before_external_service_customer_number);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get before_total_service_quantity_value() {
            let number = parseNumberString(this.before_corporate_service_quantity_value) + parseNumberString(this.before_external_service_quantity_value);
            return number ? roundNumber(number).toLocaleString('en') : 0;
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
                year: this.year || '',
                plan_department_id: this.department_id || '',
                plan_department_name: this.department_name || '',
                province: this.province.map(val => val.submit_data),
            }
        }
    }
</script>
