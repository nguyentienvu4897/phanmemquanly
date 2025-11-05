<script>
    class BorrowExportProduct {
        constructor(obj, parent) {
			this.no_set = [];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get product() {
            return this.parent.type == 1 ? this.contract_product : this.contract_promotion;
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new BorrowExportProductDetail(val, this));
        }

        get unit_coefficient() {
            return this._unit_coefficient || 1;
        }

        set unit_coefficient(value) {
            this._unit_coefficient = Number(value);
        }

        get borrow_export_qty() {
            return this.details.reduce((acc, cur) => acc + (cur.qty || 0), 0);
        }

        get is_valid() {
            return !this.details.find(val => !val.is_valid);
        }

        get can_export() {
            return this.details.length;
        }

        get rowspan() {
            return this.details.length + 1;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                details: this.details.map(val => val.submit_data)
            };
        }
    }
</script>
