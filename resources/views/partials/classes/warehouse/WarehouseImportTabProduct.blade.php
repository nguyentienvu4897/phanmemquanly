<script>
    class WarehouseImportTabProduct extends BaseChildClass {
        before(form) {}

        after(form) {
            this.need_export = form.need_export != null ? !!form.need_export : true;
        }



        get contract_product() {
            return this.parent.parent.products.find(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
        }

        set qty (value) {
            this._qty = value;
        }

        get qty () {
            return this._qty || 0;
        }

        get submit_data() {
            return {
                id: this.id || null,
                firm_contract_tab_product_id: this.firm_contract_tab_product_id,
                firm_contract_tab_combo_product_id: this.firm_contract_tab_combo_product_id,
                need_export: this.need_export,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                request_qty: this.request_qty
            }
        }
    }
</script>
