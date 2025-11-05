<script>
    class ComboCampaignProduct {
        constructor(object, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                max_qty: this.max_qty,
                buy_qty: this.buy_qty,
                note: this.note
            }
        }
    }
</script>
