<script>
    class InventoryProductPosition {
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
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new InventoryProductPositionDetail(val, this));
        }

        get rowspan() {
            return this.details.length + 2;
        }

        get submit_data() {
            return {
                position_id: this.position_id,
                details: this.details.map(val => val.submit_data)
            }
        }

        get data_to_get_stock() {
            return this.details.map(val => val.data_to_get_stock);
        }
    }
</script>
