<script>
    class FirmContractGroupProduct extends BaseChildClass {

        before(form) {
            this.no_set = ['price_extra', 'price_with_extra'];
            this.number = ['price', 'total_cost', 'allocated_price'];
        }

        after(form) {}

        get quantity() {
            if (this.parent.parent.isPrincipleOrder && this.parent.parent !== 'show') {
                return this.tab_products.reduce((acc, cur) => {
                    return acc + (cur._quantity || 0);
                }, 0);
            } else {
                return this._quantity
            }
        }

        set quantity(value) {
            this._quantity = Number(value || 0)
        }

        get price_extra ()
        {
            let value = 0;
            this.parent.tabs.forEach(tab => {
                tab.products.forEach(p => {
                    if (p.isSameWith(this)) {
                        value = p._price_extra || 0;
                        return value;
                    }
                })
            })
            return value
        }

        get price_with_extra() {
            return (this._price || 0) + (this.price_extra || 0);
        }

        get total_cost_after_extra () {
            return this._quantity * this.price_with_extra
        }

        get submit_data() {
            return {
                firm_quotation_group_product_id: this.firm_quotation_group_product_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                price_extra: this.price_extra,
                quantity: this.quantity,
                price: this._price || 0,
                allocated_price: this._allocated_price || 0,
            }
        }
    }
</script>
