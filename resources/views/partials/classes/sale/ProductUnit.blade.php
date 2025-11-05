@include('partials.classes.sale.ProductPrice')
<script>
    class ProductUnit {
        constructor(obj, product) {
            this.product = product;
            for (let key in obj) {
                this[key] = obj[key];
            }
            if (this._sale_max_percent_coefficient === undefined) {
                this.sale_max_percent_coefficient = 1;
            }
            this.liquidation_sale_max_percent_coefficient = obj.liquidation_sale_max_percent
        }

        set sale_max_percent_coefficient(value) {
            return this._sale_max_percent_coefficient = Number(value);
        }

        get sale_max_percent_coefficient() {
            return this._sale_max_percent_coefficient || '';
        }

        get according_base_price () {
            return this._according_base_price ;
        }

        set according_base_price (value) {
            this._according_base_price  = !!Number(value);
            if (value) {
                let x = this._sale_max_percent_coefficient * this.prices[0]?._sale_max_percent;
                this.liquidation_sale_max_percent_coefficient = x;
            }
        }

        get liquidation_sale_max_percent_coefficient() {
            if (this.according_base_price ) {
                let x = this._sale_max_percent_coefficient * this.prices[0]._sale_max_percent;
                return x ? Number(x) : 0;
            } else {
                return this._liquidation_sale_max_percent_coefficient;
            }
        }

        set liquidation_sale_max_percent_coefficient(value) {
            this._liquidation_sale_max_percent_coefficient = Number(value);
        }

        get unit_name() {
            let unit = this.product.all_units.find(val => val.id == this.unit_id);
            return unit ? unit.name : 'Chưa đặt';
        }

        get unit_coefficient() {
            if (this.is_base) return 1;
            return this._unit_coefficient || '';
        }

        set unit_coefficient(value) {
            this._unit_coefficient = Number(value);
        }

        get cost_price() {
            return this._cost_price ? this._cost_price.toLocaleString('en') : '';
        }

        set cost_price(value) {
            this._cost_price = parseNumberString(value);
            // this.prices.forEach(price => {
            //     price.price = Number(this._cost_price) * Number(price._coefficient);
            // })
        }

        get buy_price() {
            return this._buy_price ? this._buy_price.toLocaleString('en') : '';
        }

        set buy_price(value) {
            this._buy_price = parseNumberString(value);
        }

        get other_units() {
            if (!this.unit_id || !this.unit_coefficient || this.is_base) return [];
            return this.product.units.filter(val => val != this && val.unit_id && val.unit_coefficient);
        }

        get prices() {
            return this._prices || [];
        }

        set prices(value) {
            this._prices = (value || []).map(val => new ProductPrice(val, this));
        }

        getPriceType(type) {
            return this.prices.find(val => val.price_type_id == type);
        }

        addPrice(price) {
            if (!this._prices) this._prices = [];
            if(price.price_type_id == 5) {
                this._prices.splice(1, 0, new ProductPrice(price, this));
            } else {
                this._prices.push(new ProductPrice(price, this));
            }
        }

        sortPrices() {
            if (this._units) this._units.sort((a, b) => a.price_type_id - b.price_type_id);
        }

        updatePrices(field, value) {
            this.prices.forEach(p => {
                p[field] = value;
            })
        }


        get submit_data() {
            return {
                id: this.id,
                unit_id: this.unit_id,
                is_base: !!this.is_base,
                unit_coefficient: this.is_base ? 1: this._unit_coefficient,
                cost_price: this._cost_price,
                buy_price: this._buy_price,
                sale_max_percent_coefficient: this._sale_max_percent_coefficient,
                liquidation_sale_max_percent: this.liquidation_sale_max_percent_coefficient || 0,
                according_base_price : this.according_base_price,
                prices: this.prices.map(val => val.submit_data),
            }
        }

        get same_price_warning() {
            return this._cost_price == this.getPriceType(1)._price;
        }

        get can_edit() {
            // return true;
            return !this.id || this.product.is_copy;
        }

        get can_delete() {
            return (!this.id || this.product.is_copy) && !this.is_base;
        }

        availableUnits() {
            if (this.is_base) return this.product.all_units.filter(val => val.can_be_base);
            let used = this.product.units.filter(val => val != this).map(val => val.unit_id);
            return this.product.all_units.filter(val => val.can_be_base != 1 && !arrayInclude(used, val.id));
        }
    }
</script>
