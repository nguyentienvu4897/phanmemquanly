<script>
    class BusinessTargetProvince {
        constructor(form, parent) {
			this.parent = parent;
            this.no_set = ['created_at', 'corporate_product_customer_number', 'corporate_product_quantity_value', 'corporate_service_customer_number', 'corporate_service_quantity_value', 'external_product_customer_number', 'external_product_quantity_value', 'external_service_customer_number', 'external_service_quantity_value'];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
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
            this._department = (value || []).map(val => new BusinessTargetDepartment(val, this));
        }

        get area_id() {
            return this._area_id || '';
        }

        set area_id(value) {
            this._area_id = value;
        }

        removeDepartment(index) {
            let self = this;
            let dep = this._department[index];
            let depGrp = this.parent.departmentProvince;
            let parentProvince = this.parent.province;
            let department = [];
            for (var i in parentProvince) {
                if (parentProvince[i]._department && parentProvince[i]._department.length > 0) {
                    let parentProvinceDep = parentProvince[i]._department;
                    for (var is in parentProvinceDep) {
                        department.push(parentProvinceDep[is]);
                    }
                }
            }
            let exist = department.filter(val=>val.department_id == dep.department_id);
            if (exist && exist.length == 1) {
                for (var index1 in depGrp) {
                    // check exist
                    if (depGrp[index1].department_id == dep.department_id) {
                        this.parent._departmentProvince.splice(index1, 1);
                    }
                }
            }
            this._department.splice(index, 1);
        }

        addDepartment() {
            if (!this._department) this._department = [];
            this._department.push(new BusinessTargetDepartment({}, this));
        }

        get corporate_product_customer_number() {
            return this.department.reduce((acc, cur) => {
                return acc + (cur._corporate_product_customer_number || 0);
            }, 0);
        }

        get corporate_product_quantity_value() {
            return this.department.reduce((acc, cur) => {
                return acc + (cur._corporate_product_quantity_value || 0);
            }, 0);
        }

        get corporate_service_customer_number() {
            return this.department.reduce((acc, cur) => {
                return acc + (cur._corporate_service_customer_number || 0);
            }, 0);
        }

        get corporate_service_quantity_value() {
            return this.department.reduce((acc, cur) => {
                return acc + (cur._corporate_service_quantity_value || 0);
            }, 0);
        }

        get external_product_customer_number() {
            return this.department.reduce((acc, cur) => {
                return acc + (cur._external_product_customer_number || 0);
            }, 0);
        }

        get external_product_quantity_value() {
            return this.department.reduce((acc, cur) => {
                return acc + (cur._external_product_quantity_value || 0);
            }, 0);
        }

        get external_service_customer_number() {
            return this.department.reduce((acc, cur) => {
                return acc + (cur._external_service_customer_number || 0);
            }, 0);
        }

        get external_service_quantity_value() {
            return this.department.reduce((acc, cur) => {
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

        get submit_data() {
            return {
                province_id: this.province_id,
                province_name: this.name,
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
                department: this.department.map(val => val.submit_data),
            }
        }
    }
</script>
