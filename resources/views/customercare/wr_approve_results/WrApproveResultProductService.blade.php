<script>
    class WrApproveResultProductService extends WrAssignTaskProductService {

        after (form) {
            super.after(form);
            this.is_completed = !!this.is_completed;
            if(this.parent.parent.status == 4) this.approve_price = this._payed_price || 0;
            this._payed_price = this.outsourcing_price || 0;
        }

        get payed_price() {
            if (this.payed_price_dot) return !isUndefined(this._payed_price) ? this._payed_price.toLocaleString('en') + this.payed_price_dot : 0;
            return !isUndefined(this._payed_price) ? this._payed_price.toLocaleString('en') : 0;
        }

        set payed_price(value) {
            if (value) {
                let match_dot = (value || '').toString().match(/\.0*$/);
                this.payed_price_dot = match_dot ? match_dot[0] : null;
                this._payed_price = roundNumber(parseNumberString(value), 2);
            }
        }

        get approve_price() {
            if (this.approve_price_dot) return !isUndefined(this._approve_price) ? this._approve_price.toLocaleString('en') + this.approve_price_dot : 0;
            return !isUndefined(this._approve_price) ? this._approve_price.toLocaleString('en') : 0;
        }

        set approve_price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.approve_price_dot = match_dot ? match_dot[0] : null;
            this._approve_price = roundNumber(parseNumberString(value), 2);
        }

        set is_completed(value) {
            if (this.qty == 0) {
                this._is_completed = false;
            } else {
                this._is_completed = value;
            }
        }

        get is_completed() {
            return this._is_completed;
        }

        get submit_data () {
            return {
                ...super.submit_data,
                payed_price: this._payed_price || 0,
                approve_price: this._approve_price || 0,
                outsourcing_price: this.outsourcing_price || 0,
                cost_price: this.cost_price,
                sell_price: this.sell_price,
                note_approve_result: this.note_approve_result,
                note_import_result: this.note_import_result,
                is_completed: this._is_completed ? 1 : 0,
                attachment: this.attachment
            }
        }
    }
</script>
