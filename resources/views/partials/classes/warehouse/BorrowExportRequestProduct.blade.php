<script>
    class BorrowExportRequestProduct {
        constructor(obj, parent) {
			this.no_set = ['total_amount'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new BorrowExportRequestProductDetail(val, this));
        }

        get unit_coefficient() {
            if (this.parent.mode == 'show') return this._unit_coefficient || 1;
            return this.unit ? this.unit.unit_coefficient : 1;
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

        get total_amount() {
            return this.price * this.borrow_export_qty;
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        set unit(value) {
            this._unit = value;
        }

        get price() {
            if (this.parent.mode == 'show') return this._price;
            else {
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
                return (price_type.price || 0);
            }
        }

        set price(value) {
            this._price = Number(value);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                price: this.price,
                details: this.details.map(val => val.submit_data)
            };
        }
    }
</script>
