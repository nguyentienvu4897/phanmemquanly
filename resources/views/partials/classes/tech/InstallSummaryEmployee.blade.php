@include('partials.classes.tech.InstallSummaryEmployeeRoad')
<script>
    class InstallSummaryEmployee extends BaseChildClass {

        before(form) {
            this.all_employees = EMPLOYEES;
        }

        get roads() {
            return this._roads || [];
        }

        set roads(value) {
            this._roads = (value || []).map(val => new InstallSummaryEmployeeRoad(val, this));
        }

        addRoad() {
            if (!this._roads) this._roads = [];
            this._roads.push(new InstallSummaryEmployeeRoad({}, this));
        }

        removeRoad(index) {
            this._roads.splice(index, 1);
        }

		get sum_road_qty() {
			return this.roads.reduce((acc, cur) => {
				return acc + cur.qty;
			}, 0);
		}

		get sum_road_price() {
			return this.roads.reduce((acc, cur) => {
				return acc + cur.total_price;
			}, 0);
		}

		get move_work() {
			return roundNumber(this.sum_road_hour * (this.parent.moving_coefficient || 0), 2);
		}

		get sum_road_hour() {
			return this.roads.reduce((acc, cur) => {
				return acc + cur.norm_hour;
			}, 0);
		}

        get rowspan() {
            return this.roads.length + 2;
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                roads: this.roads.map(val => val.submit_data),
            }
        }
    }
</script>
