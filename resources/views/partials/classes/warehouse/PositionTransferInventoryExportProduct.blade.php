<script>
    class PositionTransferInventoryExportProduct {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get submit_data() {
            return {
                to_position_id: this.to_position ? this.to_position.id : null,
                qty: this.qty
            }
        }

    }
</script>
