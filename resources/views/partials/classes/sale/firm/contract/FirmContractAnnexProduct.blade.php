<script>
    class FirmContractAnnexProduct extends BaseChildClass {

        before(form) {
            this.no_set = ['total_cost_with_extra', 'total_cost'];
            // this.number = ['quantity'];
        }

        after(form) {}

        get total_cost() {
            if (this.parent.isPrincipleOrder) {
                return this._quantity * Number(this.allocated_price);
            } else {
                return this._quantity * Number(this.price);
            }
        }

        get total_extra() {
            return this._quantity * Number(this.price_extra);
        }

        get quantity() {
            if (this._quantity_dot) return !isUndefined(this._quantity) ? this._quantity.toLocaleString('en') + this._quantity_dot : '';
            return !isUndefined(this._quantity) ? numberWithCommas(roundNumber(this._quantity, 2)) : '';
        }


        set quantity(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._quantity_dot = match_dot ? match_dot[0] : null;
            this._quantity = roundNumber(parseNumberString(value), 2);
        }


        get total_cost_with_extra() {
            return this._quantity * this.price_with_extra;
        }

        get submit_data() {
            return {
                root_firm_contract_tab_id: this.root_firm_contract_tab_id,
                group_name: this.group_name,
				product_id: this.product_id,
                contract_quantity: this.contract_quantity,
                quantity: this._quantity,
				note: this.note
            }
        }
    }
</script>
