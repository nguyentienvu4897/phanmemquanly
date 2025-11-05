<script>
    class PositionInventoryItemProductDetailResult {
        constructor(object, parent) {
			this.no_set = ['diff_qty', 'unit_id'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.inventory_all = !!(this.inventory_all || 0);
            if (this.parent.parent.parent.parent.parent.status == 1 && !this._real_qty) {
                this._real_qty = '';
            }
            this._unit_id = object.unit_id;
            this.units = this.parent.parent.parent.product.units || [];
            if (!this._unit_id) {
                let unit = (this.units || []).find(val => val.is_base == 1);
                this._unit_id = unit.unit_id;
                this.unit_coefficient = unit.unit_coefficient;
            }
            if (!this._real_qty) {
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

        set unit_id (value) {
            this.old_unit_id = this._unit_id;
            this._unit_id = value;
        }

        get unit_id () {
            return this._unit_id;
        }

        changeUnit = (index) => {
            let self = this;
            if (this.unit_id) {
                let unit = (this.units || []).find(val => val.unit_id == this.unit_id);
                let qty = Math.floor(Number(this.available_qty) / Number(unit.unit_coefficient));
                if (qty == 0) {
                    toastr.warning('Số lượng không đủ để quy đổi!');
                    this._unit_id = this.old_unit_id;
                    return false;
                }
                this.qty = qty;
                this.unit_coefficient = unit.unit_coefficient;
                this._real_qty = this.qty;
                if (this.remain_qty > 0) {
                    this.parent.results.push(new PositionInventoryItemProductDetailResult({qty: this.remain_qty}, this.parent))
                } else {
                    this.parent.results.splice(index + 1, (this.parent.results.length - (index + 1)));
                }
            }
        }

        set real_qty (value) {
            this._real_qty = value ? parseNumberString(value) : 0;
        }

        get real_qty () {
            return !isUndefined(this._real_qty) ? this._real_qty.toLocaleString('en') : '';
        }

        get diff_qty () {
            return (this._real_qty || 0) - this.qty;
        }


        get submit_data() {
            return {
                id: this.id,
                unit_coefficient: this.unit_coefficient,
                unit_id: this.unit_id,
                qty: this.qty,
                real_qty: this._real_qty || 0,
                diff_qty: this.diff_qty || 0,
                note: this.note,
                inventory_all: this.diff_qty != 0 ? (this.inventory_all ? 1 : 0) : 0
            }
        }


    }
</script>
