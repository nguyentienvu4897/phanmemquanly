<script>
    class RecipeProduct {
        constructor(obj, product) {
            this.product = product;
            for (let key in obj) {
                this[key] = obj[key];
            }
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

        get guarantee_data() {
            return this._guarantee_data;
        }

        set guarantee_data(value) {
            this._guarantee_data = value;
        }


        get submit_data() {
            return {
                product_id: this.product_id,
                qty: this._qty
            }
        }
    }
</script>
