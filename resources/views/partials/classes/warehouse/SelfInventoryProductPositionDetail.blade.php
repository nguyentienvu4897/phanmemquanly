<script>
    class SelfInventoryProductPositionDetail {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this._results) {
                this._results = [new SelfInventoryProductPositionDetailResult({qty: this.qty}, this)];
            }
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        set results (value) {
            this._results = (value || []).map(val => new SelfInventoryProductPositionDetailResult(val, this));
        }

        get results () {
            return this._results || [];
        }

        get rowspan() {
            return this.results.length;
        }


        get submit_data() {
            return {
                id: this.id,
                import_lot_id: this.import_lot_id,
                qty: this._qty,
                company_id: this.company_id,
                results: this.results.map(val => val.submit_data)
            }
        }

        get data_to_get_stock() {
            return {
                import_lot_id: this.import_lot_id,
                unit_id: this.parent.parent.unit_id,
                position_id: this.parent.position_id,
            };
        }

    }
</script>
