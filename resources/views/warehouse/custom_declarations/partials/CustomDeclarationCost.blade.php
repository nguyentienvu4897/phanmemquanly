<script>
    class CustomDeclarationCost extends BaseChildClass {
        before (form) {
            this.no_set = ['amount_exchange'];
        }

        after (form) {

        }

        get exchange_rate() {
            if (this.exchange_rate_dot) return !isUndefined(this._exchange_rate) ? this._exchange_rate.toLocaleString('en') + this.exchange_rate_dot : 0;
            return !isUndefined(this._exchange_rate) ? this._exchange_rate.toLocaleString('en') : 0;
        }

        set exchange_rate(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.exchange_rate_dot = match_dot ? match_dot[0] : null;
            this._exchange_rate = value ? parseNumberString(value) : 0;
        }

        set amount(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._amount_dot = match_dot ? match_dot[0] : null;
            this._amount = roundNumber(parseNumberString(value), 4);
        }

        get amount() {
            if (this._amount_dot) return !isUndefined(this._amount) ? this._amount.toLocaleString('en') + this._amount_dot : '';
            return !isUndefined(this._amount) ? numberWithCommas(roundNumber(this._amount, 4)) : '';
        }

        get amount_exchange() {
            return (this._amount || 0) * (this._exchange_rate || 0);
        }

        get file_name() {
            if (this._file_name) return this._file_name;
            if (!this.attachment) return '';
            return 'File';
        }

        get submit_data() {
            return {
                cost_id: this.cost_id,
                amount: this._amount,
                amount_exchange: this.amount_exchange,
                currency_id: this.currency_id,
                exchange_rate: this._exchange_rate || 0,
                supplier_id: this.supplier_id,
                attachment: this.attachment
            }
        }
    }
</script>
