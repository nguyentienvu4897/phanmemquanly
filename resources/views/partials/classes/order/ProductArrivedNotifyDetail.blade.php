<script>
    class ProductArrivedNotifyDetail {
        constructor(item, parent = null) {
        	this.no_set = ['expected_time'];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
                if (item.expected_time) this._expected_time = item.expected_time;
                if (this.parent.mode == 'show') this.arrived = true;
            }
        }

        get supplier_price() {
            return this._supplier_price ? this._supplier_price.toLocaleString('en') : '';
        }

        set supplier_price(value) {
            this._supplier_price = parseNumberString(value);
        }

        get arrived_qty() {
            return this._arrived_qty;
        }

        set arrived_qty(value) {
            this._arrived_qty = Number(value);
        }

        get expected_time() {
            if (!this._expected_time) return null;
            return moment(this._expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_time(value) {
            if (!value) return this._expected_time = null;
            this._expected_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
            if (this.index == 0 && this.parent) {
                for (let i = 1; i < this.parent.products.length; i++) {
                    let product = this.parent.products[i];
                    if (!product.expected_time) product.expected_time = value;
                }
            }
        }

        get total_amount() {
            return Number(this._supplier_price || 0) * Number(this.arrived_qty);
        }

        get submit_data() {
            return {
                arrived: this.arrived,
                product_id: this.product_id,
                unit_id: this.unit_id,
                arrived_qty: this._arrived_qty,
                expected_time: this._expected_time,
                note: this.note,
            }
        }
    }
</script>
