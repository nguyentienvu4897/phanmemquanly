<script>
    class ComboCampaignCheckpointGroupOptionProduct {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                if (!this.unit_id) this.unit_id = this.units[0].unit_id;
            }
        }

        get max_qty() {
            return this._max_qty || 0;
        }

        set max_qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._max_qty = value;
        }

        get note() {
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get unit_id() {
            return this._unit_id;
        }

        set unit_id(value) {
            this._unit_id = value;
            this.parent.parent.parent.parent.calcPromotion(this.parent.parent.parent.parent);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                qty: this.qty,
                max_qty: this.max_qty,
                note: this.note,
                unit_id: this.unit_id
            }
        }
    }
</script>
