<script>
    class PurchaseInvoiceDelivery extends BaseChildClass {
        before(form) {
			this.no_set = ['time'];
			this.ports = @json(App\Model\Order\Port::getForSelect());
			this.conditions = @json(App\Model\Order\ShippingCondition::getForSelect());
			this.shipping_methods = SHIPPING_METHODS;
            this.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
            this.pick_up_addresses = @json(App\Model\Common\PickUpAddress::getData());
            this.calculateAvailableCondition();
            this.available_addresses = [];
            this.available_ports = [];
		}

		after(form) {
			this._time = form.time;
            if (this.condition_id) {
                this.changeCondition();
                this.changeAddress();
            }
		}

		get time() {
			return dateGetter(this._time);
		}

		set time(value) {
			this._time = dateSetter(value);
		}

        calculateAvailableCondition () {
            this.available_conditions = this.pick_up_addresses.filter(val => val.supplier_id == this.parent.supplier_id);
        }

        changeCondition () {
            this.available_addresses = this.available_conditions.filter(val => val.condition_id == this.condition_id);
            if (this.available_addresses.length == 1) {
                this.address = this.available_addresses[0].address;
            }
            this.available_ports = this.available_addresses;
            console.log(this.available_ports);
            if (this.available_ports.length == 1) {
                this.start_port_id = this.available_ports[0].start_port_id;
            }
        }

        changeAddress () {
            this.available_ports = this.available_ports.filter(val => val.address == this.address);
            if (this.available_ports.length == 1) {
                this.start_port_id = this.available_ports[0].start_port_id;
            }
        }

        changePort () {
            this.available_addresses = this.available_addresses.filter(val => val.start_port_id = this.start_port_id);
            if (this.available_addresses.length == 1) {
                this.address = this.available_addresses[0].address;
            }
        }

        get submit_data() {
            return {
				condition_id: this.condition_id,
				address: this.address,
				start_port_id: this.start_port_id,
				time: this._time,
				method: this.method,
                group_end_port_id: this.group_end_port_id,
                products: JSON.stringify(this.products)
            }
        }
    }
</script>
