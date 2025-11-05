<script>
    class DeliveryContractVehiclePayload {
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
            this._roads = (value || []).map(val => new DeliveryContractVehiclePayloadRoad(val, this));
        }

        addRoad() {
            if (!this._roads) this._roads = [];
            this._roads.push(new DeliveryContractVehiclePayloadRoad({}, this));
        }

        addRoadDefine(value) {
            if (!this._roads) this._roads = [];
            this._roads.push(new DeliveryContractVehiclePayloadRoad(value, this));
        }

        removeRoad(index) {
            this._roads.splice(index, 1);
        }

        get extra_price() {
            return this._extra_price ? this._extra_price.toLocaleString('en') : 0;
        }

        set extra_price(value) {
            value = parseNumberString(value);
            this._extra_price = value;
        }

        get approve_extra_price() {
            return this._approve_extra_price ? this._approve_extra_price.toLocaleString('en') : 0;
        }

        set approve_extra_price(value) {
            value = parseNumberString(value);
            this._approve_extra_price = value;
        }

        get submit_data() {
            return {
                extra_price: this._extra_price || 0,
                approve_extra_price: this._approve_extra_price || 0,
                vehicle_payload_id: this.vehicle_payload_id,
                roads: this.roads.map(val => val.submit_data)
            }
        }

        get approve_data() {
            return {
                id: this.id,
                approve_extra_price: this._approve_extra_price || 0,
                roads: this.roads.map(val => val.approve_data)
            }
        }
    }
</script>
