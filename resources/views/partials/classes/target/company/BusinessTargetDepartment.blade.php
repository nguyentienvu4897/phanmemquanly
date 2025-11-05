<script>
    class BusinessTargetDepartment {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

        set department_id(value) {
            this.old_department_id = this.department_id;
            let exist = this.parent.department.find(val=>val.department_id == value);
            if (!exist) {
                this._department_id = value || '';
                let department = this.parent.parent.department.find(val=>val.department_id == value);
                if (department) {
                    // check
                    let exits = this.parent.parent._departmentProvince.filter(val=>val.department_id == department.department_id);
                    if (exits && exits.length > 0) {

                    } else {
                        // push data
                        this.parent.parent._departmentProvince.push(new BusinessTargetDepartmentGroupDepartment(department, this.parent.parent));
                    }
                }
            } else {
                this._department_id = '';
            }

            // Kiêm tra xem phòng ban cũ có còn dữ liệu nữa ko
            if (this._old_department_id && (this._old_department_id != value)) {
                let departments = [];
                let parentProvince = this.parent.parent.province;
                let depGrp = this.parent.parent._departmentProvince;
                for (var i in parentProvince) {
                    if (parentProvince[i]._department && parentProvince[i]._department.length > 0) {
                        let parentProvinceDep = parentProvince[i]._department;
                        for (var is in parentProvinceDep) {
                            departments.push(parentProvinceDep[is]);
                        }
                    }
                }
                let num = departments.filter(val=>val.department_id == this._old_department_id);
                if (!num || (num && num.length < 1)) {
                    // check department group
                    for (var index1 in depGrp) {
                        if (depGrp[index1].department_id == this._old_department_id) {
                            // xóa department
                            this.parent.parent._departmentProvince.splice(index1, 1);
                        }
                    }
                }
            }
        }

        get department_id() {
           return this._department_id || '';
        }

        set old_department_id(value) {
            this._old_department_id = value;
        }
        get old_department_id() {
           return this._old_department_id || '';
        }

        get department_detail() {
            return this._department_detail || [];
        }

        set department_detail(value) {
            this._department_detail = (value || []).map(val => new BusinessTargetDepartmentDetail(val, this));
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

        removeCustomer(index) {
            let self = this;
            this.department_detail.splice(index, 1);
        }

        addCustomer() {
            if (!this._department_detail) this._department_detail = [];
            this._department_detail.push(new BusinessTargetDepartmentDetail({}, this));
        }

        get submit_data() {
            return {
                department_id: this.department_id,
                department_name: this.name,
                corporate_product_customer_number: roundNumber(this.corporate_product_customer_number),
                corporate_product_quantity_value: roundNumber(this.corporate_product_quantity_value),
                corporate_service_customer_number: roundNumber(this.corporate_service_customer_number),
                corporate_service_quantity_value: roundNumber(this.corporate_service_quantity_value),
                external_product_customer_number: roundNumber(this.external_product_customer_number),
                external_product_quantity_value: roundNumber(this.external_product_quantity_value),
                external_service_customer_number: roundNumber(this.external_service_customer_number),
                external_service_quantity_value: roundNumber(this.external_service_quantity_value),
                department_detail: this.department_detail.map(val => val.submit_data),
            }
        }
    }
</script>
