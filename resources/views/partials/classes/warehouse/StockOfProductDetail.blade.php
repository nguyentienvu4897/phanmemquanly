<script>
    class StockOfProductDetail {
        constructor(obj, parent) {
			this.no_set = [];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get coefficient() {
            return this.parent.coefficient;
        }

        get display_qty() {
            return roundNumber(Number(this.qty) / this.coefficient, 2);
        }
    }
</script>
