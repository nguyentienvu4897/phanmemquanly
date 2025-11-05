@include('partials.classes.reports.DetailTransportByStaffDetailReport')
<script>
    class DetailTransportByStaffReport {
        constructor(details) {
			this.no_set = [];
            if (details) {
                for (let key in details) {
                    if (!this.no_set.includes(key)) this[key] = details[key];
                }
            }
        }

        set total_freight(value) {
           this._total_freight = value;
        }

        get total_freight() {
            return this._total_freight > 0 ? roundNumber(this._total_freight).toLocaleString('en') : '-'
        }

        get detail() {
            return this._detail || [];
        }

        set detail(value) {
            this._detail = (value || []).map(val => new DetailTransportByStaffDetailReport(val, this));
        }
    }
</script>
