<script>
    class SelfInventoryOtherProduct {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            this.units = @json(\App\Model\Product\Unit::getForSelect());
            this.warehouse_positions = @json(\App\Model\Warehouse\Position::getForSelect()).filter(val => arrayInclude(this.parent.warehouses, val.warehouse_id));
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (object.type == 'new') {
                if (!this._positions) this._positions = [];
                this._positions.push({position_id: ''});
            }
        }

        set positions(value) {
            if (value) {
                this._positions = value;
            } else {
                this._positions
            }
        }

        get positions() {
            return this._positions;
        }

        addPosition () {
            this._positions.push({
                position_id: '',
                real_qty: ''
            });
        }

        removePosition (index) {
            this._positions.splice(index, 1);
        }

        get rowspan() {
            return (this.positions ? (this.positions.length + 1) : 0);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                unit_id: this.unit_id,
                positions: this.positions,
                qty: this.qty || 0
            }
        }


    }
</script>
