<script>
    class FirmContractCost extends BaseChildClass {

        before(form) {
            this.no_set = ['vat_cost', 'value', 'value_before_vat', 'value_after_discount', 'value_after_vat'];
            this.number = ['price', 'value_extra', 'value_discount', 'discount_percent', 'allocated_price'];
            this.decimal = ['vat_percent'];
            this.active_tab = 0;
        }

        after(form) {
            if(this.parent?.isPrincipleContract) {
                this.allocated_price = this._allocated_price || this._price;
            }
        }

        get value_after_extra() {
            if(this.parent?.isPrincipleContract || this.parent?.isPrincipleOrder) {
                return (this._allocated_price || 0);
            } else {
                return (this._price || 0)  + (this._value_extra || 0);
            }
        }

        get value_before_vat() {
            return  this.value_after_extra - (this._value_discount || 0);
        }

        get vat_cost() {
            return Math.floor(this._vat_percent * this.value_before_vat / 100);
        }

        get value_after_vat() {
            return this.value_before_vat  + this.vat_cost;
        }

        get submit_data() {
            return {
                firm_quotation_cost_id: this.firm_quotation_cost_id,
                cost_id: this.cost_id,
                value_extra: this._value_extra,
                value_discount: this._value_discount,
                allocated_price: this._allocated_price || 0,
                price: this._price,
                vat_percent: this._vat_percent || 0
            }
        }
    }
</script>
