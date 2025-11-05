@include('partials.classes.order.PriceAskingRequestProduct')
<script>
    class PriceAskingRequest extends BaseClass {

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new PriceAskingRequestProduct(val, this));
        }

        get submit_data() {
            return {
                products: this.products.map(val => val.submit_data),
                note: this.note
            }
        }

        addProduct(product) {
            let new_item = new PriceAskingRequestProduct(product, this);
            new_item.unit_id = new_item.units[0].unit_id;
            if (!this._products) this._products = [];
            this._products.push(new_item);
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

		updatePrice(data) {
            if (!this.products || !this.products.length) return;
            this.products.forEach(product => {
                let price = data.find(val => val && val.product_id == product.product_id && val.unit_id == product.unit_id);
                if (price) product.price = price.price;
            })
        }
    }
</script>
