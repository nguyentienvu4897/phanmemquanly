<script>
    class BorrowSellRequestProduct {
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
            this._details = (value || []).map(val => new BorrowSellRequestProductDetail(val, this));
        }

        get price() {
            return this.parent.type == 2 ? 0 : (this._price || 0);
        }

        set price(value) {
            this._price = Number(value);
        }

        get price_after_extra() {
            return Number(this.extra_price || 0) + this.price;
        }

        get discount_price () {
            return Math.round(Number(this.price_after_extra || 0) - Number(this.allocated_price || 0) - Number(this.rebate_price || 0));
        }

        get unit_coefficient() {
            return this._unit_coefficient || 1;
        }

        set unit_coefficient(value) {
            this._unit_coefficient = Number(value);
        }

        isConflictWith(product) {
            return false;
            // return this.product_id == product.product_id && this.unit_id != product.unit_id;
        }

        get borrow_sell_qty() {
            return this.details.reduce((acc, cur) => acc + (Number(cur.qty) || 0), 0);
        }

        get total_amount_allocated () {
            return this.allocated_price * this.borrow_sell_qty;
        }

        get total_amount_after_extra () {
            return this.price_after_extra * this.borrow_sell_qty;
        }

        get is_valid() {
            if ((Number(this.quantity) - Number(this.exported_qty)) < Number(this.borrow_sell_qty)) return false;
            return !this.details.find(val => !val.is_valid);
        }

        get can_sell() {
            return this.details.length;
        }

        get rowspan() {
            return this.details.length + 1;
        }

        get total_amount() {
            return this.price * this.borrow_sell_qty;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                details: this.details.map(val => val.submit_data),
                price: this._price,
                net_price: this.net_price,
                extra_price: this.extra_price,
                allocated_price: this.allocated_price,
                rebate_price: this.rebate_price || 0,
                wr_service_contract_item_id: this.wr_service_contract_item_id
            };
        }
    }
</script>
