@include('customercare.warranty_repair_contract_annexs.partials.ProductInformationNewService')
<script>
    class WRInformationExtendProduct extends BaseChildClass {
        before(form) {
            this.no_set = ['type_text'];
        }

        after(form) {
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
                handover_acceptance_record_code: this.handover_acceptance_record_code,
                services: this.services.map(val => val.submit_data)
            }
        }
    }
</script>
