<script>
    class ProductExportTabProduct extends BaseChildClass {
        before(form) {}

        after(form) {
            this.need_export = form.need_export != null ? !!form.need_export : true;
        }

        get contract_product() {
            return this.parent.parent.products.find(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
        }

        get total_amount() {
            return this.qty * (this.contract_product.price || 0);
        }

        get discount_price() {
            return Number(this.contract_product.price_after_extra || 0) - Number(this.contract_product.allocated_price || 0)
        }

        get price_after_extra() {
            return Number(this.contract_product.price_after_extra || 0)
        }

        get total_amount_allocated() {
            return this.qty * (this.contract_product.allocated_price || 0);
        }

        get total_amount_after_extra() {
            return this.qty * (this.price_after_extra || 0);
        }

        get submit_data() {
            return {
                id: this.id || null,
                firm_contract_tab_product_id: this.firm_contract_tab_product_id,
                firm_contract_tab_combo_product_id: this.firm_contract_tab_combo_product_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                request_qty: this.request_qty
            }
        }
    }
</script>
