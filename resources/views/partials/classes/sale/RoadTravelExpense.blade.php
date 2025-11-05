<script>
    class RoadTravelExpense extends BaseClass {

        before(form) {
        }

        after(form) {

        }

        set name(value) {
            this._name = value
        }

        get name() {
            return this._name;
        }

        get km() {
            return this._km;
        }

        set km(value) {
          this._km = value;
        }

        set road_tmp_id(value) {
          this._road_tmp_id = value;
        }

        get road_tmp_id() {
          return this._road_tmp_id;
        }

        set road_id(value) {
          this._road_id = value;
        }

        get road_id() {
          return this._road_id || this.road_tmp_id;
        }

        get travel_cost() {
          return this._travel_cost ? this._travel_cost.toLocaleString('en') : 0;
        }

        set travel_cost(value) {
          this._travel_cost = value ? parseNumberString(value) : 0;
        }

        get fuel_cost() {
          return this._fuel_cost ? this._fuel_cost.toLocaleString('en') : 0;
        }

        set fuel_cost(value) {
          this._fuel_cost = value ? parseNumberString(value) : 0;
        }

        get total_cost() {
          let total = (this._fuel_cost || 0) + (this._travel_cost || 0);
          return roundNumber(total).toLocaleString('en')
        }

        set id(value) {
          this._id = value;
        }

        get id () {
          return this._id;
        }

        set total_cost(value) {
          this._total_cost = (this._fuel_cost || 0) + (this._travel_cost || 0);
        }

        get submit_data() {
            return {
                id: this.id,
                road_id: this.road_id,
                fuel_cost: this._fuel_cost,
                travel_cost: this._travel_cost,
                total_cost: this._fuel_cost + this._travel_cost
            }
        }
    }
</script>
