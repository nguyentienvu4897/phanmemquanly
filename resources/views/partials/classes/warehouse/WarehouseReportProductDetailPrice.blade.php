<script>
    class WarehouseReportProductDetailPrice {
        constructor(product, parent) {
			this.no_set = [];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
        }

        set qty_after(value) {
            this._qty_after = value;
        }

        get qty_after () {
            return roundNumber(this._qty_after / this.parent.coefficient, 2);
        }

        set qty_companies(value) {
            this._qty_companies = value;
        }

        get qty_companies () {
            return roundNumber(this._qty_companies / this.parent.coefficient, 2);
        }
    }
</script>
