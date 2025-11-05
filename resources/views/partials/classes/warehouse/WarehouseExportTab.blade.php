<script>
    class WarehouseExportTab extends BaseChildClass {
        before(form) {
        }

        after(form) {
        }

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
            this._products = (value || []).map(val => new WarehouseExportTabProduct(val, this))
        }

        get products() {
            return this._products || [];
        }

        get sum_can_export() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.can_export_qty) : 0);
            }, 0)
        }

        get sum_prepick() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.prepick_qty) : 0);
            }, 0)
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.qty) : 0);
            }, 0)
        }

        get sum_request_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.request_qty) : 0);
            }, 0)
        }

        get sum_export_request_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.export_request_qty) : 0);
            }, 0)
        }

        get sum_amount() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? cur.total_amount : 0);
            }, 0)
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
