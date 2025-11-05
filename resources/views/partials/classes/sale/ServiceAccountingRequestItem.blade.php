<script>
    class ServiceAccountingRequestItem extends BaseChildClass{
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
                service_export_request_item_id: this.id
            }
        }
    }
</script>
