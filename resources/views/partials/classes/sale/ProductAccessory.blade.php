<script>
    class ProductInstallAccessory {
        constructor(obj, product) {
            this.product = product;
            for (let key in obj) {
                this[key] = obj[key];
            }
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
        }

        get unit_name() {
            return this.unit ? this.unit.name : this.units[0].name;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this._qty
            }
        }
    }
</script>
