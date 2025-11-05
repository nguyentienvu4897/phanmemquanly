@include('common.warehouse_warnings.WarehouseWarningProduct')

<script>
    class WarehouseWarning extends BaseClass {
        before(form) {
            this.no_set = [];
            this.costs = form.costs || [];
            this.productReplacements = form.product_replacements || [];
            this.products = form.products || [];
        }

        after(form) {
        }

        set products(value) {
            this._products = (value || []).map(val => new WarehouseWarningProduct(val, this));
        }

        get products() {
            return this._products;
        }

        addProducts(product) {
            let exist = false;
            for (let i = 0; i < this.products.length; i++) {
                if (this.products[i].id == product.id) {
                    exist = true;
                    break;
                }
            }

            if (!exist) {
                let new_product = new WarehouseWarningProduct(product, this);
                this.products.push(new_product);
            }

        }

        removeCost(index) {
            this.costs.splice(index, 1);
        }

        removeProduct(index, product) {
            this.products.splice(index, 1);
        }


        get submit_data() {
            return {
                products: this.products.map(product => product.submit_data),
            }
        }

    }
</script>
