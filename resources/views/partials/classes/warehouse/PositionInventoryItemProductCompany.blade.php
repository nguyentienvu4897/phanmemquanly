<script>
    class PositionInventoryItemProductCompany {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new PositionInventoryItemProductDetail(val, this));
        }

        get is_result () {
            return this.parent.parent.parent.is_result;
        }

        get rowspan () {
            return this.details.length + (this.is_result ? (this.details.reduce((acc, cur) => {
                return acc + cur.rowspan;
            }, 0)) : 0);
        }

        get submit_data() {
            return {
                company_id: this.company_id,
                company_code: this.company_code,
                qty: this.qty || 0,
                details: this.details.map(val => val.submit_data)
            }
        }

    }
</script>
