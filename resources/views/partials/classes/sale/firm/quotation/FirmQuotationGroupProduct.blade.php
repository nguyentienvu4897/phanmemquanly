<script>
    class FirmQuotationGroupProduct extends BaseChildClass {

        before(form) {
            this.no_set = ['quantity', 'total_cost', 'product_id', 'unit_id', 'unit_name'];
        }

        after(form) {}

        get quantity() {
            return this.tab_products.reduce((acc, cur) => {
                return acc + (cur._quantity || 0);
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
            return (this.price || 0) * (this.quantity || 0);
        }

        get submit_data() {
            return {
				tmp_product_id: this.tmp_product_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                quantity: this.quantity,
                price: this.price
            }
        }
    }
</script>
