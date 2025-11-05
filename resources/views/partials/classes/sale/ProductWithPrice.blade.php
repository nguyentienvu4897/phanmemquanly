@include('partials.classes.sale.ProductUnit')
<script>
    class ProductWithPrice {
        constructor(product, mode = "update") {
			this.all_units = @json(\ App\Model\Product\Unit::select(['id', 'name'])->get());
			this.no_set = [];
			this.price_types = price_types;
            this.mode = mode;
            if (product) this.setData(product);
            this.syncPrices();
            this.unit = this.units[0].unit_id;
        }

        get manufacture_name() {
            return this.manufacture ? this.manufacture.name : '';
        }

        get norm() {
            if (!this._norm)  return '';
            return this._norm;
        }

        set norm(value) {
            this._norm = Number(value);
        }

        get current_unit() {
            return this.units.find(val => val.unit_id == this.unit);
        }

        get units() {
            return this._units || [];
        }

        set units(value) {
            this._units = (value || []).map(val => new ProductUnit(val, this));
            this.syncPrices();
        }

        get rowspan() {
            if (this.mode == 'updating') {
                return this.current_unit.prices.length + 1;
            } else {
                return this.current_unit.prices.reduce((acc, cur) => {
                    return acc + cur.rowspan + 1;
                }, 1);
            }
        }

        setData(data) {
            for (let key in data) {
                this[key] = data[key];
            }
        }

        syncPrices() {
            this.units.forEach(unit => {
                this.price_types.forEach(type => {
                    if (!unit.getPriceType(type.id)) unit.addPrice({price_type_id: type.id})
                })
                unit.sortPrices();
            })
        }

        get submit_data() {
            return {
                id: this.id,
                unit_id: this.unit,
                norm: this._norm,
                cost_price: (this.current_unit && this.current_unit._cost_price) ? this.current_unit._cost_price : null,
                liquidation_sale_max_percent: (this.current_unit && this.current_unit._liquidation_sale_max_percent_coefficient) ? this.current_unit._liquidation_sale_max_percent_coefficient : null,
                prices: this.current_unit ? this.current_unit.prices.map(val => val.submit_data) : null
            }
        }
    }
</script>
