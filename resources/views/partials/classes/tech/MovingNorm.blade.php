@include('partials.classes.tech.MovingNormRoadType')
@include('partials.classes.tech.MovingNormRoad')
<script>
    class MovingNorm {
        constructor(form) {
			this.no_set = [];
			this.all_roads = @json(\App\Model\Common\Road::getForSelect());
			this.companies = @json(\App\Model\Common\Company::getForSelect());
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get coefficient() {
            return this._coefficient;
        }

        set coefficient(value) {
            value = Number(value);
            this._coefficient = value;
        }

        get suburban_salary() {
            return this._suburban_salary ? this._suburban_salary.toLocaleString('en') : 0;
        }

        set suburban_salary(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._suburban_salary = value;
        }

        get move_support() {
            return this._move_support ? this._move_support.toLocaleString('en') : 0;
        }

        set move_support(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._move_support = value;
        }

        get hotel_support_ticket_1() {
            return this._hotel_support_ticket_1 ? this._hotel_support_ticket_1.toLocaleString('en') : 0;
        }

        set hotel_support_ticket_1(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._hotel_support_ticket_1 = value;
        }

        get hotel_support_ticket_2() {
            return this._hotel_support_ticket_2 ? this._hotel_support_ticket_2.toLocaleString('en') : 0;
        }

        set hotel_support_ticket_2(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._hotel_support_ticket_2 = value;
        }

        get hotel_support_no_ticket_1() {
            return this._hotel_support_no_ticket_1 ? this._hotel_support_no_ticket_1.toLocaleString('en') : 0;
        }

        set hotel_support_no_ticket_1(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._hotel_support_no_ticket_1 = value;
        }

        get hotel_support_no_ticket_2() {
            return this._hotel_support_no_ticket_2 ? this._hotel_support_no_ticket_2.toLocaleString('en') : 0;
        }

        set hotel_support_no_ticket_2(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._hotel_support_no_ticket_2 = value;
        }

        get fuel_support() {
            return this._fuel_support ? this._fuel_support.toLocaleString('en') : 0;
        }

        set fuel_support(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._fuel_support = value;
        }

        get non_contracting_price() {
            return this._non_contracting_price ? this._non_contracting_price.toLocaleString('en') : 0;
        }

        set non_contracting_price(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._non_contracting_price = value;
        }

        get t7_support() {
            return this._t7_support ? this._t7_support.toLocaleString('en') : 0;
        }

        set t7_support(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._t7_support = value;
        }

        get cn_support() {
            return this._cn_support ? this._cn_support.toLocaleString('en') : 0;
        }

        set cn_support(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._cn_support = value;
        }

        get roads() {
            return this._roads || [];
        }

        set roads(value) {
            this._roads = (value || []).map(val => new MovingNormRoad(val, this));
        }

        addRoad() {
            if (!this._roads) this._roads = [];
            this._roads.push(new MovingNormRoad({}, this));
        }

        removeRoad(index) {
            this._roads.splice(index, 1);
        }

        get submit_data() {
            return {
                company_id: this.company_id,
                coefficient: this._coefficient,
                suburban_salary: this._suburban_salary || 0,
                move_support: this._move_support || 0,
                hotel_support_ticket_1: this._hotel_support_ticket_1 || 0,
                hotel_support_ticket_2: this._hotel_support_ticket_2 || 0,
                hotel_support_no_ticket_1: this._hotel_support_no_ticket_1 || 0,
                hotel_support_no_ticket_2: this._hotel_support_no_ticket_2 || 0,
                fuel_support: this._fuel_support || 0,
                non_contracting_price: this._non_contracting_price || 0,
                t7_support: this._t7_support || 0,
                cn_support: this._cn_support || 0,
                roads: this.roads.map(val => val.submit_data)
            }
        }
    }
</script>
