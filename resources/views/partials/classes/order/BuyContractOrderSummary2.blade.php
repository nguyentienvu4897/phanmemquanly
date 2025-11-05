<script>
    class BuyContractOrderSummary2 {
        constructor(form, parent) {
			this.no_set = [];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        set products(value) {
            if (value) this._products = value.map(val => new BuyContractOrderSummaryProduct2(val, this));
            else this._products = [];
        }

        get products() {
            return this._products || [];
        }

        get supplier_rowspan() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.supplier_rowspan + 1;
            }, 0);
        }

        get product_details() {
            return this.products.reduce((acc, cur) => {
                return [...acc, ...cur.product_details]
            }, []);
        }

    }
</script>
