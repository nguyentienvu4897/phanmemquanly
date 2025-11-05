<script>
    class BorrowSellTabProduct extends BaseChildClass {
        before(form) {}

        after(form) {
            this.need_export = form.need_export != null ? !!form.need_export : true;
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new BorrowSellProductDetail(val, this));
        }

        get rowspan() {
            return this.details.length + 1;
        }

        get contract_product() {
            return this.parent.parent.products.find(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
        }

        get unit_coefficient() {
            return this.contract_product.unit_coefficient;
        }

        get can_sell() {
            return this.contract_product?.details?.length;
        }

        get is_valid() {
            let contract_valid = this.borrow_sell_qty <= Number(this.contract_qty) - Number(this.exported_qty);
            return contract_valid && !this.details.find(val => !val.is_valid);
        }

        get discount_price() {
            return Number(this.contract_product?.price_after_extra || 0) - Number(this.contract_product?.allocated_price || 0)
        }

        get price_after_extra() {
            return Number(this.contract_product?.price_after_extra || 0)
        }

        get total_amount_allocated() {
            return this.qty * (this.contract_product?.allocated_price || 0);
        }

        get borrow_sell_qty() {
            return this.details.reduce((acc, cur) => acc + (Number(cur.qty) || 0), 0);
        }

        get total_amount_after_extra() {
            return this.price_after_extra * this.borrow_sell_qty;
        }

        get submit_data() {
            return {
                id: this.id || null,
                firm_contract_tab_product_id: this.firm_contract_tab_product_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                contract_qty: this.quantity,
                qty: this.borrow_sell_qty,
                exported_qty: this.exported_qty,
                details: this.details.map(val => val.submit_data),
            }
        }
    }
</script>
