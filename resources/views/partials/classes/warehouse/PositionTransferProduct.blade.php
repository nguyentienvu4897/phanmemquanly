<script>
    class PositionTransferProduct {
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

        get is_invalid() {
            return this.unit_display_qty < this.qty;
        }

        checkExistLot(lot_id) {
            return !!this.parent.products.find(val => val != this &&
                val.product_id == this.product_id &&
                val.from_position && val.from_position.id == this.from_position.id &&
                val.import_lot && val.import_lot.id == lot_id);
        }

        get coefficient() {
            let unit = this.units.find(val => val.unit_id == this.unit_id);
            if (!unit) return 0;
            return unit.unit_coefficient;
        }

        get unit_display_qty() {
            if (!this.import_lot) return 0;
            return roundNumber((this.import_lot.qty / this.coefficient), 2);
        }

        get submit_data() {
            return {
                position_inventory_result_id: this.position_inventory_result_id,
                self_inventory_result_id: this.self_inventory_result_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                from_position_id: this.from_position ? this.from_position.id : null,
                from_lot_id: this.import_lot ? this.import_lot.id : null,
                to_position_id: this.to_position ? this.to_position.id : null,
                qty: this.qty,
                unit_display_qty: this.unit_display_qty
            }
        }

    }
</script>
