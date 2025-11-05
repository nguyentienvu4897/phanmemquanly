<script>
    class BeginningAccountingStock {
        constructor(object, scope) {
			this.no_set = [];
            this.scope = scope;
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
            this._products = (value || []).map(val => new BeginningAccountingStockProduct(val, this));
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.acc_warehouses.reduce((acc1, cur1) => {
                    return acc1 + (cur1._qty || 0)
                }, 0);
            }, 0);
        }

        get sum_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.acc_warehouses.reduce((acc1, cur1) => {
                    return acc1 + (cur1._total_price || 0)
                }, 0);
            }, 0)
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new BeginningAccountingStockProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }


        get submit_data() {
            return {
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
