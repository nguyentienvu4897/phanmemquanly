@include('partials.classes.sale.ProductExpectedPrice')
<script>
    class ProductPrice {
        constructor(obj, parent) {
            this.parent = parent;
            for (let key in obj) {
                this[key] = obj[key];
            }
            this.price = obj.price;
            this.current_price = this.price;
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        set price(value) {
            this._price = parseNumberString(value);
            if (this.price_type_id == 1) this.parent.updatePrices('_price', this._price);
        }

        get coefficient() {
            if (!this._coefficient) return 0;
            return this._coefficient;
        }

        set coefficient(value) {
            this._coefficient = Number(value);
            this.price = Math.round(this._coefficient * Number(this.parent._cost_price) / 100) * 100;
            if (this.price_type_id == 1) this.parent.updatePrices('_coefficient', this._coefficient);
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
            if (this.price_type_id == 1) this.parent.updatePrices('_sale_max_percent', this._sale_max_percent);
        }

        get recipe_price() {
            return this.parent._cost_price * this.coefficient;
        }

        get rowspan() {
            return this.expected_prices.length + 1;
        }

        get expected_prices() {
            return this._expected_prices || [];
        }

        set expected_prices(value) {
            this._expected_prices = (value || []).map(val => new ProductExpectedPrice(val, this));
        }

        addExpectedPrice() {
            if (!this._expected_prices) this._expected_prices = [];
            this._expected_prices.push(new ProductExpectedPrice({}, this));
        }

        removeExpectedPrice(index) {
            this.expected_prices.splice(index, 1);
        }

        get submit_data() {
            return {
                price_type_id: this.price_type_id,
                coefficient: this.coefficient,
                sale_max_percent: this.sale_max_percent || 0,
                price: this._price ? this._price : 0,
                expected_prices: this.expected_prices.map(val => val.submit_data)
            }
        }
    }
</script>
