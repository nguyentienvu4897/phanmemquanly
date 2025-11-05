<script>
    class PaymentProfileOtherCost extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
        }

        get value() {
            return this._value ? this._value.toLocaleString('en') : 0;
        }

        set value(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._value = value;
        }

        get reality_value() {
            return this._reality_value ? this._reality_value.toLocaleString('en') : 0;
        }

        set reality_value(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._reality_value = value;
        }

        get approved_value() {
            return this._approved_value ? this._approved_value.toLocaleString('en') : 0;
        }

        set approved_value(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._approved_value = value;
        }

        get file_name() {
            if (this._file_name) return this._file_name;
            if (!this.cost_others_attachments) return '';
            return 'File';
        }

        get submit_data() {
            return {
                cost_name: this.cost_name,
                value: this._value,
                reality_value: this._reality_value,
                approved_value: this._approved_value,
                note: this.note,
            }
        }

    }
</script>
