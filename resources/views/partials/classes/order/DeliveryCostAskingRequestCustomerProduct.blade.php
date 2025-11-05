<script>
    class DeliveryCostAskingRequestCustomerProduct extends BaseChildClass {

		before(form) {
			this.number = ['qty'];
		}

		after(form) {
			if (this._qty == null) this._qty = 1;
		}

		get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
				qty: this._qty
            }
        }
    }
</script>
