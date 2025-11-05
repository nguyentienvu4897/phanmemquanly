<script>
    class ManufactureExpectPrice {
        constructor(obj) {
			this.no_set = ['effect_date'];
			this.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
                this._effect_date = obj.effect_date;
                if (!obj.types) this.types = price_types.map(val => ({...val, price_type_id: val.id}));
            }
        }

        get effect_date() {
            if (!this._effect_date) return '';
            return moment(this._effect_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set effect_date(value) {
            if (!value) return this._effect_date = null;
            this._effect_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get types() {
            return this._types || [];
        }

        set types(value) {
            this._types = (value || []).map(val => new ManufactureExpectPriceType(val));
        }

        addProduct(product) {
            if (!this.except_products) this.except_products = [];
            this.except_products.push(product);
        }

        removeProduct(index) {
            this.except_products.splice(index, 1);
        }

        get submit_data() {
            return {
                manufacture_id: this.manufacture_id,
                effect_date: this._effect_date,
                types: this.types.map(val => val.submit_data),
                product_ids: (this.except_products || []).map(val => val.id),
            }
        }
    }
</script>
