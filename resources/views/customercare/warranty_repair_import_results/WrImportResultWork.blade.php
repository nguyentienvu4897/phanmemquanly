<script>
    class WrImportResultWork extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
            this.is_completed = !!this.is_completed;
            if (!this.work_name) this.new = true;
            if (!this.work_name) this.is_completed = true;
        }

        get rate_effort() {
            if (!this.is_completed) return 0;
            if (this.rate_effort_dot) return !isUndefined(this._rate_effort) ? this._rate_effort.toLocaleString('en') + this.rate_effort_dot : 0;
            return !isUndefined(this._rate_effort) ? this._rate_effort.toLocaleString('en') : 0;
        }

        set rate_effort(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.rate_effort_dot = match_dot ? match_dot[0] : null;
            this._rate_effort = roundNumber(parseNumberString(value), 2);
        }


        get submit_data() {
            return {
                work_name: this.work_name,
                rate_effort: this._rate_effort,
                note: this.note,
                is_completed: this.is_completed ? 1 : 0
            }
        }
    }
</script>
