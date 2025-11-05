@include('customercare.warranty_repair_assign_tasks.WrAssignTaskProductItem')
@include('customercare.warranty_repair_assign_tasks.WrAssignTaskProductService')

<script>
    class WrAssignTaskProduct extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
            if (!this.rate_effort) {
                this.rate_effort = this.product_device_errors.reduce((acc, cur) => {
                    return acc + Number(cur.device_error.recipe_work_norm);
                }, 0);
            }
            if (!this.benefit_rate) {
                this.benefit_coefficient = this.product_device_errors.find(val => val.device_error_id == this.device_error_id).device_error.benefit_coefficient;
                this.benefit_rate = this.benefit_coefficient || 1;
            }
            if (this.parent.mode == 'create') {
                this.note = '';
            }
            if (this.available_qty < 0) this.available_qty = 0;
            if (!this.qty) this.qty = this.available_qty;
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
            return this._product_code || this.product.code;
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

        set serial_id(value) {
            this._serial_id = value;
        }

        get serial_id() {
            return this._serial_id;
        }

        set qty(value) {
            if (Number(value) > this.available_qty) value = this.available_qty;
            this._qty = value;
        }

        get qty() {
            return this._qty || 0;
        }

        set items(value) {
            this._items = (value || []).map(val => new WrAssignTaskProductItem(val, this));
        }

        get items() {
            return this._items || [];
        }

        set services(value) {
            this._services = (value || []).map(val => new WrAssignTaskProductService(val, this));
        }

        get services() {
            return this._services || [];
        }


        get submit_data() {
            return {
                product_name: this.product_name,
                product_no_sale_name: this.product_no_sale_name,
                product_code: this.product_code,
                product_id: this.product_id,
                type: this.type,
                device_error_name: this.device_error_name,
                device_error_id: this.device_error_id,
                serial: this.serial,
                serial_id: this.serial_id,
                serial_old: this.serial_old,
                add_serial: this.add_serial,
                supplier_id: this.supplier_id,
                model_name: this.model_name,
                model_id: this.model_id || this.product.model.id,
                rate_effort: this.rate_effort,
                benefit_rate: this.benefit_rate,
                qty: this.qty,
                services: this.services.map(val => val.submit_data),
                items: this.items.map(val => val.submit_data),
                product_device_errors: this.product_device_errors,
            }
        }
    }
</script>
