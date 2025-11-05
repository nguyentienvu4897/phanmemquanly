<script>
    class PaymentProfileEmployee extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
        }

        get is_leader() {
            return this._is_leader;
        }

        set is_leader(value) {
            this._is_leader = !!value;
        }

        get rowspan () {
            return this._details.length + 1;
        }

        set details(value) {
            this._details = (value || []).map(val => new PaymentProfileEmployeeDetail(val, this));
        }

        get details() {
            return this._details;
        }

        get sum_price_fuel() {
            return this.details.reduce((acc, cur) => {
                return acc + cur._price_fuel;
            }, 0);
        }

        get sum_approved_total_price_fuel() {
            return this.details.reduce((acc, cur) => {
                return acc + cur._approved_total_price_fuel;
            }, 0);
        }

        get sum_total_price_fuel() {
            return this.details.reduce((acc, cur) => {
                return acc + cur._total_price_fuel;
            }, 0);
        }

        get sum_ticket_price() {
            return this.details.reduce((acc, cur) => {
                return acc + cur._ticket_price;
            }, 0);
        }

        get sum_reality_ticket_price() {
            return this.details.reduce((acc, cur) => {
                return acc + cur._reality_ticket_price;
            }, 0);
        }

        get sum_approved_ticket_price() {
            return this.details.reduce((acc, cur) => {
                return acc + cur._approved_ticket_price;
            }, 0);
        }

        get sum_cost_trip() {
            return this.details.reduce((acc, cur) => {
                return acc + cur._cost_trip;
            }, 0);
        }

        addRoad = () => {
            this._details.push(new PaymentProfileEmployeeDetail({}, this))
        }

        get coefficient_reality() {
            return this._coefficient_reality || 0;
        }

        set coefficient_reality(value) {
            this._coefficient_reality = value;
        }

        get coefficient_satisfy() {
            return this._coefficient_satisfy || 0;
        }

        set coefficient_satisfy(value) {
            this._coefficient_satisfy = value;
        }

        get benefit_rate() {
            return Math.round((this.coefficient_reality / this.parent.total_coefficient_reality_employee) * 100) / 100
        }

        get work_settlement() {
            return this.benefit_rate * this.parent.total_coefficient_satisfy
        }

        get work_arrears() {
            return Math.round ((this.work_settlement - this.coefficient_reality) * 100 ) / 100
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                is_leader: this.is_leader ? 1 : 0,
                coefficient_reality: this.coefficient_reality,
                coefficient_satisfy: this.coefficient_satisfy,
                work_coefficient: this.work_coefficient,
                details: this.details.map(val => val.submit_data),
            }
        }

    }
</script>
