@include('partials.classes.order.DeliveryCostAskingRequestCustomer')
<script>
    class DeliveryCostAskingRequest extends BaseClass {

		before() {
			this.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
		}

        get customers() {
            return this._customers || [];
        }

        set customers(value) {
            this._customers = (value || []).map(val => new DeliveryCostAskingRequestCustomer(val, this));
        }

        addCustomer() {
            let new_item = new DeliveryCostAskingRequestCustomer({}, this);
            if (!this._customers) this._customers = [];
            this._customers.push(new_item);
        }

        removeCustomer(index) {
            this._customers.splice(index, 1);
        }

		checkCustomerExist(customer) {
			return this.customers.find(val => val.customer_id == customer.id);
		}

		clearProducts() {
			this.customers.forEach(c => c.clearProducts())
		}

        get submit_data() {
            return {
				manufacture_id: this.manufacture_id,
                customers: this.customers.map(val => val.submit_data),
                note: this.note
            }
        }

		get reply_data() {
			return {
                customers: this.customers.map(val => val.reply_data),
                comment: this.comment
            }
		}
    }
</script>
