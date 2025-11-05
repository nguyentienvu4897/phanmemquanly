@include('partials.classes.order.PriceCalculateProduct')
<script>
    class PriceCalculate extends BaseClass {

		before() {
			this.decimal = ['exchange_rate'];
		}

		get check_all() {
			return this.products.every(p => p.chosen);
		}

		set check_all(value) {
			this.products.forEach(p => p.chosen = value);
		}

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new PriceCalculateProduct(val, this));
        }

		get chosen_products() {
			return this.products.filter(p => p.chosen);
		}

		get has_cost_products() {
			return this.chosen_products.filter(p => p.costs.length);
		}

		useRequest(request) {
			this.price_calculate_request_id = request.id;
			this.price_calculate_request = request;
			this.currency = request.currency;
			this.products = request.products;
		}

		get is_foreign() {
			return this.currency != 'VNĐ';
		}

		get __exchange_rate() {
			if (!this.is_foreign) return 1;
			return this._exchange_rate || 0;
		}

        get submit_data() {
            return {
                products: this.products.map(val => val.submit_data),
                note: this.note,
				exchange_rate: this.__exchange_rate,
				price_calculate_request_id: this.price_calculate_request_id
            }
        }
    }
</script>
