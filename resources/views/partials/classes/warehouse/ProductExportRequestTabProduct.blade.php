<script>
    class ProductExportRequestTabProduct extends BaseChildClass {
        before(form) {
            this.no_set = ['qty']
        }

        after(form) {
            this.need_export = form.need_export != null ? !!form.need_export : true;
            this.qty = form.qty;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (this.parent.parent.mode != 'show' && value > (this.contract_qty - this.exported_qty - this.contract_product?.exporting_qty)) {
                value = this.contract_qty - this.exported_qty - this.contract_product?.exporting_qty;
            }
            if (value <= 0) {
                this.need_export = false;
            }
            this._qty = value ?? 0;
        }

        get approved_qty() {
            let approved_qty = 0;
            if (this.parent.parent.products.length) {
                let products = this.parent.parent.products;
                let seft = this;
                let findProduct = this.parent.parent.products.find(e => e.product_id == seft.product_id);
                if (findProduct) {
                    approved_qty = (findProduct.approved_qty !== undefined && findProduct.approved_qty !== 0) ? this._qty : 0;
                }
            }
            return approved_qty;
        }

        get is_change_price() {
            let self = this;
            let status = false;
            (this.parent.parent.product_change_price || []).forEach(function (item) {
                if (item.product_id == self.product_id && item.unit_id == self.unit_id) {
                    status = true;
                    return;
                }
            });
            return status;
        }

        get contract_product() {
            return this.parent.parent.products.find(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
        }

        // set exporting_qty (value) {
        //     this._exporting_qty = Number(value);
        // }

        // get exporting_qty() {
        //     if (this._exporting_qty) return this._exporting_qty;
        //     return this.contract_product.exporting_qty
        // }

        get is_valid() {
            let unit_coefficient = this.unit_coefficient || 1;
            if (!this.need_export) return true;
            if (this.parent.parent.type == 15) return this.qty <= (this.in_promotion_stock / unit_coefficient);
            if (this.parent.parent.can_export_prepick) return this.qty <= (Math.min(this.in_stock + this.prepick_qty, this.in_warehouse) - this.in_promotion_stock) / unit_coefficient;
            if (this.parent.parent.export_from_prepick)  return this.qty <= (this.prepick_qty / unit_coefficient);
            if (this.parent.parent.type == 12) return this.qty <= (this.hold_qty / unit_coefficient);
            return this.qty <= ((this.in_stock - this.in_promotion_stock) / unit_coefficient);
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
                need_export: this.need_export,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                contract_qty: this.contract_qty
            }
        }
    }
</script>
