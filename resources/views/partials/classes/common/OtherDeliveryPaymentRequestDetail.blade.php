<script>
    class OtherDeliveryPaymentRequestDetail {
        constructor(object, parent) {
			this.no_set = ['need_payment'];
			this.set_on_trip = ['total_cost_transition', 'driver_cost', 'depreciation']
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.need_payment = object.need_payment != null ? !!object.need_payment : true;
            this.approved = object.approved != null ? !!object.approved : true;
        }

        get vehicle_supplier() {
            if (this.vehicle_owner) return this.vehicle_owner.fullname;
            if (this.vehicle_company) return this.vehicle_company.name;
        }

        get other_delivery_trip() {
            return this._other_delivery_trip;
        }

        set other_delivery_trip(value) {
            this._other_delivery_trip = value;
            if (value) {
                this.set_on_trip.forEach((key) => {
                    if (value[key]) this[key] = value[key];
                })
            }
        }

        get submit_data() {
            return {
                other_delivery_trip_id: this.other_delivery_trip_id,
                need_payment: this.need_payment,
                note: this.note
            }
        }

        get approve_data() {
            return {
                other_delivery_trip_id: this.other_delivery_trip_id,
                approved: this.approved
            }
        }
    }
</script>
