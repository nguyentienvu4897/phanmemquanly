<script>
    class WrApproveResultCost extends WrAssignTaskCost {

        after (form) {
            super.after(form);
            if(this.parent.status == 4) this.approve_price = this._suggest_price || 0;
        }

        get suggest_price() {
            if (this.suggest_price_dot) return !isUndefined(this._suggest_price) ? this._suggest_price.toLocaleString('en') + this.suggest_price_dot : 0;
            return !isUndefined(this._suggest_price) ? this._suggest_price.toLocaleString('en') : 0;
        }

        set suggest_price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.suggest_price_dot = match_dot ? match_dot[0] : null;
            this._suggest_price = roundNumber(parseNumberString(value), 2);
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

        get submit_data() {
            return {
                ...super.submit_data,
                real_price: this.real_price,
                suggest_price: this._suggest_price || 0,
                approve_price: this._approve_price || 0,
                note_approve_result: this.note_approve_result,
                note_import_result: this.note_import_result,
                attachment: this.attachment
            }
        }

    }
</script>
