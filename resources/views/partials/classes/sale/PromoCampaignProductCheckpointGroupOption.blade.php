<script>
    class PromoCampaignProductCheckpointGroupOption {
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

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                qty: this.qty,
                unit_id: this.unit_id
            }
        }
    }
</script>
