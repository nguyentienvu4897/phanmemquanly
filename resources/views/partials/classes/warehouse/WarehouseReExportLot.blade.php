<script>
    class WarehouseReExportLot {
        constructor(object, parent) {
			this.no_set = ['qty'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this.details = object.details || [{qty: this.request_qty}];
            }
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new WarehouseReExportLotDetail(val, this));
        }

        get qty() {
            return this.details.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
        }

        get rowspan() {
            return this.details.length + 2;
        }

        get rowspan_show() {
            return this.details.length + 1;
        }

        get submit_data() {
            return {
            }
        }
    }
</script>
