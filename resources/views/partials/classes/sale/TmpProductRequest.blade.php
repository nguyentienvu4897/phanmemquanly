<script>
    class TmpProductRequest extends BaseClass {

        get submit_data() {
            return {
                products: (this.products || []).map(val => ({ tmp_product_id: val.tmp_product_id })),
                note: this.note
            }
        }

        addProduct(product) {
            if (!this.products) this.products = [];
            this.products.push(product);
        }

        removeProduct(index) {
            this.products.splice(index, 1);
        }
    }
</script>
