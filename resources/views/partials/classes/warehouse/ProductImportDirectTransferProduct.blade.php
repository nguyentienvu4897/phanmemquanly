<script>
    class ProductImportDirectTransferProduct {
        constructor(product, parent) {
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    this[key] = product[key];
                }
                if (!this.unit_id) this.unit_id = this.units[0].unit_id;
                if (!this._changed_qty)this._changed_qty = this.product_qty * this.units[0].unit_coefficient;
            }
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get unit_coefficient() {
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }

        set product_qty(value) {
            this._product_qty = Number(value);
        }

        get product_qty() {;
            return this._product_qty || 0;
        }

        set qty(value) {
            if (this._product_qty) {
                if (Number(value) >= this._product_qty / this.unit_coefficient) {
                    this._qty = Number(this._product_qty / this.unit_coefficient);
                } else {
                    this._qty = Number(value);
                }
            } else {
                this._qty = Number(value);
            }
        }

        get qty() {
            return this._qty || 0;
        }

        set changed_qty(value) {
            this._changed_qty = Number(value);
        }

        get changed_qty() {
            return this._changed_qty || 0;
        }

        changeUnit() {
            if (this.unit_id) this._qty = this.product_qty / this.unit_coefficient;
            if (this.unit_id) this._changed_qty = this.qty * this.unit_coefficient;
        }

        changeQty() {
            if (this.qty) this._changed_qty = this.qty * this.unit_coefficient;
            if (this.qty == 0) this._changed_qty = 0;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                product_code: this.product_code,
                unit_id: this.unit_id,
                qty: this._qty,
                changed_qty: this._changed_qty,
            }
        }
    }
</script>
