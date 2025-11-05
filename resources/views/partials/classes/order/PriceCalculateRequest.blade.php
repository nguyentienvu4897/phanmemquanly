@include('partials.classes.order.PriceCalculateRequestProduct')
<script>
    class PriceCalculateRequest extends BaseClass {

		before() {
			this.currencies = currencies;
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
            this._products = (value || []).map(val => new PriceCalculateRequestProduct(val, this));
        }

		get chosen_products() {
			return this.products.filter(p => p.chosen);
		}

		get has_cost_products() {
			return this.chosen_products.filter(p => p.costs.length);
		}

		useRequest(request) {
			this.price_asking_request_id = request.id;
			this.price_asking_request = request;
			this.products = request.products;
		}

        get submit_data() {
            return {
                products: this.products.map(val => val.submit_data),
                note: this.note,
				currency: this.currency,
				price_asking_request_id: this.price_asking_request_id
            }
        }
    }
</script>
