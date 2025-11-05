<script>
    class InstallSummaryEmployeeRoad extends BaseChildClass {

        before(form) {
            this.no_set = ['norm_price', 'start_time', 'end_time'];
        }

        after(form) {
            this._start_time = form.start_time;
            this._end_time = form.end_time;
            if (form.manual_input != null) this.manual_input = !!Number(form.manual_input);
            if (form.has_ticket != null) this.has_ticket = !!Number(form.has_ticket);
            if (form.has_back != null) this.has_back = !!Number(form.has_back);
        }

        get manual_input() {
            return this._manual_input;
        }

        set manual_input(value) {
            this._manual_input = !!value;
        }

        get ticket_price() {
            return this._ticket_price || 0;
        }

        set ticket_price(value) {
            this._ticket_price = Number(value);
        }

        get norm_price() {
            if (this.manual_input) return 0;
            if (!this.has_ticket) return Math.round(this.ticket_price * 0.7);
            return this.ticket_price;
        }

        get hour() {
            return this._hour || 0;
        }

        set hour(value) {
            this._hour = Number(value);
        }

        get norm_hour() {
            if (this.manual_input) return 0;
            return this.hour;
        }

        get has_ticket() {
            return this._has_ticket;
        }

        set has_ticket(value) {
            this._has_ticket = !!Number(value);
        }

        get has_back() {
            return this._has_back;
        }

        set has_back(value) {
            this._has_back = !!Number(value);
        }

		get qty() {
			return this.has_back ? 2 : 1;
		}

        get start_time() {
            return dateGetter(this._start_time, 'YYYY-MM-DD HH:mm', "HH:mm DD/MM/YYYY");
        }

        set start_time(value) {
            this._start_time = dateSetter(value, "HH:mm DD/MM/YYYY", 'YYYY-MM-DD HH:mm');
        }

        get end_time() {
            return dateGetter(this._end_time, 'YYYY-MM-DD HH:mm', "HH:mm DD/MM/YYYY");
        }

        set end_time(value) {
            this._end_time = dateSetter(value, "HH:mm DD/MM/YYYY", 'YYYY-MM-DD HH:mm');
        }

        get real_price() {
			if (!this.has_ticket) return this.norm_price.toLocaleString('en');
            return this._real_price ? this._real_price.toLocaleString('en') : 0;
        }

        set real_price(value) {
            this._real_price = parseNumberString(value);
        }

		get calculated_real_price() {
			return parseNumberString(this.real_price);
		}

		get total_price() {
			return this.calculated_real_price * this.qty;
		}

        get submit_data() {
            return {
                manual_input: this.manual_input,
                road_id: this.road_id,
                road_name: this.road_name,
                has_ticket: this.has_ticket,
                has_back: this.has_back,
                transport_type_id: this.transport_type_id,
                start_time: this._start_time,
                end_time: this._end_time,
                real_price: this.calculated_real_price,
                hour: this.hour,
                ticket_price: this.ticket_price,
                note: this.note
            }
        }
    }
</script>
