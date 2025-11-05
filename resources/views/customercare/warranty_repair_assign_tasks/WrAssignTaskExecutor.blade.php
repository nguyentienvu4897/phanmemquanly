<script>
    class WrAssignTaskExecutor extends BaseChildClass {
        before(form) {
            this.no_set = [];
            this.rate_effort = 0;
        }

        after(form) {

        }

        get rate_effort() {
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
                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,
                rate_effort: this._rate_effort || 0,
                bill_deliverying: this.bill_deliverying || 0,
                bill_do_first: this.bill_do_first
            }
        }
    }
</script>
