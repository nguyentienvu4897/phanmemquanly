<script>
    class MovingNormRoad {
        constructor(form, parent) {
			this.no_set = ['km'];
			this.types = @json(\App\Model\Common\TransportType::getForSelect());
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.km != null) this.km = form.km;
            }
        }

        get rowspan() {
            return this.transport_types.length + 2;
        }

        get submit_data() {
            return {
                road_id: this.road_id,
                km: this._km,
                transport_types: this.transport_types.map(val => val.submit_data)
            }
        }

        get km() {
            return this._km;
        }

        set km(value) {
            this._km = Number(value);
        }

        get road_id() {
            return this._road_id;
        }

        set road_id(value) {
            this._road_id = value;
            let road = this.available_roads.find(val => val.id = this._road_id);
            if (road) this.km = road.km;
        }

        get transport_types() {
            return this._transport_types || [];
        }

        set transport_types(value) {
            this._transport_types = (value || []).map(val => new MovingNormRoadType(val, this));
        }

        addType() {
            if (!this._transport_types) this._transport_types = [];
            this._transport_types.push(new MovingNormRoadType({}, this));
        }

        removeType(index) {
            this._transport_types.splice(index, 1);
        }

        get available_roads() {
            let used = this.parent.roads.reduce((acc, cur) => {
                if (cur != this) acc.push(cur.road_id);
                return acc;
            }, []);
            return this.parent.all_roads.filter(val => !arrayInclude(used, val.id));
        }
    }
</script>
