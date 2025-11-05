<script>
    class PaymentProfile extends BaseClass {
        before(form) {
            this.no_set = ['total_word_stand'];
            this.roads_default = @json(\App\Model\Common\Road::getForSelect());
            this.transportTypes = @json(\App\Model\Common\TransportType::getForSelect());
            this.licensePlates = @json(\App\Model\Common\LicensePlate::getForSelectTanPhat());
        }

        after(form) {
            this._from_time = form.from_time ? moment(form.from_time, "YYYY-MM-DD HH:mm").format("YYYY-MM-DD HH::mm") : null;
            this._to_time = form.to_time ? moment(form.to_time, "YYYY-MM-DD HH:mm").format("YYYY-MM-DD HH::mm") : null;
            this._time_to_go = form.time_to_go ? moment(form.time_to_go, "YYYY-MM-DD HH:mm").format("YYYY-MM-DD HH::mm") : null;
            this._start_at = form.start_at ? moment(form.start_at, "HH:mm").format("HH:mm") : null;
            this._end_at = form.end_at ? moment(form.end_at, "HH:mm").format("HH:mm") : null;
            this._places = form.places ? form.places : []

        }

        get places() {
            return this._places || []
        }

        set places(value)  {
            this._places = (value || [])
        }

        get toll_cost() {
            return this._toll_cost ? this._toll_cost.toLocaleString('en') : '';
        }

        set toll_cost(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._toll_cost = value;
        }

        get business_regulation_cost() {
            return this._business_regulation_cost ? this._business_regulation_cost.toLocaleString('en') : 0;
        }

        set business_regulation_cost(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._business_regulation_cost = value;
        }

        set cost_regulation_stay(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._cost_regulation_stay = value;
        }

        get cost_regulation_stay() {
            return this._cost_regulation_stay ? this._cost_regulation_stay.toLocaleString('en') : 0;
        }

        set cost_stay(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._cost_stay = value;
        }

        get cost_stay() {
            return this._cost_stay ? this._cost_stay.toLocaleString('en') : 0;
        }

        set approved_cost_stay(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._approved_cost_stay = value;
        }

        get approved_cost_stay() {
            return this._approved_cost_stay ? this._approved_cost_stay.toLocaleString('en') : 0;
        }

        get business_cost() {
            return this._business_cost ? this._business_cost.toLocaleString('en') : 0;
        }

        set business_cost(value) {
            // if(this.business_type == 1) value = this.total_coefficient_satisfy
            value = roundNumber(parseNumberString(value), 2);
            this._business_cost = value;
        }

        get approved_business_cost() {
            return this._approved_business_cost ? this._approved_business_cost.toLocaleString('en') : 0;
        }

        set approved_business_cost(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._approved_business_cost = value;
        }

        get toll_cost_documents() {
            return (this.toll_cost_attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get file_cost_stay_name() {
            if (this._file_cost_stay_name) return this._file_cost_stay_name;
            if (!this.cost_stay_attachments) return '';
            return 'File';
        }

        get file_name() {
            if (this._file_name) return this._file_name;
            if (!this.attachment) return '';
            return 'File';
        }

        get time_to_go () {
            if (!this._time_to_go) return null;
            return moment(this._time_to_go, "YYYY-MM-DD HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set time_to_go (value) {
            if (!value) return this._time_to_go = null;
            this._time_to_go = moment(value, "HH:mm DD/MM/YYYY").format("YYYY-MM-DD HH:mm");
        }


        get timekeeping_begin_day () {
            return this._timekeeping_begin_day;
        }

        set timekeeping_begin_day (value) {
            if (!value) return this._timekeeping_begin_day = null;
            this._timekeeping_begin_day = moment(value, "HH:mm").format("HH:mm:ss");
        }

        set end_at (value) {
            if (!value) return this._end_at = null;
            this._end_at = moment(value, "HH:mm").format("HH:mm");
        }

        get end_at () {
            if (!this._end_at) return null;
            return moment(this._end_at, "HH:mm").format("HH:mm");
        }

        set start_at (value) {
            if (!value) return this._start_at = null;
            this._start_at = moment(value, "HH:mm").format("HH:mm");
        }

        get start_at () {
            if (!this._start_at) return null;
            return moment(this._start_at, "HH:mm").format("HH:mm");
        }

        get from_time () {
            if (!this._from_time) return null;
            return moment(this._from_time, "YYYY-MM-DD HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set from_time (value) {
            if (!value) return this._from_time = null;
            this._from_time = moment(value, "HH:mm DD/MM/YYYY").format("YYYY-MM-DD HH:mm");
        }

        get to_time() {
            if (!this._to_time) return null;
            return moment(this._to_time, "YYYY-MM-DD HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set to_time(value) {
            if (!value) return this._to_time = null;
            this._to_time = moment(value, "HH:mm DD/MM/YYYY").format("YYYY-MM-DD HH:mm");
        }

        get employees() {
            return this._employees || [];
        }

        set employees(value) {
            this._employees = (value || []).map(val => new PaymentProfileEmployee(val, this));
        }

        get assign_business_tasks() {
            return this._assign_business_tasks || [];
        }

        set assign_business_tasks(value) {
            this._assign_business_tasks = (value || []).map(val => new PaymentProfileTask(val, this));
        }

        get assign_business_job_requests() {
            return this._assign_business_job_requests || [];
        }

        set assign_business_job_requests(value) {
            this._assign_business_job_requests = (value || []).map(val => new PaymentProfileJobRequest(val, this));
        }

        get other_costs() {
            return this._other_costs || [];
        }

        set other_costs(value) {
            this._other_costs = (value || []).map(val => new PaymentProfileOtherCost(val, this));
        }


        get total_cost_trip() {
            return this._total_cost_trip ? this._total_cost_trip.toLocaleString('en') : 0;
        }

        set total_cost_trip(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._total_cost_trip = value;
        }

        get total_cost_business() {
            return this._total_cost_business ? this._total_cost_business.toLocaleString('en') : 0;
        }

        set total_cost_business(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._total_cost_business = value;
        }

        get total_cost_stay() {
            return this._total_cost_stay ? this._total_cost_stay.toLocaleString('en') : 0;
        }

        set total_cost_stay(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._total_cost_stay = value;
        }

        get total_cost_other() {
            return this._total_cost_other ? this._total_cost_other.toLocaleString('en') : 0;
        }

        set total_cost_other(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._total_cost_other = value;
        }

        get reality_total_cost_trip() {
            return this._reality_total_cost_trip ? this._reality_total_cost_trip.toLocaleString('en') : 0;
        }

        set reality_total_cost_trip(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._reality_total_cost_trip = value;
        }

        get approved_total_cost_trip() {
            return this._approved_total_cost_trip ? this._approved_total_cost_trip.toLocaleString('en') : 0;
        }

        set approved_total_cost_trip(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._approved_total_cost_trip = value;
        }

        get reality_total_cost_business() {
            return this._reality_total_cost_business ? this._reality_total_cost_business.toLocaleString('en') : 0;
        }

        set reality_total_cost_business(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._reality_total_cost_business = value;
        }

        get approved_total_cost_business() {
            return this._approved_total_cost_business ? this._approved_total_cost_business.toLocaleString('en') : 0;
        }

        set approved_total_cost_business(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._approved_total_cost_business = value;
        }

        get reality_total_cost_stay() {
            return this._reality_total_cost_stay ? this._reality_total_cost_stay.toLocaleString('en') : 0;
        }

        set reality_total_cost_stay(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._reality_total_cost_stay = value;
        }

        get approved_total_cost_stay() {
            return this._approved_total_cost_stay ? this._approved_total_cost_stay.toLocaleString('en') : 0;
        }

        set approved_total_cost_stay(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._approved_total_cost_stay = value;
        }

        get reality_total_cost_other() {
            return this._reality_total_cost_other ? this._reality_total_cost_other.toLocaleString('en') : 0;
        }

        set reality_total_cost_other(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._reality_total_cost_other = value;
        }

        get approved_total_cost_other() {
            return this._approved_total_cost_other ? this._approved_total_cost_other.toLocaleString('en') : 0;
        }

        set approved_total_cost_other(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._approved_total_cost_other = value;
        }

        addOtherCost = () => {
            this._other_costs.push(new PaymentProfileOtherCost({}, this))
        }

        removeOtherCost = (index) => {
            this._other_costs.splice(index, 1);
        }

        removeEmployee = (index) => {
            this._employees.splice(index, 1);
        }

        get is_contractor() {
            return this._is_contractor;
        }

        set is_contractor(value) {
            this._is_contractor = !!value;
        }

        get full_timekeeper() {
            return this._full_timekeeper;
        }

        set full_timekeeper(value) {
            this._full_timekeeper = !!value;
        }

        get fixed_position() {
            return this._fixed_position;
        }

        set fixed_position(value) {
            this._fixed_position = !!value;
        }

        get has_time_check_in() {
            return this._has_time_check_in;
        }

        set has_time_check_in(value) {
            this._has_time_check_in = !!value;
        }

        get has_time_check_out() {
            return this._has_time_check_out;
        }

        set has_time_check_out(value) {
            this._has_time_check_out = !!value;
        }

        get has_invoice_stay() {
            return this._has_invoice_stay;
        }

        set has_invoice_stay(value) {
            this._has_invoice_stay = !!value;
        }

        get sum_price_fuel() {
            return this.employees.reduce((acc, cur) => {
                return acc + cur.sum_price_fuel;
            }, 0);
        }

        get sum_total_price_fuel() {
            return this.employees.reduce((acc, cur) => {
                return acc + cur.sum_total_price_fuel;
            }, 0);
        }

        get sum_approved_total_price_fuel() {
            return this.employees.reduce((acc, cur) => {
                return acc + cur.sum_approved_total_price_fuel;
            }, 0);
        }

        get sum_ticket_price() {
            return this.employees.reduce((acc, cur) => {
                return acc + cur.sum_ticket_price;
            }, 0);
        }

        get sum_reality_ticket_price() {
            return this.employees.reduce((acc, cur) => {
                return acc + cur.sum_reality_ticket_price;
            }, 0);
        }

        get sum_approved_ticket_price() {
            return this.employees.reduce((acc, cur) => {
                return acc + cur.sum_approved_ticket_price;
            }, 0);
        }

        get sum_cost_trip() {
            return this.employees.reduce((acc, cur) => {
                return acc + cur.sum_cost_trip;
            }, 0);
        }

        addPlace(item) {
            this._places.push(item)
        }

        removePlace(index) {
            this._places.splice(index, 1)
        }

        get total_word_stand() {
            return this.assign_business_tasks.reduce((acc, cur) => {
                return acc + (cur.wr_assign_task.sum_amount_rate_effort);
            }, 0);
        }

        get total_word_stand_maximum() {
            return this.assign_business_tasks.reduce((acc, cur) => {
                return acc + (cur.wr_assign_task.sum_amount_rate_effort * Number(cur.word_stand));
            }, 0);
        }

        get total_coefficient_reality() {
            return this.assign_business_tasks.reduce((acc, cur) => {
                return acc + (cur.coefficient_reality);
            }, 0);
        }

        //
        get total_coefficient_reality_employee() {
            return this.employees.reduce((acc, cur) => {
                return acc + (Number(cur.coefficient_reality || 0));
            }, 0);
        }

        get total_work_settlement_employee() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.work_settlement);
            }, 0);
        }

        get total_work_arrears_employee() {
            return this.employees.reduce((acc, cur) => {
                return acc + (cur.work_arrears);
            }, 0);
        }
        //

        get total_coefficient_satisfy() {
            for(let i = 0; i < this.assign_business_tasks.length; i++) {
                this.assign_business_tasks[i].coefficient_satisfy = this.assign_business_tasks[i].wr_assign_task.sum_amount_rate_effort
            }
            return this.assign_business_tasks.reduce((acc, cur) => {
                return acc + parseNumberString(cur.coefficient_satisfy);
            }, 0);
        }


        // get total_road_travel_allowance() {
        //     return this.employees.reduce((acc, cur) => {
        //         return acc + cur.details.reduce((acc_, cur_) => {
        //             return acc_ + Number(cur_.road_travel_allowance);
        //         }, 0);
        //     }, 0);
        // }

        get submit_data() {
            return {
                business_type: this.business_type,
                jobassign_type: this.jobassign_type,
                is_contractor: this.is_contractor ? 1 : 0,
                customer_name: this.customer_name,
                customer_code: this.customer_code,
                customer_id: this.customer_id,
                contract_id: this.contract_id,
                contract_code: this.contract_code,
                contract_type: this.contract_type,
                job_note: this.job_note,
                from_time: this._from_time,
                to_time: this._to_time,
                time_to_go: this._time_to_go,
                timekeeping_begin_day: this._timekeeping_begin_day,
                full_timekeeper: this.full_timekeeper ? 1 : 0,
                fixed_position: this.fixed_position ? 1 : 0,
                place: this.place,
                place_lat: this.place_lat,
                place_lng: this.place_lng,
                start_at: this._start_at,
                end_at: this._end_at,
                has_time_check_in: this.has_time_check_in ? 1 : 0,
                has_time_check_out: this.has_time_check_out ? 1 : 0,
                toll_cost: this._toll_cost,
                business_regulation_cost: this._business_regulation_cost,
                business_max_day: this.business_max_day,
                business_cost: this._business_cost,
                approved_business_cost: this._approved_business_cost,
                number_night: this.number_night,
                has_invoice_stay: this.has_invoice_stay ? 1 : 0,
                cost_regulation_stay: this._cost_regulation_stay,
                cost_stay: this._cost_stay,
                approved_cost_stay: this._approved_cost_stay,
                reality_total_cost_trip: this._reality_total_cost_trip,
                approved_total_cost_trip: this._approved_total_cost_trip,
                reality_total_cost_business: this._reality_total_cost_business,
                approved_total_cost_business: this._approved_total_cost_business,
                reality_total_cost_stay: this._reality_total_cost_stay,
                approved_total_cost_stay: this._approved_total_cost_stay,
                reality_total_cost_other: this._reality_total_cost_other,
                approved_total_cost_other: this._approved_total_cost_other,
                total_cost_trip: this._total_cost_trip,
                total_cost_business: this._total_cost_business,
                total_cost_stay: this._total_cost_stay,
                total_cost_other: this._total_cost_other,
                places: this.places,
                employees: this.employees.map(val => val.submit_data),
                assign_business_tasks: this.assign_business_tasks.map(val => val.submit_data),
                assign_business_job_requests: this.assign_business_job_requests.map(val => val.submit_data),
                other_costs: this.other_costs.map(val => val.submit_data),

            }
        }
    }
</script>
