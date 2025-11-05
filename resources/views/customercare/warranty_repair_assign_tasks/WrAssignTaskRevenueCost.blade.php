<script>
    class WrAssignTaskRevenueCost extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {}

        set cost_id(value) {
            this._cost_id = value;
        }

        get cost_id() {
            return this._cost_id;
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
                cost_id: this.cost_id,
                cost_name: this.cost_name,
                rate_effort: this.rate_effort,
            }
        }
    }
</script>
