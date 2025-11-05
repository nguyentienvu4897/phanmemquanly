<script>
    class ServiceExportRequestItem extends BaseClass{
        after() {
            this.set_on_contract = [
                'products', 'customer_type', 'customer_name', 'customer_address',
                'customer_mobile', 'customer_contact_name', 'contact_address', 'note',
                'customer_contact_phone', 'delivery_place', 'customer_short_name', 'identity_card_number',
                'customer_id', 'vat_percent', 'warehouse_id'
            ];
        }

        get service_contract() {
            return this._service_contract;
        }

        set service_contract(value) {
            this._service_contract = value || {};
            this.set_on_contract.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        get submit_data() {
            return {
                service_contract_item_id: this.id,
                service_id: this.service_id,
                service_name: this.service_name,
                service_code: this.service_code,
                service_level_id: this.service_level_id,
                service_level_name: this.service_level.level.name,
                qty: this.qty,
                price: this.price,
                value_discount: this.value_discount,
                total_discount: this.total_discount
            }
        }
    }
</script>
