<script>
    class BusinessTargetDepartmentGroup {
        constructor(form, parent) {
			this.no_set = ['created_at'];
            this.parent = parent;
            this._area_id = [];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get name() {
            return this._name;
        }

        set name(value) {
            this._name = value;
        }

        get department() {
            return this._department || [];
        }

        set department(value) {
            this._department = value || [];
        }

        get departmentProvince() {
            return this._departmentProvince || [];
        }

        set departmentProvince(value) {
            this._departmentProvince = (value || []).map(val => new BusinessTargetDepartmentGroupDepartment(val, this));
        }

        get province() {
            return this._province || [];
        }

        set province(value) {
            if (value) this._province = value.map(val => new BusinessTargetProvince(val, this));
            else this._province = [];
        }

        get list_province() {
            return this._list_province || [];
        }

        set list_province(value) {
            if (value) this._list_province = value;
            else this._list_province = [];
        }

        get area_id() {
            return this._area_id || [];
        }

        set area_id(value) {
            this._area_id = [...new Set(value)];
        }

        get corporate_product_customer_number() {
            return this.departmentProvince.reduce((acc, cur) => {
                return acc + (cur.corporate_product_customer_number || 0);
            }, 0);
        }

        get corporate_product_quantity_value() {
            return this.departmentProvince.reduce((acc, cur) => {
                return acc + (cur.corporate_product_quantity_value || 0);
            }, 0);
        }

        get corporate_service_customer_number() {
            return this.departmentProvince.reduce((acc, cur) => {
                return acc + (cur.corporate_service_customer_number || 0);
            }, 0);
        }

        get corporate_service_quantity_value() {
            return this.departmentProvince.reduce((acc, cur) => {
                return acc + (cur.corporate_service_quantity_value || 0);
            }, 0);
        }

        get external_product_customer_number() {
            return this.departmentProvince.reduce((acc, cur) => {
                return acc + (cur.external_product_customer_number || 0);
            }, 0);
        }

        get external_product_quantity_value() {
            return this.departmentProvince.reduce((acc, cur) => {
                return acc + (cur.external_product_quantity_value || 0);
            }, 0);
        }

        get external_service_customer_number() {
            return this.departmentProvince.reduce((acc, cur) => {
                return acc + (cur.external_service_customer_number || 0);
            }, 0);
        }

        get external_service_quantity_value() {
            return this.departmentProvince.reduce((acc, cur) => {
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

        addProvinceGroup(areas) {
            //if (!this._province) this._province = [];
            let self = this;
            let d_province = this._province;
            this._province = [];
            let p = [];
            // Push lại data khi xoá bớt gía trị province
            if (d_province && d_province.length > 0) {
                for (var index in this._area_id) {
                    let issetProvinceObj =  d_province.filter(val=>val.area_id == this._area_id[index]);
                    if (issetProvinceObj && issetProvinceObj.length > 0) {
                        for (let key in issetProvinceObj) {
                            self._province.push(issetProvinceObj[key]);
                        }
                    }
                }
            }
            for (let index in this._area_id) {
                let provinceObj =  this._province.find(val=>val.area_id == this._area_id[index]);
                if (!provinceObj) {
                    let data =  areas.find(val=>val.id == this._area_id[index]);
                    for (let key in data.provinces) {
                        let obj = data.provinces[key];
                        let resObj =  self.list_province.find(val=>val.province_id == obj.province_id);
                        if (resObj) {
                            obj['before_corporate_product_customer_number'] = resObj.before_corporate_product_customer_number;
                            obj['before_corporate_product_quantity_value'] = resObj.before_corporate_product_quantity_value;
                            obj['before_corporate_service_customer_number'] = resObj.before_corporate_service_customer_number;
                            obj['before_corporate_service_quantity_value'] = resObj.before_corporate_service_quantity_value;
                            obj['before_external_product_customer_number'] = resObj.before_external_product_customer_number;
                            obj['before_external_product_quantity_value'] = resObj.before_external_product_quantity_value;
                            obj['before_external_service_customer_number'] = resObj.before_external_service_customer_number;
                            obj['before_external_service_quantity_value'] = resObj.before_external_service_quantity_value;
                        }
                        //obj['department'] = this._department;
                        obj['area_id'] = this._area_id[index];
                        obj['department'] = [{}];
                        self._province.push(new BusinessTargetProvince(obj, self));
                        //p.push(obj);
                    }
                }
            }
            // Get department
            //this.province = p;
            return;
        }

        calculartor(id, typeName) {
            let number = 0;
            // Duyệt qua mảng dữ liệu ban đầu
            this.province.forEach(function (item) {
                item.department.forEach(function (department) {
                    let department_id = department.department_id;
                    if (parseInt(department_id)  == parseInt(id)) {
                        number += roundNumber(department[typeName]);
                    }
                });
            });

            return number;
        }

        get submit_data() {
            return {
                department_group_id: this.department_group_id,
                department_group_name: this.name,
                area_id : this.area_id,
                province: this.province.map(val => val.submit_data),
            }
        }
    }
</script>
