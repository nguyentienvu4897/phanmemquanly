<script>
    class BeginningStockProduct {
        constructor(object, parent) {
			this.no_set = ['warehouse_id'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                if (this.units) this.unit_id = this.units[0].unit_id;
                if (object.unit_id) this.unit_id = object.unit_id;
                if (object.accounting_stock_unit_id) this.unit_id = object.accounting_stock_unit_id;
                if (!this._positions) this._positions = [new BeginningStockProductPosition({}, this)];
                if (!this._qty) this.qty = this.accounting_stock_qty;
            }
        }


        // changeUnit() {
        //     let unit = this.units.find(val => val.unit_id == this.unit_id);
        //     if (unit) {
        //         this.qty = this.accounting_stock_qty / unit.unit_coefficient;
        //     }
        // }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        set positions (value) {
            this._positions = (value || []).map(val => new BeginningStockProductPosition(val, this));
        }

        get positions () {
            return this._positions || [];
        }

        addPosition = () => {
            this._positions.push(new BeginningStockProductPosition({}, this));
        }

        removePosition = (index) => {
            this._positions.splice(index, 1);
        }

        get rowSpan () {
            return this.positions.length + 1;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                unit_id: this.unit_id,
                qty: this._qty || 0,
                positions: this.positions.map(val => val.submit_data)
            }
        }
    }
</script>
