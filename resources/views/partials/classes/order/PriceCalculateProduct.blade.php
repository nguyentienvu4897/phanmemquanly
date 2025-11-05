@include('partials.classes.order.PriceCalculateProductCost')
@include('partials.classes.sale.ProductPrice')
<script>
    class PriceCalculateProduct extends BaseChildClass {

		before() {
			this.no_set = ['exchanged_price', 'import_tax']
			this.boolean = ['chosen'];
			this.decimal = ['supplier_price', 'import_tax_percent', 'other_cost'];
		}

		after(form) {
			this.import_tax_percent = this.product.import_tax;
			if (this.chosen == null) this.chosen = true;
		}

		get exchanged_price() {
			return Math.floor((this._supplier_price || 0) * this.parent.__exchange_rate)
		}

		get import_tax() {
			return Math.floor(this.exchanged_price * (this._import_tax_percent || 0) / 100);
		}

		get sum_cost() {
			return this.costs.reduce((acc, cur) => {
				return acc + cur.cost_value;
			}, 0)
		}

		get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new PriceCalculateProductCost(val, this));
        }

		get rowspan() {
			return this.costs.length + 1;
		}

		get cost_price() {
			return this.exchanged_price + this.sum_cost + (this._other_cost || 0);
		}

		get _cost_price() {
			return this.cost_price;
		}

		get prices() {
            return this._prices || [];
        }

        set prices(value) {
            this._prices = (value || []).map(val => new ProductPrice(val, this));
        }

		updatePrices(field, value) {
            this.prices.forEach(p => {
                p[field] = value;
            })
        }

		get cost_rowspan() {
			return this.prices.reduce((acc, cur) => {
				return acc + cur.rowspan + 1;
			}, 1);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
				chosen: this.chosen,
				supplier_price: this._supplier_price,
				other_cost: this._other_cost || 0,
				costs: this.costs.map(val => val.submit_data),
				prices: this.prices.map(val => val.submit_data)
            }
        }
    }
</script>
