<script>
    class WarehouseExportRequestTabProduct extends BaseChildClass {
        before(form) {}

        after(form) {
            this.need_export = form.need_export != null ? !!form.need_export : true;

        }

        get contract_product() {
            return this.parent.parent.products.find(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
        }

        // get qty() {
        //     return this._qty;
        // }

        // set qty(value) {
        //     value = Number(value);
        //     if (value < 0) value = 0;
        //     this._qty = value;
        // }

        get qty() {
            if (this.qty_dot) return !isUndefined(this._qty) ? this._qty + this.qty_dot : 0;
            return !isUndefined(this._qty) ? this._qty : 0;
        }


        set qty(value) {
            if (value < 0) value = 0;
            if (value > this.max_qty) value = this.max_qty;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.qty_dot = match_dot ? match_dot[0] : null;
            this._qty = value ? parseFloat(value) : 0;
        }

        get can_export() {
            if (!this.need_export) return true;
            if (this.parent.parent.can_export_prepick) return this.qty <= this.contract_product.in_stock + this.contract_product.prepick_qty;
            if (this.parent.parent.export_from_prepick)  return this.qty <= this.contract_product.prepick_qty;

            return this.qty <= this.contract_product?.in_stock;
        }

        get can_export_qty() {
            if (this.parent.parent.export_from_prepick) return this.contract_product.prepick_qty;
            return this.contract_product?.in_stock;
        }

        get total_amount() {
            return this.qty * (this.contract_product.price || 0);
        }

        get submit_data() {
            return {
                id: this.id || null,
                firm_contract_tab_product_id: this.firm_contract_tab_product_id,
                firm_contract_tab_combo_product_id: this.firm_contract_tab_combo_product_id,
                need_export: this.need_export,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this._qty || 0
            }
        }
    }
</script>
