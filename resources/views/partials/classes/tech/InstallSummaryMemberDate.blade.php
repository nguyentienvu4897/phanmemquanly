<script>
    class InstallSummaryMemberDate extends BaseChildClass {

        before(form) {
            this.no_set = ['day'];
            this.values = TIMEKEEPING_VALUES;
        }

        after(form) {
            this._day = form.day;
        }

        get day() {
            return dateGetter(this._day);
        }

        set day(value) {
            this._day = dateSetter(value);
        }

        get day_of_week() {
            return new Date(this._day).getDay();
        }

        get day_of_week_str() {
            if (!this._day) return '';
            return DAYS[this.day_of_week];
        }

        get work_day() {
            if (this.mode == 'show') return this._work_day;
            switch(this.value) {
                case 'X': return 1;
                case 'N/2': return 0.5;
                case 'N': return 0;
                default: return 0;
            }
        }

        set work_day(value) {
            this._work_day = Number(value);
        }

        get submit_data() {
            return {
                day: this._day,
                value: this.value,
                work_day: this.work_day
            }
        }
    }
</script>
