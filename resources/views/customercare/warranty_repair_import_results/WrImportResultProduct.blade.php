<script>
    class WrImportResultProduct extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form, options = {mode: 'create'}) {
            this.is_completed = !!this.is_completed;
            if (this.mode == 'create') {
                if (this.serial_id) {
                    this._serial = this.serial;
                } else {this._serial = ''}
            }
            if (!this.benefit_rate || this.benefit_rate == 0) this.benefit_rate = 1;
        }

        changeAssemblyCompleted() {
            this.parent.setAllAssemblyCompleted();
        }

        set product_id(value) {
            this._product_id = value;
        }

        get product_id() {
            return this._product_id;
        }

        set product_name(value) {
            this._product_name = value;
        }

        get product_name() {
            return this._product_name;
        }

        set product_code (value) {
            return this._product_code = value;
        }

        get product_code () {
            return this._product_code || this.product?.code;
        }

        set type(value) {
            this._type = value;
        }

        get type() {
            return this._type;
        }

        get type_text() {
            const TYPES = {
                'tp': 'Tân Phát',
                'tpc': 'Tân Phát CC',
                'ncck': 'Nhà cung cấp khác',
                'new': 'Nhà cung cấp khác'
            }
            return TYPES[this.type]
        }

        set device_error_name(value) {
            this._device_error_name = value;
        }

        get device_error_name() {
            return this._device_error_name;
        }

        get list_device_error_name() {
            return (this.product_device_errors || []).reduce((acc, cur) => {
                return acc + cur.device_error_name + ',';
            }, '');
        }

        set device_error_id(value) {
            this._device_error_id = value;
        }

        get device_error_id() {
            return this._device_error_id;
        }

        set serial(value) {
            this._serial = value;
        }

        get serial() {
            return this._serial;
        }

        set qty(value) {
            this._qty = value;
        }

        get qty() {
            return this._qty || 0;
        }

        chooseSerial() {
            let self = this;
            if (this.is_completed && this.serial_id && this.serial != this.serial_old && this.serial != '') {
                console.log(self);
                swal({
                    title: "Xác nhận!",
                    text: 'Hệ thống nhận thấy, trong thiết bị "' + this.product_name + '" bạn đang muốn ngưng serial "' + this.serial_old + '" để chuyển sang serial "' + this.serial + '", bạn có đồng ý không?',
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Đồng ý",
                    cancelButtonText: "Không đồng ý",
                    closeOnConfirm: true
                }, function (isConfirm) {
                    if (!isConfirm) {
                        if (self.product_stock_qty && self.serials) {
                            if (self.product_stock_qty > self.serials.length) {
                                self.serial_id = null;
                            } else {
                                self.parent.product_current = self;
                                $('#chooseSerialChange').modal('show');
                                setTimeout(() => {
                                    $('.select-change-serial').trigger('change');
                                })
                            }
                        }
                    } else {
                        self.scope.loading = false;
                        self.scope.$applyAsync();
                    }
                })
            }
        }

        set rate_effort(value) {
            this._rate_effort = value;
        }

        get rate_effort() {
            if (!this.is_completed) return 0;
            return this._rate_effort;
        }

        get submit_data() {
            return {
                product_name: this.product_name,
                product_no_sale_name: this.product_no_sale_name,
                product_code: this.product_code,
                product_id: this.product_id,
                type: this.type,
                product_type: this.product_type,
                device_error_name: this.device_error_name,
                device_error_id: this.device_error_id,
                serial: this.serial,
                serial_id: this.serial_id,
                add_serial: this.add_serial,
                serial_old: this.serial_old,
                model_name: this.model_name,
                model_id: this.model_id || this.product?.model?.id,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                supplier_id: this.supplier_id,
                rate_effort: this.rate_effort,
                benefit_rate: this.benefit_rate,
                is_completed: this.is_completed ? 1 : 0,
                product_device_errors: this.product_device_errors || [],
                serials: this.serials || [],
                product_stock_qty: this.product_stock_qty || 0,
                exportable_id: this.exportable_id || null,
                exportable_code: this.exportable_code || null,
                exportable_type: this.exportable_type || null,
            }
        }
    }
</script>
