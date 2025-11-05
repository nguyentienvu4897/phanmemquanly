
<script>
    class AssignBusiness extends BaseClassWithFile {
        before(form) {
            this.no_set = [];
            this.roads = @json(\App\Model\Common\Road::getForSelect());
            this.transportTypes = @json(\App\Model\Common\TransportType::getForSelect());
            this.licensePlates = @json(\App\Model\Common\LicensePlate::getForSelect());
        }

        after(form) {
        }

        get time_to_go () {
            if (!this._time_to_go) return null;
            return moment(this._time_to_go, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm");
        }

        set time_to_go (value) {
            if (!value) return this._time_to_go = null;
            this._time_to_go = value;
        }

        get timekeeping_begin_day () {
            return this._timekeeping_begin_day;
        }

        set timekeeping_begin_day (value) {
            if (!value) return this._timekeeping_begin_day = null;
            this._timekeeping_begin_day = moment(value, "HH:mm").format("HH:mm:ss");
        }

        get start_at () {
            return this._start_at;
        }

        set start_at (value) {
            if (!value) return this._start_at = null;
            this._start_at = moment(value, "HH:mm").format("HH:mm:ss");
        }

        get end_at () {
            return this._end_at;
        }

        set end_at (value) {
            if (!value) return this._end_at = null;
            this._end_at = moment(value, "HH:mm").format("HH:mm:ss");
        }

        get from_time() {
            if (!this._from_time) return moment().format("DD/MM/YYYY");
            return moment(this._from_time, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm");
        }

        set from_time(value) {
            if (!value) return this._from_time = null;
            this._from_time = value;
        }

        get to_time() {
            if (!this._to_time) return moment().format("DD/MM/YYYY");
            return moment(this._to_time, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm");
        }

        set to_time(value) {
            if (!value) return this._to_time = null;
            this._to_time = value;
        }
    }

</script>
