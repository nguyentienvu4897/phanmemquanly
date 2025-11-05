<script>
    class WrApproveResultOtherService extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        set price(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._price= value;
        }

        get approved_price() {
            return this._approved_price ? this._approved_price.toLocaleString('en') : 0;
        }

        set approved_price(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._approved_price = value;
        }

        // get file_name() {
        //     if (this._file_name) return this._file_name;
        //     if (!this.cost_others_attachments) return '';
        //     return 'File';
        // }

        get submit_data() {
            return {
                name: this.name,
                price: this._price,
                approved_price: this._approved_value,
                note: this.note,
                attachment: this.attachment,

            }
        }

    }
</script>
