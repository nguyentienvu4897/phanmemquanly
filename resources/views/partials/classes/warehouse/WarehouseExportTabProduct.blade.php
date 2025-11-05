<script>
    class WarehouseExportTabProduct extends BaseChildClass {
        before(form) {

        }

        after(form) {
            if (!this.export_request_qty) this.export_request_qty = form.request_qty;
            if (!this.export_qty) this.export_qty = form.qty;
            this.need_export = form.need_export != null ? !!form.need_export : true;
            if (!this.export_unit_id) this.export_unit_id = this.unit_id;
            if (!this.export_unit_name) this.export_unit_name = this.parent.parent.products.find(p => p.product_id == this.product_id && p.unit_id == this.unit_id).units.find(val => val.unit_id == this.export_unit_id).name;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > Number(this.request_qty)) value = Number(this.request_qty);
            this._qty = value;
            let export_lot_products = this.parent.parent.products;
            let find_product = export_lot_products.find(val => val.product_id == this.product_id && val.unit_id == this.unit_id)
            this._export_qty = value * this.contract_product.unit_coefficient / find_product.export_unit_coefficient;
        }

        get export_qty() {
            return this._export_qty || 0;
        }

        set export_qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > Number(this.export_request_qty)) value = Number(this.export_request_qty);
            this._export_qty = value;
        }

        changeUnit() {
            let export_lot_products = this.parent.parent.products;
            let find_product = export_lot_products.find(val => val.product_id == this.product_id && val.unit_id == this.unit_id)
            this.export_unit_id = find_product.export_unit_id;
            this.export_request_qty = this.request_qty * this.contract_product.unit_coefficient / find_product.export_unit_coefficient;
            this.export_unit_name = this.contract_product.units.find(val => val.unit_id == this.export_unit_id).name;
            this._export_qty = this.export_request_qty;
        }

        get contract_product() {
            return this.parent.parent.products.find(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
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
                request_qty: this.request_qty,
                export_request_qty: this.export_request_qty,
                export_qty: this._export_qty,
                export_unit_id: this.export_unit_id,
            }
        }
    }
</script>
