<script>
    class ContractDeliveryManageDetail {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get total_cost_transition() {
            return this._total_cost_transition || 0;
        }

        set total_cost_transition(value) {
            this._total_cost_transition = Number(value);
        }

        // get total_km_actual() {
        //     return this._total_km_actual || 0;
        // }

        // set total_km_actual(value) {
        //     this._total_km_actual = Number(value);
        // }

        get vehicle_owner() {
            return this._vehicle_owner ? this._vehicle_owner.fullname : "Tân Phát";
        }

        set vehicle_owner(value) {
            this._vehicle_owner = value;
        }

        // getTransitionType() {
        //     let type = TRANSITION_TYPES.find(val => val.id == this.transition_type);
        //     return type ? type.name : '';
        // }

        get driver_type() {
            return this.driver_id ? 'Tài xế ngoài' : 'Tài xế Tân Phát';
        }

    }
</script>
