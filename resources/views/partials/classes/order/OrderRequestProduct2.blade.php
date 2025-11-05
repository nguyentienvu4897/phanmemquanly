<script>
    class OrderRequestProduct2 {
        constructor(product, parent) {
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    this[key] = product[key];
                }
                if (!this.unit_id) this.unit_id = this.units[0].unit_id;
            }
        }

        addCustomer() {
            if (!this.customers) this.customers = [];
            this.customers.push(new OrderRequestProductDetail2({}, this));
        }

        set customers(value) {
            this._customers = (value || []).map(val => new OrderRequestProductDetail2(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        get sum_qty() {
            // if (!this.customers || !this.customers.length) return 0;
            return this.customers.reduce((acc, cur) => {
                return acc + (cur.adjusted_qty || 0);
            }, 0) + (this.order_company_qty || 0);
        }

        get in_stock() {
            return this._in_stock;
        }

        set in_stock(value) {
            this._in_stock = Number(value);
        }

        get in_warehouse() {
            return this._in_warehouse;
        }

        set in_warehouse(value) {
            this._in_warehouse = Number(value);
        }

        get min_buy_qty() {
            return this._min_buy_qty;
        }

        set min_buy_qty(value) {
            this._min_buy_qty = Number(value || 0);
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get unit_coefficient() {
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }

        get display_in_stock() {
            return roundDown((this.in_stock || 0) / this.unit_coefficient);
        }

        get display_in_warehouse() {
            return roundDown((this.in_warehouse || 0) / this.unit_coefficient);
        }

        get display_min_buy_qty() {
            return roundDown((this.min_buy_qty || 0) / this.unit_coefficient);
        }

        set price(value) {
            this._price = Number(value);
        }

        get price() {
            if (this.parent.mode == 'show') return this._price;
            if (!this.unit || !this.unit.prices) return 0;
            let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
            return (price_type.price || 0);
        }

        get rowspan() {
            return (this.customers.length + 1) + (this.order_company_qty > 0 ? 1 : 0);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                price: this.price,
                note: this.note,
                details: this.customers.map(val => val.submit_data)
            }
        }

        get approve_submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                comment: this.comment
            }
        }

        removeCustomer(index) {
            this.customers.splice(index, 1);
        }
    }
</script>
