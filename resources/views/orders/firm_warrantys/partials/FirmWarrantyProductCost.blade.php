<script>
    class FirmWarrantyProductCost extends BaseChildClass {
        before (form) {
            this.no_set = [];
        }

        after (form) {
        }

        get amount() {
            return this._amount ? this._amount.toLocaleString('en') : '';
        }

        set amount(value) {
            this._amount = parseNumberString(value);
        }

        get amount_foreign() {
            if (this._amount_foreign_dot) return !isUndefined(this._amount_foreign) ? this._amount_foreign.toLocaleString('en') + this._amount_foreign_dot : '';
            return !isUndefined(this._amount_foreign) ? numberWithCommas(roundNumber(this._amount_foreign, 2)) : 0;
        }

        set amount_foreign(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._amount_foreign_dot = match_dot ? match_dot[0] : null;
            this._amount_foreign = roundNumber(parseNumberString(value), 2);
        }

        get submit_data() {
            return {
                cost_name: this.cost_name,
                english_name: this.english_name,
                amount: this._amount || 0,
                amount_foreign: this._amount_foreign || 0
            }
        }



    }
</script>
