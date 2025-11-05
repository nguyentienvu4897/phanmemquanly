<script>
    class StockCardProductDetailLot {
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

        get change() {
            return roundNumber(Number(this._change) / this.coefficient, 2);
        }

        set change(value) {
            this._change = Number(value);
        }

    }
</script>
