<script>
    class InvoiceShipping2 extends BaseChildClass{

		before(form) {
			this.no_set = ['delivery_expected_time', 'expected_port', 'expected_time'];
			this.ports = @json(App\Model\Order\Port::getForSelect());
			this.conditions = @json(App\Model\Order\ShippingCondition::getForSelect());
			this.shipping_methods = SHIPPING_METHODS;
		}

		after(form) {
            this._delivery_expected_time = form.delivery_expected_time;
            this._expected_port = form.expected_port;
            this._expected_time = form.expected_time;
		}

		get delivery_expected_time() {
			return dateGetter(this._delivery_expected_time);
		}

		set delivery_expected_time(value) {
			this._delivery_expected_time = dateSetter(value);
		}

        get expected_port() {
            return dateGetter(this._expected_port);
        }

        set expected_port(value) {
            this._expected_port = dateSetter(value);
        }

        get expected_time() {
            return dateGetter(this._expected_time);
        }

        set expected_time(value) {
            this._expected_time = dateSetter(value);
        }

        get submit_data() {
            return {
				condition_id: this.condition_id,
				address: this.address,
                delivery_expected_time: this._delivery_expected_time,
                expected_port: this._expected_port,
                expected_time: this._expected_time,
				start_port_id: this.start_port_id,
				end_port_id: this.end_port_id,
				method: this.method
            }
        }
    }
</script>
