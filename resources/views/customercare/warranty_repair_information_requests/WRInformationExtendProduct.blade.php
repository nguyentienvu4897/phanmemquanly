@include('customercare.warranty_repair_information_requests.ProductInformationNewService')
<script>
    class WRInformationExtendProduct extends BaseChildClass {
        before(form) {
            this.no_set = ['type_text'];
        }

        after(form) {

        }

        changeSerial () {
            let serial = this.serials.find(val => val.id == this.serial_id);
            this.serial = serial.serial;
        }

        set services(value) {
            this._services = (value || []).map(val => new ProductInformationNewService(val, this));
        }

        get services() {
            return this._services;
        }

        get amount_product_work_before_extra_maintain() {
            return this.services.reduce((acc, cur) => {
                return acc + (cur.amount_product_work_before_extra_maintain || 0);
            }, 0);
        }

        set serial(value) {
            this._serial = !isUndefined(value) ? value : '';
        }

        get serial() {
            return this._serial || '';
        }

        set serial_id(value) {
            this._serial_id = !isUndefined(value) ? value : '';

        }

        get serial_id() {
            return this._serial_id || '';
        }

        set add_serial(value) {
            this._add_serial = value;
        }

        get add_serial() {
            return this._add_serial || null;
        }

        get amount_product_maintain() {
            return this.services.reduce((acc, cur) => {
                return acc + (cur.amount_product_maintain || 0);
            }, 0);
        }

        get amount_product_discount_maintain() {
            return this.services.reduce((acc, cur) => {
                return acc + (cur.amount_product_discount_maintain || 0);
            }, 0);
        }

        get price_extra_amount() {
            return this.services.reduce((acc, cur) => {
                return acc + (cur.price_extra_amount || 0);
            }, 0);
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

        get submit_data() {
            return {
                product_name: this.product_name,
                product_id: this.product_id,
                type: this.type,
                serial: this.serial,
                serials: this.serials,
                serial_id: this.serial_id,
                add_serial: this.add_serial,
                supplier_id: this.supplier_id,
                handover_acceptance_record_code: this.handover_acceptance_record_code,
                services: this.services.map(val => val.submit_data)
            }
        }
    }
</script>
