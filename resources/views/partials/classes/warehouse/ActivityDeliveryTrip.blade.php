<script>
    class ActivityDeliveryTrip {
        constructor(form, parent) {
			this.no_set = [];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get submit_data() {
            return {
                delivery_trip_id: this.delivery_trip_id,
            }
        }

        get total_km_actual() {
            return this._total_km_actual || 0;
        }

        set total_km_actual(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._total_km_actual = value;
        }

        get total_cost_transition() {
            return !isUndefined(this._total_cost_transition) ? this._total_cost_transition.toLocaleString('en') : '';
        }

        set total_cost_transition(value) {
            this._total_cost_transition = parseNumberString(value);
        }

        get road_cost() {
            if (!this.road) return 0;
            return Number(this.road.cost);
        }

        get extra_km() {
            if (!this.road || this.total_km_actual <= Number(this.road.km) + Number(this.road.min_extra_km)) return 0;
            return this.total_km_actual - this.road.km;
        }

        get extra_price() {
            if (!this.road) return 0;
            return Number(this.road.extra_price);
        }

        get vehicle_supplier() {
            if (this.vehicle_owner) return this.vehicle_owner.fullname;
            if (this.vehicle_company) return this.vehicle_company.name;
        }
    }
</script>
