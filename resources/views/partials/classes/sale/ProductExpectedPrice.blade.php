<script>
    class ProductExpectedPrice {
        constructor(obj, parent) {
        	this.no_set = ['effect_date', 'price'];
            this.parent = parent;
            for (let key in obj) {
                if (!this.no_set.includes(key)) this[key] = obj[key];
            }
            this.price = obj.price;
            this._effect_date = obj.effect_date;
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : '';
        }

        set price(value) {
            this._price = roundNumber(parseNumberString(value), 2);
        }

        get coefficient() {
            if (!this._coefficient) return 0;
            return this._coefficient;
        }

        set coefficient(value) {
            this._coefficient = Number(value);
            this._price = this._coefficient * Number(this.parent.parent._cost_price);
        }

        get sale_max_percent() {
            if (!this._sale_max_percent)  return 0;
            return this._sale_max_percent;
        }

        set sale_max_percent(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > 100) value = 100;
            this._sale_max_percent = value;
        }

        get recipe_price() {
            return this.parent.parent._cost_price * this.coefficient;
        }

        get effect_date() {
            if (!this._effect_date) return '';
            return moment(this._effect_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set effect_date(value) {
            if (!value) return this._effect_date = null;
            this._effect_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get submit_data() {
            return {
                id: this.id,
                coefficient: this.coefficient,
                sale_max_percent: this.sale_max_percent || 0,
                price: this._price ? this._price : null,
                effect_date: this._effect_date
            }
        }
    }
</script>
