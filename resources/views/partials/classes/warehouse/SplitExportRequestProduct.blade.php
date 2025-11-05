<script>
    class SplitExportRequestProduct {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
            this.parent.groupRecipe();
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get unit_id() {
            return this._unit_id;
        }

        set unit_id(value) {
            this._unit_id = value;
            this.parent.groupRecipe();
        }

        get unit_coefficient() {
            if (this.parent.mode == 'show') return this._unit_coefficient;
            return this.unit ? this.unit.unit_coefficient : 1;
        }

        set unit_coefficient(value) {
            this._unit_coefficient = Number(value);
        }

        get recipe_products() {
            return this._recipe_products || [];
        }

        set recipe_products(value) {
            this._recipe_products = (value || []).map(val => new SplitExportRequestProductRecipe(val, this));
        }

        get rowspan() {
            return this.recipe_products.length + 1;
        }

        get is_invalid() {
            return this.qty > this.in_stock;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                recipe_products: this.recipe_products.map(val => val.submit_data)
            }
        }
    }
</script>
