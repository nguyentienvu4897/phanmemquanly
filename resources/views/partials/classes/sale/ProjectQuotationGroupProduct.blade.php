<script>
    class ProjectQuotationGroupProduct extends BaseChildClass {

        before(form) {
            this.no_set = ['qty', 'total_cost', 'extra_cost', 'price_with_extra', 'cost_after_extra', 'product_id', 'unit_id', 'unit_name'];
        }

        after(form) {

        }

        get qty() {
            return this.tab_products.reduce((acc, cur) => {
                return acc + (cur._qty || 0);
            }, 0);
        }

        get base_product () {
            if (!this.tab_products || !this.tab_products.length) return {};
            return this.tab_products[0];
        }

        get product_id() {
            return this.base_product.product_id;
        }

        get unit_id() {
            return this.base_product.unit_id;
        }

        get unit_name() {
            return this.base_product.unit_name;
        }

        get price() {
            return this.base_product.price;
        }

        get total_cost() {
            return (this.price || 0) * (this.qty || 0);
        }

        get extra_cost() {
            return this.tab_products.reduce((acc, cur) => {
                return acc + (cur._extra_cost || 0);
            }, 0);
        }

        get cost_after_extra() {
            return this.total_cost + this.extra_cost;
        }

        get price_with_extra() {
            return Math.round(this.cost_after_extra / this.qty);
        }

        get submit_data() {
            return {
				tmp_product_id: this.tmp_product_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                price: this.price,
                extra_cost: this.extra_cost,
            }
        }
    }
</script>
