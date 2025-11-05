@include('partials.classes.reports.DetailTransportByStaffReport')
<script>
    class TransportByStaffReport {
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

        get sub() {
            return this._sub || [];
        }

        set sub(value) {
            this._sub = (value || []).map(val => new DetailTransportByStaffReport(val, this));
        }

    }
</script>
