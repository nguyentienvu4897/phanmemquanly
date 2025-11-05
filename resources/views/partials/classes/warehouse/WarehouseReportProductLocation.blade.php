<script>
    class WarehouseReportProductLocation {
        constructor(product) {
			this.no_set = [];
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
        }

        set companies(value) {
            this._companies = (value || []).map(val => new WarehouseReportProductLocationDetail(val, this));
        }

        get companies() {
            return this._companies || [];
        }

        // set qty_total_c(value) {
        //     this._qty_total_c = value;
        // }

        // get qty_total_c() {
        //     return this._qty_total_c;
        // }
    }
</script>
