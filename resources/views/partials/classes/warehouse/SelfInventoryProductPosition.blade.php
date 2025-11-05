<script>
    class SelfInventoryProductPosition {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get details() {
            return this._details.filter(val => val.qty != 0) || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new SelfInventoryProductPositionDetail(val, this));
        }

        get rowspan() {
            return this.details.length + this.details.reduce((acc, cur) => {
                return acc + cur.rowspan;
            }, 0);
        }

        get submit_data() {
            return {
                id: this.id,
                position_id: this.position_id,
                qty: this.qty,
                details: this.details.map(val => val.submit_data)
            }
        }

        get data_to_get_stock() {
            return this.details.map(val => val.data_to_get_stock);
        }
    }
</script>
