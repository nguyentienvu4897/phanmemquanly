<script>
    class DeliveryPaymentRequestDetail {
        constructor(object, parent) {
			this.no_set = ['need_payment'];
			this.set_on_trip = ['total_cost_transition', 'driver_cost', 'depreciation', 'activities']
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.need_payment = object.need_payment != null ? !!object.need_payment : true;
            this.approved = object.approved != null ? !!object.approved : true;
            if (object.delivery_trip) this.activities = object.delivery_trip.activities;
        }

        get vehicle_supplier() {
            if (this.vehicle_owner) return this.vehicle_owner.fullname;
            if (this.vehicle_company) return this.vehicle_company.name;
        }

        get activities() {
            return this._activities || [];
        }

        set activities(value) {
            this._activities = (value || []).map(val => new DeliveryPaymentRequestDetailActivity(val, this));
        }

        get delivery_trip() {
            return this._delivery_trip;
        }

        set delivery_trip(value) {
            this._delivery_trip = value;
            if (value) {
                this.set_on_trip.forEach((key) => {
                    if (value[key]) this[key] = value[key];
                })
            }
        }

        get cost_after_tax() {
            return Number(this.total_cost_transition) + Number(this.tax);
        }

        get rowspan() {
            return this.activities.length + 1;
        }

        // 13/10/22
        get delivery_recipe() {
            if(this._delivery_trip) {

                if (this.delivery_trip.road2.is_tanphat) {

                    let driver_cost = Number(this.delivery_trip.road2.road_cost) +
                        this.delivery_trip.road2.bribery_cost * this.delivery_trip.total_km_actual +
                        this.delivery_trip.road2.driver_salary * this.delivery_trip.total_km_actual +
                        this.delivery_trip.road2.fuel *  this.delivery_trip.road2.fuel_price *  this.delivery_trip.total_km_actual;

                    return Number(driver_cost) + this.delivery_trip.road2.depreciation  * this.delivery_trip.total_km_actual;
                }

                // return Number(this.delivery_trip.road2.cost);
                return Number(this.delivery_trip.total_cost_transition - this.delivery_trip.price_additional);

            } else {
                if (this.road2.is_tanphat) {
                    let driver_cost = Number(this.road2.road_cost) +
                        this.road2.bribery_cost * this.total_km_actual +
                        this.road2.driver_salary * this.total_km_actual +
                        this.road2.fuel *  this.road2.fuel_price *  this.total_km_actual;
                    return Number(driver_cost) + this.road2.depreciation  * this.total_km_actual;
                }

                // total_cost_transition price_additional

                return Number(this.total_cost_transition - this.price_additional);
            }

        }

        get extra_km() {
            if(this._delivery_trip) {
                if (!this.delivery_trip.road2 || this.delivery_trip.total_km_actual <= Number(this.delivery_trip.road2.km) + Number(this.delivery_trip.road2.min_extra_km)) return 0;
                return this.delivery_trip.total_km_actual - this.delivery_trip.road2.km - this.delivery_trip.road2.min_extra_km;
            } else {
                if (!this.road2 || this.total_km_actual <= Number(this.road2.km) + Number(this.road2.min_extra_km)) return 0;
                return this.total_km_actual - this.road2.km - this.road2.min_extra_km;
            }

        }

        get extra_price() {
            if(this._delivery_trip) {
                if (!this.delivery_trip.road2) return 0;
                return (this.delivery_trip.road2.extra_price);
            } else {
                if (!this.road2) return 0;
                return (this.road2.extra_price);
            }

        }
        //

        get submit_data() {
            return {
                delivery_trip_id: this.delivery_trip_id,
                need_payment: this.need_payment,
                note: this.note
            }
        }

        get approve_data() {
            return {
                delivery_trip_id: this.delivery_trip_id,
                approved: this.approved
            }
        }
    }
</script>
