@include('partials.classes.reports.DetailTransportByDriverReport')
<script>
    class TransportByDriverReport {
        constructor(details) {
			this.no_set = [];
            if (details) {
                for (let key in details) {
                    if (!this.no_set.includes(key)) this[key] = details[key];
                }
            }
        }

        set work_CLX(value) {
           this._work_CLX = value;
        }

        get work_CLX() {
            return this._work_CLX > 0 ? roundNumber(this._work_CLX).toLocaleString('en') : '-'
        }

        set work_XXE(value) {
           this._work_XXE = value;
        }

        get work_XXE() {
            return this._work_XXE > 0 ? roundNumber(this._work_XXE).toLocaleString('en') : '-'
        }

        set work_CPK(value) {
           this._work_CPK = value;
        }

        get work_CPK() {
            return this._work_CPK > 0 ? roundNumber(this._work_CPK).toLocaleString('en') : '-'
        }

        set work_VCD(value) {
           this._work_VCD = value;
        }

        get work_VCD() {
            return this._work_VCD > 0 ? roundNumber(this._work_VCD).toLocaleString('en') : '-'
        }

        set work_CTP(value) {
            this._work_CTP = value;
        }

        get work_CTP() {
            return this._work_CTP > 0 ? roundNumber(this._work_CTP).toLocaleString('en') : '-'
        }

        get total_work() {
            let total = parseInt(this._work_VCD) + parseInt(this._work_CPK) + parseInt(this._work_XXE) + parseInt(this._work_CLX);
            return total > 0 ? roundNumber(total).toLocaleString('en') : '-';
        }

        set diff_km(value) {
           this._diff_km = value;
        }

        get diff_km() {
            return this._diff_km != 0 ? roundDown(Number(this._diff_km), 0) : '-'
        }

        set diff_per_km(value) {
           this._diff_per_km = value;
        }

        get diff_per_km() {
            return this._diff_per_km != 0 ? roundDown(Number(this._diff_per_km), 2) : '-'
        }

        get sub() {
            return this._sub || [];
        }

        set sub(value) {
            this._sub = (value || []).map(val => new DetailTransportByDriverReport(val, this));
        }

    }
</script>
