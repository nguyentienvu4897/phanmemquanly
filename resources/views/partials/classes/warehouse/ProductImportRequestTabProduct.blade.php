<script>
    class ProductImportRequestTabProduct extends BaseChildClass {
        before(form) {}

        after(form) {
            this.need_export = form.need_export != null ? !!form.need_export : true;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            if (value > (this.contract_qty - this.exported_qty - this.exporting_qty)) {
                value = this.contract_qty - this.exported_qty - this.exporting_qty;
            }
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
            this.parent.parent.calculateProducts();
        }

        get borrow_sell_invalid() {
            return this.exported_qty - this.returned_qty < this.qty;
        }

        get contract_product() {
            return this.parent.parent.products.find(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
        }

        get price_after_extra() {
            return Number(this.contract_product.price) + Number(this.contract_product.extra_price);
        }

        get discount_price() {
            return this.price_after_extra - Number(this.contract_product.allocated_price);
        }

        get total_amount_after_extra () {
            return this.price_after_extra * this.qty;
        }

        get submit_data() {
            return {
                id: this.id || null,
                firm_contract_tab_product_id: this.firm_contract_tab_product_id,
                firm_contract_tab_combo_product_id: this.firm_contract_tab_combo_product_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                exported_qty: this.exported_qty,
                returned_qty: this.returned_qty
            }
        }
    }
</script>
