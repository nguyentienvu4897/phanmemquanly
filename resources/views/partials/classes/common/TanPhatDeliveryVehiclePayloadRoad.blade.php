<script>
    class TanPhatDeliveryVehiclePayloadRoad {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }
        get available_roads() {
            // let other = this.parent.roads.filter(val => val != this).map(val => val.road_id);
            // return this.parent.parent.parent.all_roads.filter(val => !arrayInclude(other, val.id));
            return this.parent.parent.parent.all_roads;
        }
        get km() {
            return this._km || '';
        }
        set km(value) {
            value = Number(value);
            this._km = value;
        }
        get road_id() {
            return this._road_id;
        }
        set road_id(value) {
            this._road_id = value;
            let road = this.available_roads.find(val => val.id == this._road_id);
            if (road) this.km = road.km;
        }
        get road_cost() {
            return this._road_cost ? this._road_cost.toLocaleString('en') : 0;
        }
        set road_cost(value) {
            value = parseNumberString(value);
            this._road_cost = value;
        }

        getNameRoad = function () {
            return this.road_name;
        }

        get road_name() {
            if(this._road_name) return this._road_name;

            if(this._road_id) {
                let road = this.available_roads.find(val => val.id == this._road_id);
                return road.name || road.text;
            }

            return '';
        }

        set road_name(val) {
            this._road_name = val;
        }

        get submit_data() {
            return {
                road_cost: this._road_cost || 0,
                road_id: this.road_id,
                km: this.km
            }
        }
    }
</script>
