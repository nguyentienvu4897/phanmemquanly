<script>
    class PriceAskingRequestProduct extends BaseChildClass {

		get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

		get price() {
			if (this.mode == 'show') return this._price;
			else {
				if (!this.unit || !this.unit.prices) return 0;
				let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
				return (price_type.price || 0);
			}
        }

		set price(value) {
			this._price = value;
		}

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
            }
        }
    }
</script>
