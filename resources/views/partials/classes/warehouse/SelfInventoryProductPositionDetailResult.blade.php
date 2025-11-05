<script>
    class SelfInventoryProductPositionDetailResult {
        constructor(object, parent) {
			this.no_set = ['diff_qty'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this.units = this.parent.parent.parent.product.units;
                if (!this.unit_id) {
                    let unit = this.units.find(val => val.is_base == 1);
                    this.unit_id = unit.unit_id;
                    this.unit_coefficient = unit.unit_coefficient;
                }

            }
            if (this.parent.parent.parent.parent.status == 1 && !this._real_qty) {
                this.real_qty = this.qty;
            }
        }

        get available_qty () {
            let self = this;
            let total = 0;
            for (let i = 0; i < this.parent.results.length; i++) {
                let cur = this.parent.results[i];
                if (cur == self) break;
                total += Number(cur.qty * cur.unit_coefficient);
            }
            return Number(this.parent.qty) - total;
        }

        get remain_qty () {
            let self = this;
            let total = 0;
            for (let i = 0; i < this.parent.results.length; i++) {
                let cur = this.parent.results[i];
                total += Number(cur.qty * cur.unit_coefficient);
                if (cur == self) break;
            }
            return Number(this.parent.qty) - total;
        }


        changeUnit = (index) => {
            let self = this;
            if (this.unit_id) {
                let unit = (this.units || []).find(val => val.unit_id == self.unit_id);
                this.qty = Math.floor(Number(this.available_qty) / Number(unit.unit_coefficient));
                this.unit_coefficient = unit.unit_coefficient;
                // this.qty = qty;
                this.real_qty = this.qty;
                if (this.remain_qty > 0) {
                    this.parent.results.push(new SelfInventoryProductPositionDetailResult({qty: this.remain_qty}, this.parent))
                } else {
                    this.parent.results.splice(index + 1, (this.parent.results.length - (index + 1)));
                }
            }
        }

        get real_qty () {
            return !isUndefined(this._real_qty) ? this._real_qty.toLocaleString('en') : '';
        }

        set real_qty (value) {
            this._real_qty = value ? parseNumberString(value) : 0;
        }


        get diff_qty () {
            return (this._real_qty || 0 ) - this.qty;
        }

        get submit_data() {
            return {
                id: this.id,
                qty: this.qty,
                real_qty: this._real_qty,
                diff_qty: this.diff_qty || 0,
                note: this.note,
                unit_id: this.unit_id,
                unit_coefficient: this.unit_coefficient,
            }
        }

        get data_to_get_stock() {
            return {
                import_lot_id: this.import_lot_id,
                unit_id: this.parent.parent.unit_id,
                position_id: this.parent.position_id,
            };
        }

        get handles() {
            return this._handles || [];
        }

        set handles(value) {
            this._handles = (value || []).map(val => new InventoryDetailHandle(val, this));
        }

        get can_handle() {
            return this.handled_qty < Math.abs(this.real_qty - this.qty) && !this.type_mark;
        }
    }
</script>
