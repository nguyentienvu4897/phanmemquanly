@include('partials.classes.warehouse.OrderImportRequestProductDetail')
<script>
    class OrderImportRequestProduct extends BaseChildClass {
        before (form) {
            this.no_set = ['foreign_cost_not_tax', 'inland_cost'];
        }

        after (form) {
        }

        get foreign_cost_not_tax () {
            let amount_after_vat = this.parent.products.reduce((acc, cur) => {
                return acc + (Number(cur.amount_after_vat) || 0);
            }, 0);
            return this.parent.sum_foreign_cost_not_tax / amount_after_vat * this.amount_after_vat;
        }

        get inland_cost () {
            let amount_after_vat = this.parent.products.reduce((acc, cur) => {
                return acc + (Number(cur.amount_after_vat) || 0);
            }, 0);
            return this.parent.sum_inland_cost / amount_after_vat * this.amount_after_vat;
        }

        set details (value) {
            this._details = (value || []).map(val => new OrderImportRequestProductDetail(val, this));
        }

        get details () {
            return this._details || [];
        }


        get submit_data() {
            return {
                custom_declaration_product_id: this.custom_declaration_product_id || this.id,

                invoice_promotion2_id: this.invoice_promotion2_id,
                invoice_product_guarantee_id: this.invoice_product_guarantee_id,

                foreign_cost_not_tax: this.foreign_cost_not_tax || 0,
                inland_cost: this.inland_cost || 0,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty || 0,
                val_customs_declaration: this.val_customs_declaration,
                details: this.details.map(val => val.submit_data),
            }
        }
    }
</script>
