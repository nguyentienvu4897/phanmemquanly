@include('partials.classes.order.PriceCalculateRequestProductCost')
<script>
    class PriceCalculateRequestProduct extends BaseChildClass {

		before() {
			this.boolean = ['chosen'];
			this.decimal = ['supplier_price'];
		}

		after(form) {
			if (!this._costs && this.product && this.product.manufacture && this.product.manufacture.costs) {
				this.costs = this.product.manufacture.costs;
			}
			if (this.chosen == null) this.chosen = true;
		}

		get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new PriceCalculateRequestProductCost(val, this));
        }

		get rowspan() {
			return this.costs.length + 1;
		}

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
				chosen: this.chosen,
				supplier_price: this._supplier_price,
				costs: this.costs.map(val => val.submit_data)
            }
        }
    }
</script>
