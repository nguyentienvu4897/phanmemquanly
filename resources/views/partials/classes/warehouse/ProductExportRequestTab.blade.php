<script>
    class ProductExportRequestTab extends BaseChildClass {
        before(form) {}

        after(form) {}

        get check_all() {
            const productExports = this.products.filter(val => val.need_export);
            return productExports.length === this.products.length;
        }

        set check_all(value) {
            this.products.forEach(val => {
                val.need_export = !!value;
            });
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductExportRequestTabProduct(val, this))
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
