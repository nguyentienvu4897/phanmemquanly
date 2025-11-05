<script>
    class ProductInPrepickDetailItem {
        constructor(obj, parent) {
			this.no_set = [];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get display_qty() {
            if (!this.parent.parent.coefficient) return 0;
            return roundDown(Number(this.qty) / this.parent.parent.coefficient, 2);
        }
    }
</script>
