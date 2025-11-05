<script>
    class ProductInPrepickDetail {
        constructor(obj, parent) {
			this.no_set = [];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get total_qty() {
            return this.items.reduce((acc, cur) => {
                return acc + cur.display_qty;
            }, 0)
        }

        get items() {
            return this._items || [];
        }

        set items(value) {
            this._items = (value || []).map(val => new ProductInPrepickDetailItem(val, this));
        }

        get rowspan() {
            return this.items.length + 1;
        }
    }
</script>
