<script>
    class EffectiveByDriverReport {
        constructor(details) {
			this.no_set = [];
            if (details) {
                for (let key in details) {
                    if (!this.no_set.includes(key)) this[key] = details[key];
                }
            }
        }

        set updated_at(value) {
            this._updated_at = value;
        }

        get updated_at() {
            if (!this._updated_at) return '';
            return moment(this._updated_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        get total_work() {
            let total = parseInt(this._work_VCD) + parseInt(this._work_CPK) + parseInt(this._work_XXE) + parseInt(this._work_CLX);
            return total > 0 ? roundNumber(total).toLocaleString('en') : '-';
        }

        set diff_km(value) {
           this._diff_km = value;
        }

        get diff_km() {
            return this._diff_km != 0 ? roundDown(Number(this._diff_km), 0).toLocaleString('en') : '-'
        }

        set diff_per_km(value) {
           this._diff_per_km = value;
        }

        get diff_per_km() {
            return this._diff_per_km != 0 ? roundDown(Number(this._diff_per_km), 2).toLocaleString('en') : '-'
        }

        set cost_need_allocation(value) {
           this._cost_need_allocation = value;
        }

        get cost_need_allocation() {
            return this._cost_need_allocation != 0 ? roundDown(Number(this._cost_need_allocation), 2).toLocaleString('en'): '-'
        }

        set total_transport(value) {
           this._total_transport = value;
        }

        get total_transport() {
            return this._total_transport != 0 ? roundDown(Number(this._total_transport), 2).toLocaleString('en') : '-'
        }

        get gross_profit() {
            return roundNumber(Number(this._cost_need_allocation) - Number(this._total_transport), 2).toLocaleString('en');
        }
    }
</script>
