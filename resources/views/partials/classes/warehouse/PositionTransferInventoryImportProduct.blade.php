<script>
    class PositionTransferInventoryImportProduct {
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
                from_position_id: this.from_position ? this.from_position.id : null,
                qty: this.qty
            }
        }

    }
</script>
