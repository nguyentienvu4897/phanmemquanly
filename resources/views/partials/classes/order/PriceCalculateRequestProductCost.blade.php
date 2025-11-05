<script>
    class PriceCalculateRequestProductCost extends BaseChildClass {

        before(form) {
            this.no_set = [];
			this.decimal = ['value']
        }

        get submit_data() {
            return {
				cost_id: this.cost_id,
				value: this._value
            }
        }
    }
</script>
