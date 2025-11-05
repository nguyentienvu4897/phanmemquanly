<script>
    class DetailTransportByStaffDetailReport {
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

        set updated_at(value) {
            this._updated_at = value;
        }

        get updated_at() {
            if (!this._updated_at) return '';
            return moment(this._updated_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }
    }
</script>
