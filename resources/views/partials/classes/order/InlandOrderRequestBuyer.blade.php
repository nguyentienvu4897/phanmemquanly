<script>
    class InlandOrderRequestBuyer {
        constructor(obj, parent) {
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    this[key] = obj[key];
                }
            }
        }

        set products(value) {
            this._products = (value || []).map(val => new InlandOrderRequestBuyerProduct(val, this));
        }

        get products() {
            return this._products || [];
        }

        get rowspan() {
            return this.products.length + 1;
        }

        get is_finished() {
            return !this.products.find(val => val.qty_in_contract < val.qty);
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.qty;
            }, 0);
        }

        get total_suggest_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_suggest_price;
            }, 0);
        }

        get total_supplier_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_supplier_price;
            }, 0);
        }

        get total_diff_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_diff_price;
            }, 0);
        }
    }
</script>
