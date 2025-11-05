@include('partials.classes.common.TanPhatDeliveryVehiclePayloadRoad')
@include('partials.classes.common.TanPhatDeliveryVehiclePayload')
@include('partials.classes.common.TanPhatDeliveryVehicle')
<script>
    class TanPhatDelivery {
        constructor(object) {
			this.all_vehicle_categories = @json(\App\Model\Common\VehicleCategory::getForSelect());
			this.all_payloads = @json(\App\Model\Common\VehiclePayload::getForSelect());
			this.all_roads = @json(\App\Model\Common\Road::getForSelect());
			this.companies = @json(\App\Model\Common\Company::getForSelect());
			this.all_warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }
        get min_extra_km() {
            return this._min_extra_km || 0;
        }
        set min_extra_km(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._min_extra_km = value;
        }
        get vehicles() {
            return this._vehicles || [];
        }
        set vehicles(value) {
            this._vehicles = (value || []).map(val => new TanPhatDeliveryVehicle(val, this));
        }
        addVehicle() {
            if (!this._vehicles) this._vehicles = [];
            this._vehicles.push(new TanPhatDeliveryVehicle({}, this));
        }
        removeVehicle(index) {
            this._vehicles.splice(index, 1);
        }

        get payloads() {
            return this.vehicles.reduce((acc, cur) => {
                return [...acc, ...cur.payloads];
            }, []);
        }
        get roads() {
            if (this.vehicles[0] && this.vehicles[0].payloads && this.vehicles[0].payloads[0]) return this.vehicles[0].payloads[0].roads;
            return [];
        }
        addRoad() {
            this.payloads.forEach(p => {
                p.addRoad();
            })
        }
        removeRoad(index) {
            this.payloads.forEach(p => {
                p.removeRoad(index);
            })
        }
        updateRoad(index, key) {
            this.payloads.forEach(p => {
                p.roads[index][key] = this.roads[index][key];
            })
        }

        changeRoad(r) {
           r.road_name = this.all_roads.find(val => val.id == r.road_id).name;
           console.log(r.road_name)
        }

        get submit_data() {
            return {
                company_id: this.company_id,
                warehouses: this.warehouses,
                note: this.note,
                vehicles: this.vehicles.map(val => val.submit_data),
                roads: this.roads.map(val => ({
                    road_id: val.road_id,
                    km: val.km,
                    road_cost: val._road_cost || 0,
                }))
            }
        }
    }
</script>
