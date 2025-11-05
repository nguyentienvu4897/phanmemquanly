<script>
    class DetailTripReport {
        constructor(details) {
			this.no_set = [];
            this.vehicles = @json(App\Model\Common\Vehicle::getWithDrivers());
			this.vehicleCategories = @json(\App\Model\Common\VehicleCategory::getForSelect());
			this.roads = @json(\App\Model\Common\Road::getForSelect());
            if (details) {
                for (let key in details) {
                    if (!this.no_set.includes(key)) this[key] = details[key];
                }
            }
        }

        get sub() {
            return this._sub || [];
        }

        set sub(value) {
            this._sub = (value || []).map(val => new DetailTripSubReport(val, this));
        }

        get rowspan() {
            return this.sub.length +  1;
        }

        set updated_at(value) {
            this._updated_at = value;
        }

        get updated_at() {
            if (!this._updated_at) return '';
            return moment(this._updated_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        get is_two_way() {
            return this._is_two_way;
        }

        set is_two_way(value) {
            this._is_two_way= !!value;
        }

        get km_additional() {
            return this._km_additional || 0;
        }

        set km_additional(value) {
            this._km_additional = value ? Number(value) : 0;
        }

        get price_additional() {
            return this._price_additional ? this._price_additional.toLocaleString('en') : 0;
        }

        set price_additional(value) {
            this._price_additional = value ? parseNumberString(value) : 0;
        }

        get total_km_actual() {
            return this._total_km_actual;

        }

        set total_cost_transition(value) {
            this._total_cost_transition = value ? parseNumberString(value) : 0;
        }

        get total_cost_transition() {
            return this._total_cost_transition;

        }

        set delivery_tax(value) {
            this._delivery_tax = value ? parseNumberString(value) : 0;
        }

        get delivery_tax() {
            return this._delivery_tax;

        }

        get after_delivery_tax() {
            return parseNumberString(this.total_cost_transition + this.delivery_tax);

        }

        set total_km_actual(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._total_km_actual = value;

        }
    }
</script>
