<script>
    class PriceCalculateProductCost extends BaseChildClass {

        before(form) {
            this.no_set = ['cost_value'];
			this.decimal = ['value']
        }

		get cost_value() {
			return Math.floor((this._value || 0) * this.parent.exchanged_price / 100);
		}

        get submit_data() {
            return {
				cost_id: this.cost_id,
				value: this._value
            }
        }
    }
</script>
