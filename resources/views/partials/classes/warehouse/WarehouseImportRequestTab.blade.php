<script>
    class WarehouseImportRequestTab extends BaseChildClass {
        before(form) {}

        after(form) {}

        set products(value) {
            this._products = (value || []).map(val => new WarehouseImportRequestTabProduct(val, this))
        }

        get products() {
            return this._products || [];
        }

        get submit_data() {
            return {
                firm_contract_tab_id: this.firm_contract_tab_id,
                name: this.name,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
