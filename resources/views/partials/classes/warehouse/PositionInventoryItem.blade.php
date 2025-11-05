<script>
    class PositionInventoryItem {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new PositionInventoryItemProduct(val, this));
        }

        get rowspan() {
            return (this.products.length + 1) + this.products.reduce((acc, cur) => {
                return acc + cur.rowspan;
            }, 0);
        }

        get submit_data() {
            return {
                position_id: this.position_id,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
