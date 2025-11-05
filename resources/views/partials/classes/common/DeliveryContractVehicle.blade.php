<script>
    class DeliveryContractVehicle {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this.payloads.length) this.payloads = [{}];
        }

        get summary() {
            return this.parent.parent;
        }

        get available_vehicle_categories() {
            let other = this.parent.vehicles.filter(val => val != this).map(val => val.vehicle_category_id);
            return this.parent.all_vehicle_categories.filter(val => !arrayInclude(other, val.id));
        }

        get payloads() {
            return this._payloads || [];
        }

        set payloads(value) {
            this._payloads = (value || []).map(val => new DeliveryContractVehiclePayload(val, this));
        }

        addPayload() {
            if (!this._payloads) this._payloads = [];
            this._payloads.push(new DeliveryContractVehiclePayload({}, this));
        }

        removePayload(index) {
            if (this._payloads.length <= 1) return;
            this._payloads.splice(index, 1);
        }

        removePayloadByRef(payload) {
            this._payloads = this.payloads.filter(val => val != payload)
        }

        get submit_data() {
            return {
                vehicle_category_id: this.vehicle_category_id,
                payloads: this.payloads.map(val => val.submit_data)
            }
        }

        get approve_data() {
            return {
                payloads: this.payloads.map(val => val.approve_data)
            }
        }
    }
</script>
