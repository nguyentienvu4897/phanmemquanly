<script>
    class PositionInventoryItemProductDetail {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this._results || this._results.length == 0) {
                this._results = [new PositionInventoryItemProductDetailResult({qty: this.qty}, this)];
            }
        }

        set results (value) {
            this._results = (value || []).map(val => new PositionInventoryItemProductDetailResult(val, this));
        }

        get results () {
            return this._results || [];
        }

        get rowspan () {
            return this.results.length;
        }

        get submit_data() {
            return {
                import_lot_id: this.import_lot_id,
                qty: this.qty || 0,
                results: this.results.map(val => val.submit_data)
            }
        }


    }
</script>
