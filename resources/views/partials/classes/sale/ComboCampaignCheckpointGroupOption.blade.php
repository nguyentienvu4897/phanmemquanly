<script>
    class ComboCampaignCheckpointGroupOption {
        constructor(object, parent) {
			this.no_set = ['rowspans'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get rowspans() {
            return this.products.length + 2
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ComboCampaignCheckpointGroupOptionProduct(val, this));
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new ComboCampaignCheckpointGroupOptionProduct(product, this));
            this.parent.parent.parent.calcPromotion(this.parent.parent.parent);
        }

        removeProduct(index) {
            this._products.splice(index, 1);
            this.parent.parent.parent.calcPromotion(this.parent.parent.parent);
        }

        checkExist(product_id) {
            return this.products.find(val => val.product_id == product_id);
        }

        get submit_data() {
            return {
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
