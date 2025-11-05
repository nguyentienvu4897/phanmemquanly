<script>
    class BusinessTargetForEmployee {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                    if (key == 'employee_id') {
                        if (form[key] == null) {
                            this.changeInput = true;
                            this.fullname = form['employee_name'];
                        }
                    }
                }
            }
        }

        get customers() {
            return this._customers || [];
        }

        set customers(value) {
            this._customers = (value || []).map(val => new BusinessTargetForCustomers(val, this));
        }

        removeCustomer(index) {
            let self = this;
            this._customers.splice(index, 1);
        }

        addCustomer() {
            if (!this._customers) this._customers = [];
            this._customers.push(new BusinessTargetForCustomers({}, this));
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

        get employee_code() {
            return this._employee_code ? this._employee_code : '';
        }

        set employee_code(value) {
            this._employee_code = value;
        }

        get employee_name() {
            return this._employee_name ? this._employee_name : '';
        }

        set employee_name(value) {
            this._employee_name = value;
        }

        get employee_id() {
            return this._employee_id ? this._employee_id : '';
        }

        set employee_id(value) {
            this._employee_id = value;
        }

        chooseEmployee = (department_id) => {
            let self = this;
            new BaseSearchModal({
                    title: "Nhân viên",
                    ajax: {
                        url: "{!! route('employee.searchDataEmployee') !!}",
                        data: function (d, context) {
                            DatatableSearchModal.mergeSearch(d, context);
                            d.department_id = department_id;
                        }
                    },
                    language: i18nDataTable,
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: "STT"},
                        {data: 'code', title: "Mã nhân viên"},
                        {data: 'fullname', title: "Tên nhân viên"},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Mã nhân viên"},
                        {data: 'fullname', search_type: "text", placeholder: "Tên nhân viên"},
                    ]
                },
                function(obj) {
                    let status = true;
                    self.parent.employee.forEach(function (object) {
                        if (object.employee_id == obj.id) {
                            status = false;
                        };
                    });
                    if (status) {
                        self.employee_id = obj.id;
                        self.employee_code = obj.code;
                        self.employee_name = obj.fullname;
                        self.parent.parent.scope.$applyAsync();
                        toastr.success('Thêm nhân viên thành công!');
                    } else {
                        toastr.warning('Nhân viên đã tồn tại trong tỉnh thành đã chọn');
                    }
                }).open();
        };

        set changeInput (value) {
            this._changeInput = value;
        }

        get changeInput () {
            return this._changeInput;
        }

        changeCustomer = () => {
            let self = this;
            if (self.changeInput) {
                self.employee_name = null;
                self.employee_code = null;
                self.employee_id = null;
            } else {
                self.fullname = null;
            }
        }

        get submit_data() {
            return {
                employee_id: (this.changeInput == true) ? this.fullname || null : this.employee_id || null,
                employee_name: this.employee_name || null,
                employee_code: this.employee_code || null,
                fullname: this.fullname || null,
                name: (this.changeInput == true) ? this.fullname || null : this.employee_name || null,
                corporate_product_customer_number: roundNumber(this.corporate_product_customer_number),
                corporate_product_quantity_value: roundNumber(this.corporate_product_quantity_value),
                corporate_service_customer_number: roundNumber(this.corporate_service_customer_number),
                corporate_service_quantity_value: roundNumber(this.corporate_service_quantity_value),
                external_product_customer_number: roundNumber(this.external_product_customer_number),
                external_product_quantity_value: roundNumber(this.external_product_quantity_value),
                external_service_customer_number: roundNumber(this.external_service_customer_number),
                external_service_quantity_value: roundNumber(this.external_service_quantity_value),
                change_input: this.changeInput || false,
                customers: this.customers.map(val => val.submit_data),
            }
        }
    }
</script>
