<script>
    class ProductTransferDetail extends BaseChildClass {
        before (form) {

        }

        after (form) {
            if (this.parent.mode != 'show' && !this.unit_id) {
                this.unit_id = this.units[0].unit_id;
                this.unit_name = this.units[0].name;
                this.unit_coefficient = this.units[0].unit_coefficient;
            }
        }

        set qty (value) {
            if (value > Number(this.in_stock)) value = Math.max(this.in_stock, 0);
            this._qty = Number(value);
        }

        get qty () {
            return this._qty || 0;
        }

        changeUnit() {
            let unit = this.units.find(val => this.unit_id == val.unit_id);
            this.unit_coefficient = unit.unit_coefficient;
        }


        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                unit_coefficient: this.unit_coefficient,
                qty: this.qty
            }
        }
    }
</script>
