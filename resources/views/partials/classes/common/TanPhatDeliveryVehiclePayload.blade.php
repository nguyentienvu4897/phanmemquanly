<script>
    class TanPhatDeliveryVehiclePayload {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this.roads.length) this.roads = this.parent.parent.roads.map(val => ({}));
        }
        get available_payloads() {
            let other = this.parent.payloads.filter(val => val != this).map(val => val.vehicle_payload_id);
            return this.parent.parent.all_payloads.filter(val => !arrayInclude(other, val.id));
        }
        get roads() {
            return this._roads || [];
        }
        set roads(value) {
            this._roads = (value || []).map(val => new TanPhatDeliveryVehiclePayloadRoad(val, this));
        }
        addRoad() {
            if (!this._roads) this._roads = [];
            this._roads.push(new TanPhatDeliveryVehiclePayloadRoad({}, this));
        }

        addRoadDefine(value) {
            if (!this._roads) this._roads = [];
            this._roads.push(new TanPhatDeliveryVehiclePayloadRoad(value, this));
        }

        removeRoad(index) {
            this._roads.splice(index, 1);
        }
        get driver_salary() {
            return this._driver_salary ? this._driver_salary.toLocaleString('en') : 0;
        }
        set driver_salary(value) {
            value = parseNumberString(value);
            this._driver_salary = value;
        }
        get fuel() {
            return this._fuel || 0;
        }
        set fuel(value) {
            value = parseFloat(value);
            this._fuel = value;
        }
        get depreciation() {
            return this._depreciation ? this._depreciation.toLocaleString('en') : 0;
        }
        set depreciation(value) {
            value = parseNumberString(value);
            this._depreciation = value;
        }
        get bribery_cost() {
            return this._bribery_cost ? this._bribery_cost.toLocaleString('en') : 0;
        }
        set bribery_cost(value) {
            value = parseNumberString(value);
            this._bribery_cost = value;
        }
        get submit_data() {
            return {
                driver_salary: this._driver_salary || 0,
                fuel: this._fuel || 0,
                depreciation: this._depreciation || 0,
                vehicle_payload_id: this.vehicle_payload_id,
                bribery_cost: this._bribery_cost || 0,
                roads: this.roads.map(val => val.submit_data)
            }
        }
    }
</script>
