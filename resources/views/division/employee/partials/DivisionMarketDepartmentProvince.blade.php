<script>
    class DivisionMarketDepartmentProvince {
        constructor(object, parent) {
            this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get in_charge() {
            return this._in_charge;
        }
        set in_charge(value) {
            this._in_charge = !!value;
        }

        set province_id(value) {
            let exist = this.parent.provinces.find(val=>val.province_id == value);
            if (!exist) {
                this._province_id = value || '';
            } else {
                this._province_id = '';
            }
        }

        get province_id() {
           return this._province_id || '';
        }

        set vehicleManufacts(value) {
            this._vehicleManufacts = value;
        }

        get vehicleManufacts() {
           return this._vehicleManufacts || [];
        }

        get submit_data() {
            return {
                province_id: this.province_id,
                in_charge: this.in_charge ? 1 : 0,
                vehicle_manufact_ids: this.vehicle_manufact_ids || [],
                vehicleManufacts: this.vehicleManufacts || [],
                is_all_vehicle: this.is_all_vehicle
            }
        }

    }
</script>
