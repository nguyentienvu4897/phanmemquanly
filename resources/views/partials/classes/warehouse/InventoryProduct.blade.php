<script>
    class InventoryProduct {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get positions() {
            return this._positions || [];
        }

        set positions(value) {
            this._positions = (value || []).map(val => new InventoryProductPosition(val, this));
        }

        get rowspan() {
            return this.positions.reduce((acc, cur) => {
                acc += cur.rowspan;
                return acc;
            }, 0) + 1;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                positions: this.positions.map(val => val.submit_data)
            }
        }

        get data_to_get_stock() {
            return this.positions.reduce((acc, cur) => {
                return [...acc, ...cur.data_to_get_stock];
            }, [])
        }
    }
</script>
