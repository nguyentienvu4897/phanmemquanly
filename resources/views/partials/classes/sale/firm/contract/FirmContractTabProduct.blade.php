<script>
    class FirmContractTabProduct extends BaseChildClass {

        before(form) {
            this.no_set = [
                'price_with_extra'
            ];
            this.number = [
                'quantity', 'price', 'price_extra', 'total_cost', 'total_extra_cost', 'allocated_price',
                'in_stock', 'prepick_qty', 'join_qty', 'unit_id'
            ];
        }

        after(form) {
            this.total_extra_cost = (this._price_extra || 0) * this._quantity;
            if(this.parent.parent?.isPrincipleContract || this.parent.parent?.parent?.isPrincipleContract
                || this.parent.parent?.isPrincipleOrder || this.parent.parent?.parent?.isPrincipleOrder) {
                this.allocated_price = this._allocated_price || this._price;
            }

            if (!this.unit_id && this.units && this.units.length) this.unit_id = this.units[0].unit_id;

        }

        get price_with_extra() {
            if(this.parent.parent?.isPrincipleContract || this.parent.parent?.parent?.isPrincipleContract
                || this.parent.parent?.isPrincipleOrder || this.parent.parent?.parent?.isPrincipleOrder) {
                return (this._allocated_price || 0);
            } else {
                return (this._price || 0) + (this._price_extra || 0);
            }
        }

        get diff_price() {
            return Number(this.price_with_extra) - (this._price || 0);
        }

        get total_cost_after_extra () {
            return this._quantity * this.price_with_extra
        }

        onChangeTotalExtraCost()
        {
            this.price_extra = this._total_extra_cost / this._quantity;
        }

        isSameWith(product) {
            return this.product_id && this.product_id == product.product_id && this.unit_id == product.unit_id;
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this._unit_id);
        }

        set unit_coefficient(value) {

        }

        get unit_coefficient() {
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }


        get display_in_stock() {
            return roundDown((this._in_stock || 0) / this.unit_coefficient);
        }

        get display_join_qty() {
            return roundDown((this._join_qty || 0) / this.unit_coefficient);
        }

        get display_prepick_qty() {
            if (!this.parent.customer || !this.parent.customer.id) return 0;
            return roundDown((this._prepick_qty || 0) / this.unit_coefficient);
        }

        get submit_data() {
            return {
                firm_quotation_tab_product_id: this.firm_quotation_tab_product_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                price: this._price || 0,
                price_extra: this._price_extra || 0,
                allocated_price: this._allocated_price || 0,
                quantity: this._quantity || 0
            }
        }
    }
</script>
