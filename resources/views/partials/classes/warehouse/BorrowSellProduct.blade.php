<script>
    class BorrowSellProduct {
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
            this._details = (value || []).map(val => new BorrowSellProductDetail(val, this));
        }

        get unit_coefficient() {
            return this._unit_coefficient || 1;
        }

        set unit_coefficient(value) {
            this._unit_coefficient = Number(value);
        }

        get exported_qty() {
            if (this.parent.tabs.length) {
                let tab_products = this.parent.tab_products || []
                let products = tab_products.filter(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
                return products.reduce((accumulator, value) => {
                    return accumulator + Number(value.exported_qty || 0);
                }, 0);
            }
            return Number(this.product.exported_qty);

        }

        get borrow_sell_qty() {
            return this.details.reduce((acc, cur) => acc + Number(cur.qty || 0), 0);
        }

        get is_valid() {
            let quantity = this.parent.tabs.length ? this.contract_qty : this.product.quantity
            if (Number(quantity) - Number(this.exported_qty) < Number(this.borrow_sell_qty)) return false;
            return !this.details.find(val => !val.is_valid);
        }

        get can_sell() {
            return this.details.length;
        }

        get rowspan() {
            return this.details.length + 1;
        }

        get total_amount_allocated() {
            return this.borrow_sell_qty * (this.product.allocated_price || 0);
        }

        get price_after_extra() {
            return Number(this.extra_price || 0) + Number(this.price || 0);
        }

        get discount_price () {
            return Number(this.price_after_extra || 0) - Number(this.allocated_price || 0) - Number(this.rebate_price || 0);
        }

        get total_amount_after_extra () {
            return this.price_after_extra * this.borrow_sell_qty;
        }

        get submit_data() {
            return {
                contract_promotion_id: this.contract_promotion_id,
                objectable_id: this.objectable_id,
                objectable_type: this.objectable_type,
                product_id: this.product_id,
                unit_id: this.unit_id,
                details: this.details.map(val => val.submit_data),
                allocated_price: this.product.allocated_price,
                price: this.price,
                extra_price: this.extra_price,
                rebate_price: this.rebate_price
            };
        }
    }
</script>
