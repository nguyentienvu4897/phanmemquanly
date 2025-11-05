<script>
    class InlandPurchaseInvoiceDelivery extends BaseChildClass {
        before(form) {
			this.no_set = ['time'];
			
		}

		after(form) {
			this._time = form.time;

		}

		get time() {
			return dateGetter(this._time);
		}

		set time(value) {
			this._time = dateSetter(value);
		}



        get submit_data() {
            return {
				address: this.address,
				time: this._time,
                products: JSON.stringify(this.products)
            }
        }
    }
</script>
