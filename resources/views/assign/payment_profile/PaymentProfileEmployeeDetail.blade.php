<script>
    class PaymentProfileEmployeeDetail extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
        }

        get ticket_price() {
            return this._ticket_price ? this._ticket_price.toLocaleString('en') : '';
        }

        set ticket_price(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._ticket_price = value;
        }

        get reality_ticket_price() {
            return this._reality_ticket_price ? this._reality_ticket_price.toLocaleString('en') : '';
        }

        set reality_ticket_price(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._reality_ticket_price = value;
        }

        get approved_ticket_price() {
            return this._approved_ticket_price ? this._approved_ticket_price.toLocaleString('en') : '';
        }

        set approved_ticket_price(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._approved_ticket_price = value;
        }

        get price_fuel() {
            return this._price_fuel ? this._price_fuel.toLocaleString('en') : '';
        }

        set price_fuel(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._price_fuel = value;
        }

        get total_price_fuel() {
            return this._total_price_fuel ? this._total_price_fuel.toLocaleString('en') : '';
        }

        set total_price_fuel(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._total_price_fuel = value;
        }

        get approved_total_price_fuel() {
            return this._approved_total_price_fuel ? this._approved_total_price_fuel.toLocaleString('en') : '';
        }

        set approved_total_price_fuel(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._approved_total_price_fuel = value;
        }

        get cost_trip() {
            return this._cost_trip ? this._cost_trip.toLocaleString('en') : '';
        }

        set cost_trip(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._cost_trip = value;
        }


        get is_2_way() {
            return this._is_2_way;
        }

        set is_2_way(value) {
            this._is_2_way = !!value;
        }

        removeRoad = (ek, dk) => {
            this.parent.details.splice(dk, 1)
        }

        get submit_data() {
            return {
                road_id: this.road_id,
                road_name: this.road_name,
                is_road_enter: this.is_road_enter ? 1 : 0,
                is_2_way: this.is_2_way ? 1 : 0,
                type_car: this.type_car,
                transport_type_id: this.transport_type_id,
                license_plate_id: this.license_plate_id,
                license_plates: this.license_plates,
                km: this.km,
                norm_fuel: this.norm_fuel,
                road_travel_allowance: this.road_travel_allowance,
                price_fuel: this._price_fuel,
                total_price_fuel: this._total_price_fuel,
                approved_total_price_fuel: this._approved_total_price_fuel,
                ticket_price: this._ticket_price,
                reality_ticket_price: this._reality_ticket_price,
                approved_ticket_price: this._approved_ticket_price,
                cost_trip: this._cost_trip,
                note: this.note,
            }
        }


    }
</script>
